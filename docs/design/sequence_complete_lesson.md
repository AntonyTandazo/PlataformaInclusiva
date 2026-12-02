# Diagrama de secuencia — Completar una lección

| Campo | Valor |
|---|---|
| **Proyecto** | Conecta — plataforma de cursos de comunicación inclusiva |
| **Diagrama** | #2 del documento de diseño detallado |
| **Caso de uso** | Un estudiante completa todos los ejercicios de una lección |
| **Autor** | Richard Gabriel Ayala Navarrete — integrante 7 |
| **Versión** | 1.0 |
| **Fecha** | 2026-12-01 |
| **Documento padre** | [`../detailed_design.md`](../detailed_design.md) |

---

## 1. Objetivo del diagrama

Mostrar el flujo completo desde que el estudiante abre una lección hasta que se actualizan su progreso, su XP, su racha, sus insignias y su mascota, evidenciando el **desacoplamiento por eventos** entre el módulo de aprendizaje y el de gamificación.

## 2. Participantes

| Participante | Tipo | Estado real | Evidencia |
|---|---|---|---|
| **Estudiante** | Actor | — | — |
| **Navegador** | Cliente | — | Vistas Blade |
| **Nginx** | Infraestructura | ✅ Implementado | `docker/nginx/default.conf` |
| **LessonController** | HTTP (Learning) | ⬜ Planificado | No existe `app/Modules/Learning/` |
| **EvaluateExerciseAction** | Dominio — patrón Strategy (Learning) | ⬜ Planificado | Tarea T-30 |
| **CompleteLessonAction** | Dominio (Learning) | ⬜ Planificado | Tarea T-32 |
| **MySQL** | Persistencia | ✅ Implementado | 16 tablas verificadas |
| **Event dispatcher** | Laravel | ✅ Implementado | `AppServiceProvider::boot()` |
| **Cola (database)** | Infraestructura | ✅ Implementado | `QUEUE_CONNECTION=database` |
| **Queue worker** | Servicio `queue` | ✅ Implementado | `php artisan queue:work --tries=3 --timeout=90` |
| **AwardXpAction** | Gamification | ✅ Implementado | `Actions/AwardXpAction.php` |
| **UpdateStreakAction** | Gamification | ✅ Implementado | `Actions/UpdateStreakAction.php` |
| **EvaluateAndAwardBadgesAction** | Gamification | ✅ Implementado | `Actions/EvaluateAndAwardBadgesAction.php` |
| **FeedPetAction** | Gamification | ✅ Implementado | `Actions/FeedPetAction.php` |

> **Importante:** hoy la reacción de gamificación está **implementada y probada**, pero el productor del evento (`LessonCompleted`) todavía no existe en la aplicación: solo se dispara en `tests/Feature/GamificationTest.php:53`. Este diagrama es el **contrato** entre el módulo Learning (Andrés Dueñas) y Gamification (Peter Pinela).

## 3. Precondiciones

1. El estudiante tiene sesión iniciada (`auth`).
2. Está inscrito en el curso de la lección (`enrollments`).
3. La lección existe, pertenece a una unidad publicada y tiene al menos un ejercicio.
4. El estudiante tiene fila en `user_stats` (se crea con `firstOrCreate` si no existe).

## 4. Flujo principal

```mermaid
sequenceDiagram
    autonumber
    actor E as Estudiante
    participant B as Navegador
    participant N as Nginx
    participant C as LessonController<br/>(planificado)
    participant EV as EvaluateExerciseAction<br/>(planificado)
    participant CL as CompleteLessonAction<br/>(planificado)
    participant DB as MySQL
    participant D as Event dispatcher
    participant Q as Cola (database)
    participant W as Queue worker
    participant AX as AwardXpAction
    participant ST as UpdateStreakAction
    participant BG as EvaluateAndAwardBadgesAction
    participant FP as FeedPetAction

    E->>B: Abre la lección
    B->>N: GET /cursos/{course}/lecciones/{lesson}
    N->>C: Petición HTTP
    C->>DB: SELECT lesson, lesson_contents, exercises, lesson_progress
    DB-->>C: Contenido, ejercicios e intentos previos
    C-->>B: 200 HTML accesible (contenido + ejercicios)
    B-->>E: Lección renderizada con texto alternativo y navegación por teclado

    loop Por cada ejercicio de la lección
        E->>B: Responde el ejercicio y envía
        B->>N: POST /lecciones/{lesson}/ejercicios/{exercise}/intentos
        N->>C: Petición HTTP
        C->>EV: Evaluar (exercise, answer) — patrón Strategy
        EV-->>C: is_correct + retroalimentación en texto
        C->>DB: INSERT exercise_attempts (user, exercise, is_correct, answer, time_ms)
        alt Respuesta correcta
            C-->>B: 200 con retroalimentación de acierto
            B-->>E: Anuncio aria-live: "Correcto. <explicación>"
        else Respuesta incorrecta
            C-->>B: 200 con retroalimentación de error explicada
            B-->>E: Anuncio aria-live: "Incorrecto. <explicación y pista>"
        end
    end

    C->>CL: complete(user, lesson) — todos los ejercicios resueltos
    CL->>DB: SELECT lesson_progress (¿ya completada?)
    DB-->>CL: Estado previo
    alt La lección ya estaba completada
        CL-->>C: No se vuelve a otorgar XP (idempotencia)
    else Primera vez que se completa
        CL->>DB: UPDATE lesson_progress (status = completed, score, attempts, completed_at)
        CL->>D: dispatch LessonCompleted(user, lessonId, xpReward)
        D->>Q: Encola 4 listeners (ShouldQueue → CallQueuedListener)
        D-->>CL: Retorna sin esperar a la gamificación
        CL-->>C: Lección completada
        C-->>B: Redirección a "lección completada"
        B-->>E: Anuncio aria-live: "Lección completada"
    end

    Note over Q,W: Procesamiento asíncrono — la respuesta al estudiante no espera
    W->>Q: Reserva el siguiente job
    Q-->>W: CallQueuedListener

    par Jobs independientes en cola
        W->>AX: execute(user, amount, 'lesson', lessonId)
        AX->>DB: INSERT xp_events
        AX->>DB: UPDATE user_stats (total_xp, coins, level)
    and
        W->>ST: execute(user)
        ST->>DB: UPDATE user_stats (current_streak, best_streak, last_activity_date)
    and
        W->>BG: execute(user)
        BG->>DB: SELECT badges + INSERT user_badges (si cumple y no la tiene)
    and
        W->>FP: execute(user)
        FP->>DB: UPDATE user_pets (happiness, last_fed_at)
        FP->>DB: UPDATE user_pets (stage) si alcanzó el XP de la siguiente etapa
    end
```

## 5. Flujos alternativos

| ID | Situación | Comportamiento diseñado |
|---|---|---|
| **A1** | El estudiante responde mal un ejercicio | Se registra el intento en `exercise_attempts` con `is_correct = false`; **no** se otorga XP del ejercicio; se muestra la explicación y la pista en texto (nunca solo color) |
| **A2** | La lección ya estaba completada | `CompleteLessonAction` **no** vuelve a disparar `LessonCompleted` (evita XP duplicado). Hoy **no existe** esta guarda en el código: es un requisito para el módulo Learning |
| **A3** | El estudiante no tiene sesión | El middleware `auth` redirige al login (patrón ya usado en `/mascota`) |
| **A4** | El usuario no tiene mascota | `FeedPetAction` la crea con `stage = 1` y `happiness = 50` usando la primera `pet_species` disponible |
| **A5** | No existe ninguna `pet_species` | `FeedPetAction` retorna `null` sin romper el flujo; el setup depende de `PetSpeciesSeeder` |
| **A6** | Un listener falla | El job reintenta hasta 3 veces (`--tries=3`, `--timeout=90`); si sigue fallando queda en `failed_jobs`. La lección ya está completada: la gamificación puede reprocesarse sin afectar al estudiante |
| **A7** | No hay worker activo | Los jobs quedan en la tabla `jobs`; el servicio `queue` los procesa al arrancar. La UI no debe mostrar el XP como definitivo hasta que se procese |

## 6. Postcondiciones

| Tabla | Cambio esperado |
|---|---|
| `lesson_progress` | Una fila con `status = completed`, `score`, `attempts` y `completed_at` |
| `exercise_attempts` | Una fila por intento, correcto o incorrecto |
| `xp_events` | **Una** fila nueva por lección completada (`source_type = 'lesson'`, `amount = xp_reward`) |
| `user_stats` | `total_xp` incrementado, `level` recalculado, `coins` incrementadas, racha actualizada |
| `user_badges` | Posible fila nueva (`first_lesson`, `streak_7`, `level_5`) |
| `user_pets` | `happiness` incrementada (+15, máximo 100) y `stage` actualizado si corresponde |

## 7. Reglas de negocio visibles en el flujo

| Regla | Fórmula / criterio | Ubicación |
|---|---|---|
| XP otorgado | `xpReward` del evento (por defecto 10) | `Events/LessonCompleted.php` |
| Monedas | `int(amount / 5)` | `Actions/AwardXpAction.php` |
| Nivel | `max(1, floor(total_xp / 100) + 1)` | `Actions/AwardXpAction.php` |
| Racha | Sin previo → 1 · mismo día → sin cambio · ayer → +1 · anterior → reinicia a 1 | `Actions/UpdateStreakAction.php` |
| Insignias | `first_lesson`, `streak_7` (≥ 7 días), `level_5` (≥ nivel 5), sin duplicados | `Actions/EvaluateAndAwardBadgesAction.php` |
| Mascota | `happiness = min(100, happiness + 15)` | `Actions/FeedPetAction.php` |
| Evolución | Huevo 0 · Cría 50 · Joven 150 · Adulta 300 XP | `PetSpeciesSeeder`, `Actions/EvolvePetAction.php` |

## 8. Riesgos y observaciones para la revisión del equipo

| ID | Riesgo | Impacto | Mitigación propuesta |
|---|---|---|---|
| **R-01** | Sin guarda de idempotencia, repetir el envío de la lección otorgaría XP dos veces | Alto — ranking y niveles inflados | Verificar `lesson_progress.status` **antes** de disparar `LessonCompleted`; a futuro, `unique(user_id, source_type, source_id)` en `xp_events` |
| **R-02** | `AwardXpAction` y `UpdateStreakAction` corren como **jobs separados** y ambos escriben `user_stats` | Medio — posible lost update si se procesan en paralelo | Unificar la escritura de `user_stats` en una sola Action o usar transacción + `lockForUpdate()` |
| **R-03** | El evento se despacha **después** de guardar el progreso, pero la gamificación es asíncrona | Bajo — no hay garantía de orden entre los 4 jobs | Los 4 listeners deben ser idempotentes (insignias ya lo son) |
| **R-04** | El estudiante ve el XP antes de que el worker procese los jobs | Bajo — posible confusión | Mostrar "XP pendiente de confirmar" o refrescar tras el procesamiento |
| **R-05** | Un ejercicio puede evaluarse sin haber revisado el intento previo | Bajo — XP repetido por ejercicio | Definir si el XP es por ejercicio o solo por lección (hoy es solo por lección) |

## 9. Notas de accesibilidad del flujo

- La retroalimentación de cada ejercicio se anuncia con `aria-live="polite"` y **explica el error en texto**; no se depende del color ni del sonido.
- El envío de respuestas debe funcionar con teclado y con lector de pantalla, sin tiempo límite obligatorio.
- El mensaje "Lección completada" debe llegar al foco del usuario (o anunciarse), no solo aparecer visualmente.
- Los ejercicios Braille deben poder resolverse con el modo de teclado **F D S J K L** (planificado en el módulo Braille).

## 10. Cómo reproducir el flujo hoy (sin el módulo Learning)

Mientras Learning no exista, la reacción de gamificación se puede verificar de forma aislada:

```powershell
# Ejecuta la prueba que dispara el evento y comprueba que se encolan los listeners
docker compose exec -T app php artisan test --filter=test_lesson_completed_event_pushes_jobs_to_queue

# Procesa la cola y observa los cambios en la base de datos
docker compose exec -T app php artisan queue:work --once
```

Prueba de referencia: `src/tests/Feature/GamificationTest.php:47-56` (`Queue::assertPushed(CallQueuedListener::class)`).

## 11. Trazabilidad

| Paso del diagrama | Tarea del planning | Responsable |
|---|---|---|
| Carga de la lección y sus ejercicios | T-21, T-31 | Andrés Dueñas |
| Evaluación con Strategy | T-30 | Benjamín Espinoza |
| Registro de progreso e intentos | T-32 | Benjamín Espinoza |
| Disparo de `LessonCompleted` | T-40 | Peter Pinela |
| XP, nivel y racha | T-41 | Peter Pinela |
| Insignias | T-43 | Peter Pinela |
| Mascota | T-44 | Peter Pinela |
| Retroalimentación accesible | T-31, T-52 | Gredy Pionce / Maik Bermeo |
