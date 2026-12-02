# Diagrama de casos de uso — Conecta

| Campo | Valor |
|---|---|
| **Proyecto** | Conecta — plataforma de cursos de comunicación inclusiva |
| **Diagrama** | #3 del documento de diseño detallado |
| **Autor** | Richard Gabriel Ayala Navarrete — integrante 7 |
| **Versión** | 1.0 |
| **Fecha** | 2026-12-01 |
| **Documento padre** | [`detailed_design.md`](detailed_design.md) |

---

## 1. Objetivo

Identificar los **actores** del sistema y los **casos de uso** que cada uno puede ejecutar, distinguiendo lo que ya está implementado de lo planificado, para que el equipo sepa qué falta y qué se puede demostrar en la defensa del primer parcial.

## 2. Nota sobre la notación

Mermaid **no tiene un tipo de diagrama de casos de uso UML nativo**. Se usa un diagrama de flujo con estas convenciones:

| Elemento UML | Representación en Mermaid |
|---|---|
| Actor | Nodo rectangular azul con `classDef actor` |
| Caso de uso | Nodo tipo estadio `([ ... ])` |
| Límite del sistema | `subgraph SYS["Sistema Conecta"]` |
| `<<include>>` / `<<extend>>` | Flecha punteada con etiqueta |

**Colores de estado:**

- 🟩 verde continuo → **implementado y verificado**
- 🟨 amarillo → **existe la ruta, pero bloqueado** por una dependencia faltante
- ⬜ gris punteado → **planificado** (sin código todavía)

Si el docente exige UML estricto, este mismo contenido se puede redibujar en Draw.io o archify.si; la estructura de actores y relaciones no cambia.

## 3. Actores

| Actor | Descripción | Estado |
|---|---|---|
| **Visitante** | Sin sesión iniciada | — |
| **Estudiante** (`learner`) | Usuario registrado y autenticado | Rol no implementado (Identity pendiente) |
| **Editor** (`editor`) | Crea y edita contenido | Rol no implementado |
| **Administrador** (`admin`) | Gestiona usuarios, roles y reportes | Rol no implementado |
| **Scheduler** | Proceso automático del sistema | ✅ Implementado (servicio `scheduler`) |

## 4. Diagrama general

```mermaid
flowchart LR
    classDef actor fill:#cfe2ff,stroke:#0d6efd,stroke-width:2px
    classDef done fill:#d1e7dd,stroke:#198754,stroke-width:2px
    classDef part fill:#fff3cd,stroke:#ffc107,stroke-width:2px
    classDef todo fill:#f8f9fa,stroke:#adb5bd,stroke-width:1px,stroke-dasharray: 5 5

    V[Visitante]:::actor
    E[Estudiante]:::actor
    ED[Editor]:::actor
    AD[Administrador]:::actor
    SCH[Scheduler]:::actor

    subgraph SYS["Sistema Conecta"]
        direction TB
        UC01([UC-01 Registrarse]):::todo
        UC02([UC-02 Iniciar sesion]):::todo
        UC03([UC-03 Verificar correo]):::todo
        UC04([UC-04 Cerrar sesion]):::todo
        UC05([UC-05 Editar perfil y preferencias]):::todo
        UC06([UC-06 Ver catalogo de cursos]):::todo
        UC07([UC-07 Ver curso y unidades]):::todo
        UC08([UC-08 Inscribirse en curso]):::todo
        UC09([UC-09 Hacer leccion]):::todo
        UC13([UC-13 Ver ranking semanal]):::done
        UC14([UC-14 Configurar ranking]):::part
        UC15([UC-15 Ver insignias]):::done
        UC16([UC-16 Cuidar mascota]):::part
        UC17([UC-17 Practicar Braille]):::todo
        UC18([UC-18 Administrar contenido]):::todo
        UC19([UC-19 Subir medios]):::todo
        UC20([UC-20 Reportar error de contenido]):::todo
        UC21([UC-21 Revisar reportes]):::todo
        UC22([UC-22 Gestionar usuarios y roles]):::todo
        UC23([UC-23 Calcular ranking semanal]):::done
    end

    V --> UC01
    V --> UC02
    V --> UC06
    E --> UC02
    E --> UC03
    E --> UC04
    E --> UC05
    E --> UC07
    E --> UC08
    E --> UC09
    E --> UC13
    E --> UC14
    E --> UC15
    E --> UC16
    E --> UC17
    E --> UC20
    ED --> UC18
    ED --> UC19
    AD --> UC18
    AD --> UC21
    AD --> UC22
    SCH --> UC23
```

## 5. Catálogo de casos de uso

| ID | Caso de uso | Actor | Estado | Evidencia en el repositorio |
|---|---|---|---|---|
| UC-01 | Registrarse | Visitante | ⬜ Planificado | Sin rutas de registro |
| UC-02 | Iniciar sesión | Visitante, Estudiante | ⬜ Planificado | **No existe ruta `login`** (ver hallazgo F-01) |
| UC-03 | Verificar correo | Estudiante | ⬜ Planificado | Mailpit disponible en `:8025` |
| UC-04 | Cerrar sesión | Estudiante | ⬜ Planificado | — |
| UC-05 | Editar perfil y preferencias de accesibilidad | Estudiante | ⬜ Planificado | Tabla `profiles` no existe |
| UC-06 | Ver catálogo de cursos | Visitante | ⬜ Planificado | Tablas de cursos no existen |
| UC-07 | Ver curso y sus unidades | Visitante | ⬜ Planificado | — |
| UC-08 | Inscribirse en curso | Estudiante | ⬜ Planificado | Tabla `enrollments` no existe |
| UC-09 | Hacer lección | Estudiante | ⬜ Planificado | Ver detalle en la sección 6 |
| UC-10 | Evaluar ejercicio | Sistema (auto) | ⬜ Planificado | Tarea T-30 |
| UC-11 | Registrar progreso e intentos | Sistema (auto) | ⬜ Planificado | Tarea T-32 |
| UC-12 | Recibir XP, racha, insignias y mascota | Sistema (auto) | ✅ Implementado | 4 listeners + 6 Actions probadas |
| UC-13 | Ver ranking semanal | Visitante, Estudiante | ✅ Implementado | `GET /ranking` → **HTTP 200** |
| UC-14 | Configurar participación en el ranking | Estudiante | 🟨 Bloqueado | Ruta existe, `auth` falla (F-01) |
| UC-15 | Ver insignias y logros | Visitante, Estudiante | ✅ Implementado | `GET /logros` → **HTTP 200** |
| UC-16 | Cuidar mascota | Estudiante | 🟨 Bloqueado | Ruta existe, `auth` falla (F-01) |
| UC-17 | Practicar con celda Braille y traductor | Estudiante | ⬜ Planificado | Tarea T-33 |
| UC-18 | Administrar cursos, lecciones y ejercicios | Editor, Administrador | ⬜ Planificado | Tarea T-22 |
| UC-19 | Subir medios de contenido | Editor | ⬜ Planificado | Tarea T-23 |
| UC-20 | Reportar error de contenido | Estudiante | ⬜ Planificado | Tabla `content_reports` no existe |
| UC-21 | Revisar reportes de contenido | Administrador | ⬜ Planificado | — |
| UC-22 | Gestionar usuarios y roles | Administrador | ⬜ Planificado | `users` sin columna `role` |
| UC-23 | Calcular ranking semanal | Scheduler | ✅ Implementado | `gamification:generate-leaderboard` + `Schedule::weekly()` |

**Resumen:** 4 casos implementados, 2 bloqueados, 17 planificados.

## 6. Detalle del caso de uso UC-09 — Hacer una lección

Este es el caso de uso central del sistema; los demás lo alimentan.

```mermaid
flowchart LR
    classDef actor fill:#cfe2ff,stroke:#0d6efd,stroke-width:2px
    classDef done fill:#d1e7dd,stroke:#198754,stroke-width:2px
    classDef todo fill:#f8f9fa,stroke:#adb5bd,stroke-width:1px,stroke-dasharray: 5 5

    E[Estudiante]:::actor --> UC09([UC-09 Hacer leccion]):::todo
    UC09 -.->|include| UC10([UC-10 Evaluar ejercicio]):::todo
    UC09 -.->|include| UC11([UC-11 Registrar progreso e intentos]):::todo
    UC09 -.->|extend| UC20([UC-20 Reportar error de contenido]):::todo
    UC11 -.->|include| UC12([UC-12 Recibir XP, racha, insignias y mascota]):::done
    UC17([UC-17 Practicar Braille]):::todo --> UC09
```

| Campo | Descripción |
|---|---|
| **Actores** | Estudiante (principal), Sistema (evaluación y recompensas) |
| **Precondición** | Sesión iniciada, inscrito en el curso, lección publicada con al menos un ejercicio |
| **Disparador** | El estudiante abre la lección |
| **Flujo principal** | 1. Carga la lección y sus ejercicios. 2. Responde cada ejercicio. 3. El sistema evalúa y da retroalimentación en texto. 4. Se registran los intentos. 5. Al resolver todo, se marca la lección como completada. 6. Se dispara `LessonCompleted`. 7. En cola se otorgan XP, racha, insignias y comida de la mascota. |
| **Flujo alternativo** | Respuesta incorrecta → retroalimentación explicada, se registra el intento, no se otorga XP del ejercicio |
| **Postcondición** | `lesson_progress` completada, `exercise_attempts` registrados, `xp_events` y `user_stats` actualizados |
| **Detalle paso a paso** | Ver [`sequence_complete_lesson.md`](sequence_complete_lesson.md) |

## 7. Relaciones entre casos de uso

| Relación | Origen | Destino | Justificación |
|---|---|---|---|
| `<<include>>` | UC-09 Hacer lección | UC-10 Evaluar ejercicio | No se puede completar sin evaluar |
| `<<include>>` | UC-09 Hacer lección | UC-11 Registrar progreso | No se puede completar sin persistir el avance |
| `<<include>>` | UC-11 Registrar progreso | UC-12 Recibir recompensas | Completar progreso dispara `LessonCompleted` |
| `<<extend>>` | UC-09 Hacer lección | UC-20 Reportar error | El estudiante puede reportar contenido defectuoso en cualquier momento |
| Generalización | UC-17 Practicar Braille | UC-09 Hacer lección | Es un tipo de lección especializada |

## 8. Hallazgos verificados durante la elaboración de este diagrama

### F-01 — `/mascota` sin sesión lanza excepción (bloqueante)

**Cómo se detectó:** `GET http://localhost:8080/mascota` sin sesión.

**Evidencia exacta** (`src/storage/logs/laravel.log`, 2026-12-02 04:21:36 y 04:22:04):

```
[2026-12-02 04:21:36] local.ERROR: Route [login] not defined. {"exception":"[object]
(Symfony\Component\Routing\Exception\RouteNotFoundException(code: 0):
Route [login] not defined. at .../Illuminate/Routing/UrlGenerator.php:542)
```

**Causa:** el middleware `auth` intenta redirigir a `route('login')`, pero no existe ninguna ruta de autenticación en `routes/web.php` (solo 6 rutas, todas de gamificación).

**Impacto:** UC-02, UC-14 y UC-16 no se pueden usar. En la demo, entrar a `/mascota` **falla**.

**Responsable:** Maik Bermeo (Identity, T-10).

### F-02 — El healthcheck marca `healthy` antes de que PHP-FPM escuche

**Cómo se detectó:** tras `docker compose up -d`, tres peticiones inmediatas devolvieron **502**; 11 segundos después devolvieron **200**.

**Evidencia** (`docker compose logs nginx`):

```
2026/12/02 04:20:15 [error] connect() failed (111: Connection refused) while connecting to upstream,
  upstream: "fastcgi://172.20.0.4:9000", request: "GET /ranking HTTP/1.1"
```

**Causa:** el `healthcheck` del servicio `app` solo comprueba la existencia de `/tmp/ready`, archivo que se crea **antes** del `exec php-fpm`. Durante esa ventana, nginx ya acepta peticiones.

**Impacto:** la primera visita tras levantar el entorno puede mostrar 502. Es importante para el **manual de soporte** (Adrian) y para la demo.

**Sugerencia:** que el healthcheck compruebe el puerto 9000 (`nc -z 127.0.0.1 9000`) en lugar de `/tmp/ready`.

### F-03 — `/logros` tarda 6,58 s

**Evidencia:** `curl` → `HTTP 200 en 6.583196s`. Probable causa: consultas sin precarga (`with`) en `AchievementController`.

**Impacto:** bajo en local, pero afecta la percepción de rendimiento en la defensa.

### F-04 — No existen rutas de autenticación

**Evidencia:** `docker compose exec -T app php artisan route:list --except-vendor` → **6 rutas**, todas de gamificación y la portada.

## 9. Trazabilidad

| Caso de uso | Tarea del planning | Responsable |
|---|---|---|
| UC-01 a UC-05 | T-10, T-11, T-12 | Maik Bermeo |
| UC-06 a UC-09 | T-20, T-21, T-22, T-31 | Andrés Dueñas |
| UC-10 a UC-11 | T-30, T-32 | Benjamín Espinoza |
| UC-12, UC-13, UC-15, UC-23 | T-40 a T-44 | Peter Pinela |
| UC-14 | T-42 | Peter Pinela |
| UC-16 | T-44 | Peter Pinela |
| UC-17 | T-33 | Benjamín Espinoza |
| UC-18, UC-19 | T-22, T-23 | Andrés Dueñas |
| UC-20, UC-21 | T-51 | Andrés Dueñas |
| UC-22 | T-11 | Maik Bermeo |

## 10. Cómo verificar este documento

```powershell
# Rutas realmente registradas
docker compose exec -T app php artisan route:list --except-vendor

# Casos implementados responden 200
curl.exe -s -o NUL -w "ranking -> HTTP %{http_code}`n" http://localhost:8080/ranking
curl.exe -s -o NUL -w "logros  -> HTTP %{http_code}`n" http://localhost:8080/logros

# Caso bloqueado (esperado: error de ruta login)
curl.exe -s -o NUL -w "mascota -> HTTP %{http_code}`n" --max-time 30 http://localhost:8080/mascota
```
