# Plan de pruebas — Conecta

| Campo | Valor |
|---|---|
| **Proyecto** | Conecta — plataforma de cursos de comunicación inclusiva |
| **Documento** | D4 — Plan de pruebas del primer parcial |
| **Autor** | Richard Gabriel Ayala Navarrete — integrante 7 |
| **Versión** | 1.0 |
| **Fecha** | 2026-12-02 |
| **Documentos relacionados** | [`detailed_design.md`](../design/detailed_design.md) · [`sequence_complete_lesson.md`](../design/sequence_complete_lesson.md) · [`use_cases.md`](../design/use_cases.md) |

---

## 1. Objetivo

Definir **qué se prueba, cómo se prueba y con qué criterio se acepta** el primer parcial del proyecto Conecta, de modo que cualquier integrante pueda ejecutar la misma batería y obtener el mismo veredicto.

El plan cubre el único módulo con código funcional hoy (**Gamification**) y deja explícitamente marcados los casos que dependen de módulos todavía planificados (Learning, Braille, Identity), para que la ausencia de cobertura no se confunda con una prueba aprobada.

## 2. Alcance

### 2.1 En alcance (hay código que probar)

| Módulo | Componentes |
|---|---|
| Gamification — XP y niveles | `AwardXpAction`, `xp_events`, `user_stats` |
| Gamification — rachas | `UpdateStreakAction` |
| Gamification — insignias | `EvaluateAndAwardBadgesAction`, `Badge`, `UserBadge` |
| Gamification — mascota | `FeedPetAction`, `EvolvePetAction`, `UserPet`, `PetSpecies` |
| Gamification — ranking | `CalculateWeeklyLeaderboardAction`, `LeaderboardSnapshot`, comando semanal |
| Eventos y cola | `LessonCompleted` + 4 listeners `ShouldQueue` |
| Interfaz | `/`, `/ranking`, `/logros`, `/mascota`, `POST /ranking/preferences`, `POST /mascota/alimentar` |
| Infraestructura | Docker Compose, migraciones, seeders idempotentes, CI |

### 2.2 Fuera de alcance (sin código todavía)

Motor de evaluación de ejercicios, registro de intentos, traductor Braille, autenticación y roles, panel de administración y subida de medios. Sus casos están en la sección 6.7 como **bloqueados**, no como aprobados.

## 3. Referencias

| Fuente | Uso en este plan |
|---|---|
| `docs/planning_plataforma_lenguaje_inclusivo.md` §12.1 | Pruebas obligatorias: evaluación, XP/niveles/rachas, Braille, permisos |
| `docs/planning_plataforma_lenguaje_inclusivo.md` §12.2 | Definición de "Hecho" y CI en cada pull request |
| `docs/design/detailed_design.md` §11 | Criterios WCAG 2.2 AA del proyecto |
| `docs/design/sequence_complete_lesson.md` §7 | Riesgos R-01 a R-05 |
| `docs/design/use_cases.md` §8 | Defectos F-01 a F-04 |
| `AGENTS.md` | Ejecución con `docker compose exec`, Pint y `php artisan test` |

## 4. Entorno de pruebas

Versiones medidas en la máquina de referencia el 2026-12-02:

| Componente | Versión | Cómo se obtuvo |
|---|---|---|
| PHP | 8.5.13 (NTS) | `php -v` dentro de `app` |
| Laravel | 13.40.0 | `php artisan --version` |
| MySQL | 9.7.4 | `mysql --version` dentro de `db` |
| PHPUnit | 12.5.43 | `./vendor/bin/phpunit --version` |
| Composer | 2.11.3 | `composer --version` |
| Pint | 1.27 | `composer.json` (`require-dev`) |
| Contenedores | `app`, `db`, `nginx`, `mailpit`, `queue`, `scheduler` | `docker compose ps` |

Todo comando de PHP, Composer, Artisan o MySQL se ejecuta con `docker compose exec`, nunca en el host.

### 4.1 Diferencia entre local y CI

`phpunit.xml` define `DB_CONNECTION=sqlite` y `DB_DATABASE=:memory:`, pero el workflow de CI exporta `DB_CONNECTION=mysql` en el paso de pruebas. Como las variables del proceso tienen prioridad sobre las de `phpunit.xml`, **local corre sobre SQLite y CI sobre MySQL**. Es una divergencia deliberada que debe vigilarse: un test que pase en SQLite puede fallar en MySQL (`strict mode`, tipos, `GROUP BY`).

## 5. Estrategia por niveles

| Nivel | Qué demuestra | Herramienta | Dónde |
|---|---|---|---|
| **U** — unitaria | Reglas de negocio aisladas (XP, niveles, rachas, umbrales) | PHPUnit | `tests/Unit` |
| **I** — integración | Evento → listeners → Actions → base de datos | PHPUnit + `RefreshDatabase` + `Queue::fake()` | `tests/Feature` |
| **F** — interfaz HTTP | Rutas, códigos, contenido, redirecciones, validación | PHPUnit (`$this->get/post`) | `tests/Feature` |
| **C** — consola | Comando semanal y registro en el scheduler | PHPUnit (`$this->artisan`) | `tests/Feature` |
| **N** — no funcional | Rendimiento, accesibilidad, seguridad | Medición manual + revisión + `composer audit` | Manual |
| **E** — extremo a extremo | Uso real con lector de pantalla y teclado | NVDA + navegador | Manual |

**Prioridades:** `P1` bloquea la demo o la entrega; `P2` afecta la calidad pero tiene solución temporal; `P3` mejora deseable.

**Estados:** ✅ cubierto (automatizado o revisado con evidencia) · ⬜ sin cubrir · ❌ falla hoy · ⛔ bloqueado por el defecto F-01.

## 6. Casos de prueba

### 6.1 Unitarias de las Actions (U)

| ID | Caso | Datos y pasos | Resultado esperado | Prio | Estado |
|---|---|---|---|---|---|
| U-01 | XP suma y registra el evento | Usuario nuevo, `execute($user, 150, 'lesson', 1)` | `xp_events` con 1 fila; `total_xp = 150` | P1 | ✅ |
| U-02 | Niveles en los bordes de la fórmula | Ejecutar con 0, 99, 100, 199 y 250 XP acumulados | Nivel 1, 1, 2, 2 y 3 respectivamente | P1 | ⬜ |
| U-03 | Monedas por XP | 150 XP | `coins = 30` (1 moneda por cada 5 XP, truncado) | P2 | ⬜ |
| U-04 | `user_stats` se crea si no existe | Usuario sin fila de estadísticas | Se crea con `total_xp = amount`, `level` calculado y contadores en 0 | P1 | ⬜ |
| U-05 | XP acumulada entre llamadas | Dos llamadas de 60 y 50 XP | `total_xp = 110`, no se sobrescribe | P1 | ⬜ |
| U-06 | Racha: primera actividad | `last_activity_date = null` | `current_streak = 1`, `best_streak = 1` | P1 | ✅ |
| U-07 | Racha: segunda actividad el mismo día | Ejecutar dos veces el mismo día | La racha sigue en 1 y no se duplica la fecha | P1 | ✅ |
| U-08 | Racha: actividad del día siguiente | `last_activity_date = ayer` | `current_streak = 2`, `best_streak = 2` | P1 | ⬜ |
| U-09 | Racha: hueco de más de un día | `last_activity_date = hace 3 días` | `current_streak = 1` y `best_streak` conserva el máximo | P1 | ⬜ |
| U-10 | Insignia `first_lesson` no se duplica | Ejecutar `EvaluateAndAwardBadgesAction` dos veces | Una sola fila en `user_badges`. La Action asume que se invoca al completar una lección | P1 | ✅ |
| U-11 | Umbrales de `streak_7` y `level_5` | Racha 6 y 7; nivel 4 y 5 | La insignia aparece exactamente al alcanzar el umbral | P2 | ⬜ |
| U-12 | Mascota: felicidad y evolución | Alimentar con felicidad 90 y 50; evolucionar con XP bajo el umbral y con XP exacto | Felicidad tope 100; la etapa sube solo al alcanzar `xp_required` y nunca baja | P1 | ✅ (parcial) |
| U-13 | Ranking: filtro, orden y regeneración | 2 usuarios (uno con `show_in_ranking = false`), XP dentro y fuera de la semana, dos ejecuciones | Solo aparecen los que optaron; `rank` 1..n por XP; la segunda ejecución reemplaza, no duplica | P1 | ✅ (parcial) |

> **Nota de U-13:** en caso de empate el orden no es determinista, porque la consulta ordena solo por `weekly_xp`. Añadir un desempate estable (`user_id`) es una mejora pendiente.

### 6.2 Integración: evento, listeners y cola (I)

| ID | Caso | Datos y pasos | Resultado esperado | Prio | Estado |
|---|---|---|---|---|---|
| I-01 | El evento encola exactamente 4 listeners | `Queue::fake()` + `event(new LessonCompleted($user, 1, 50))` | 4 `CallQueuedListener` encolados, uno por listener | P1 | ✅ (genérico) |
| I-02 | Cada listener ejecuta su Action | Invocar `handle()` de cada listener con el evento | XP, racha, insignias y mascota actualizados en sus tablas | P1 | ⬜ |
| I-03 | Reentrega no duplica XP (R-01) | Procesar dos veces el mismo `LessonCompleted` | El XP se otorga una sola vez (hoy no hay guarda) | P1 | ❌ |
| I-04 | Escritura concurrente de `user_stats` (R-02) | XP y racha en jobs separados sobre el mismo usuario | Ninguna actualización se pierde | P2 | ⬜ |
| I-05 | Job fallido queda registrado | Forzar excepción en un listener con `--tries=3` | 3 intentos y una fila en `failed_jobs` | P2 | ⬜ |

### 6.3 Interfaz HTTP (F)

| ID | Caso | Datos y pasos | Resultado esperado | Prio | Estado |
|---|---|---|---|---|---|
| F-01 | Portada | `GET /` | 200 y vista `welcome` | P1 | ✅ |
| F-02 | Ranking público | `GET /ranking` | 200, vista `gamification.leaderboard` | P1 | ✅ |
| F-03 | Ranking muestra solo la semana actual | Snapshots de esta semana y de la anterior | Solo se listan los de la semana en curso; sin datos, mensaje accesible | P2 | ⬜ |
| F-04 | Preferencias sin sesión | `POST /ranking/preferences` sin autenticar | 302 a `login` | P1 | ❌ (F-01) |
| F-05 | Preferencias válidas con sesión | `show_in_ranking = 1`, apodo de 20 caracteres | 302 a `/ranking`, fila actualizada y mensaje de éxito | P1 | ⛔ |
| F-06 | Preferencias inválidas | Apodo de 51 caracteres; `show_in_ranking` vacío | Errores de validación y sin cambios en la base | P2 | ⛔ |
| F-07 | Logros | `GET /logros` como visitante y como usuario con insignias | 200 con las 3 insignias; las del usuario marcadas como desbloqueadas | P1 | ✅ (parcial) |
| F-08 | Mascota sin sesión | `GET /mascota` sin autenticar | 302 a `login` | P1 | ❌ (F-01) |
| F-09 | Mascota con sesión | `GET /mascota` con usuario sin mascota | 200 y creación de la mascota por defecto | P1 | ✅ |
| F-10 | Alimentar mascota | `POST /mascota/alimentar` con sesión | 302 a `/mascota` y felicidad +15 | P1 | ⛔ |
| F-11 | Rutas inexistentes y métodos no permitidos | `GET /no-existe`, `DELETE /ranking` | 404 y 405 respectivamente | P3 | ⬜ |

### 6.4 Consola y scheduler (C)

| ID | Caso | Datos y pasos | Resultado esperado | Prio | Estado |
|---|---|---|---|---|---|
| C-01 | Generar snapshots | `php artisan gamification:generate-leaderboard` con XP de la semana | Exit 0 y snapshots creados | P1 | ⬜ |
| C-02 | Comando idempotente | Ejecutarlo dos veces la misma semana | Mismo conjunto de snapshots, sin duplicados | P1 | ⬜ |
| C-03 | Programación semanal | `php artisan schedule:list` | `gamification:generate-leaderboard` listado como semanal | P2 | ⬜ |

### 6.5 No funcionales (N)

| ID | Caso | Criterio | Cómo se mide | Prio | Estado |
|---|---|---|---|---|---|
| N-01 | Rendimiento de `/logros` | < 1 s con 3 insignias | Tiempo de respuesta de la petición | P2 | ❌ (F-03: 6,58 s) |
| N-02 | Rendimiento de `/ranking` | < 1 s con 100 filas | Petición con datos sembrados | P2 | ⬜ |
| N-03 | Generación semanal | < 5 s con 1.000 eventos de XP | Cronometrar el comando | P3 | ⬜ |
| N-04 | Idioma y título | `lang="es"` y `<title>` propio en cada vista | Inspección del HTML | P2 | ✅ |
| N-05 | Jerarquía de encabezados | `h1` único y sin saltos (`h1 → h2 → h3`) | Inspección y axe | P2 | ✅ |
| N-06 | Formularios y tablas | Todo campo con `label` asociado; tablas con `scope` y nombre accesible. Hoy `label for="happiness-bar"` apunta a un `div` sin ese `id` | Inspección y axe | P2 | ⬜ |
| N-07 | El estado no depende solo del color | Insignia bloqueada tiene texto además del color | Inspección visual y de código | P2 | ✅ |
| N-08 | Bootstrap local y con SRI válido | Cargado desde `public/vendor/`, sin CDN, con `integrity` correcto | Comparar el hash del archivo con el declarado | P1 | ❌ (F-06) |
| N-09 | CSRF y escape de salida | Todo `POST` con `@csrf`; el apodo se escapa en la vista | Revisión de Blade + prueba con `<script>` como apodo | P1 | ✅ |
| N-10 | Dependencias sin vulnerabilidades | `composer audit` sin avisos altos | `composer audit` | P2 | ⬜ |

### 6.6 Extremo a extremo manual (E)

| ID | Caso | Pasos | Resultado esperado | Prio | Estado |
|---|---|---|---|---|---|
| E-01 | Recorrido con lector de pantalla | Con NVDA y solo teclado: abrir `/`, `/ranking`, `/logros` y `/mascota`; recorrer encabezados, tabla y formulario | Todo el contenido se anuncia con nombre, rol y estado; el foco es visible y no queda atrapado | P1 | ⛔ (F-01) |
| E-02 | Alimentar la mascota | Con NVDA: entrar a `/mascota`, activar el botón de alimentar | Se anuncia la confirmación y el nuevo estado de felicidad | P1 | ⛔ (F-01) |

### 6.7 Casos bloqueados por dependencias (B)

No se ejecutan hoy. Se listan para que la trazabilidad con el planning quede completa.

| ID | Caso | Depende de | Qué probará |
|---|---|---|---|
| B-01 | Motor de evaluación de ejercicios | Módulo Learning | Acierto/error por tipo de ejercicio y retroalimentación en texto |
| B-02 | Traductor Braille | Componente Braille | Traducción correcta y resoluble solo con teclado |
| B-03 | Permisos por rol | Identity + Policies | `learner`, `editor` y `admin` con accesos distintos |
| B-04 | Inscripción y progreso | Learning | `lesson_progress` e idempotencia de la finalización (R-01) |
| B-05 | Subida de medios | Contenido | Validación de tipo real, tamaño y metadatos EXIF |

## 7. Datos de prueba

| Recurso | Origen | Notas |
|---|---|---|
| Usuarios | `User::factory()` en las pruebas | No se usan datos reales |
| Usuario de demo | `DatabaseSeeder` (`test@example.com`) | Idempotente; se ejecuta en cada arranque |
| Insignias | `BadgeSeeder` (3 insignias) | Idempotente |
| Especies de mascota | `PetSpeciesSeeder` (1 especie) | Idempotente |
| Fechas de racha | `Carbon::setTestNow()` | Necesario para U-08 y U-09 |
| Ranking | `UserStat` + `XpEvent` de la semana | Incluir un usuario con `show_in_ranking = false` |

## 8. Defectos conocidos

| ID | Defecto | Severidad | Evidencia | Casos que lo detectan |
|---|---|---|---|---|
| **F-01** | No existe la ruta `login`; una ruta con `auth` lanza `RouteNotFoundException` (~30 s de espera) | Alta — bloquea la demo | `use_cases.md` §8 | F-04, F-08, E-01, E-02 |
| **F-02** | Tras `up -d` hay ~10 s con HTTP 502 porque el healthcheck marca `healthy` antes de que PHP-FPM escuche | Media | `use_cases.md` §8 | Anexo C |
| **F-03** | `/logros` tarda 6,58 s; probable falta de precarga de relaciones | Media | `use_cases.md` §8 | N-01 |
| **F-04** | No existen rutas de autenticación (registro, login, logout) | Alta | `use_cases.md` §8 | F-04, F-05, F-06, F-10 |
| **F-05** (nuevo en este plan) | El worker de cola murió con `Table 'DBConstLeng.cache' doesn't exist` y `users` quedó vacío en la misma ventana | Media — la gamificación asíncrona no se procesó | Log de `queue` + `db:show --counts` (2026-12-02) | I-01, I-02, I-05, Anexo C |
| **F-06** (nuevo en este plan) | Las 3 vistas cargan Bootstrap desde CDN con un `integrity` que **no corresponde** al archivo publicado; el navegador rechaza la hoja de estilos. Además `public/vendor/` no existe, contra lo que exige el planning (T-05) | Alta — las páginas se ven sin estilos | SRI real `sha384-sRIl4kx…ZqJLB` ≠ declarado `sha384-sRIl3j1…C9D` | N-08 |

> F-05: la causa raíz no está confirmada. El error coincide con una ventana en la que el esquema se recreó; conviene revisar si alguna corrida de pruebas apunta a la base de desarrollo y si el worker debe tener `restart: unless-stopped`.

## 9. Riesgos técnicos y su prueba

| Riesgo | Descripción | Caso que lo vigila |
|---|---|---|
| R-01 | Sin guarda de idempotencia, repetir la finalización otorga XP dos veces | I-03 |
| R-02 | XP y racha escriben `user_stats` en jobs separados | I-04 |
| R-03 | El orden entre los 4 jobs no está garantizado | I-02, I-05 |
| R-04 | El estudiante ve el XP antes de que el worker lo procese | E-02, F-10 |
| R-05 | El XP es por lección, no por ejercicio | B-04 |

## 10. Brechas detectadas al escribir este plan

1. **No hay pruebas unitarias**: los 12 tests actuales son de feature; las fórmulas de nivel y de racha solo se prueban por un caso feliz.
2. **La cobertura es nominal**: varios tests comprueban solo `200` y el nombre de la vista, no el contenido ni la accesibilidad.
3. **La autenticación no se puede probar de punta a punta** mientras falte la ruta `login` (F-01/F-04).
4. **El paso de PHPStan en CI no es una puerta real**: ejecuta `vendor/bin/phpstan` con `|| true` y la dependencia no está instalada, así que siempre "pasa". Lo mismo ocurre con `composer audit`.
5. **El CSS no se aplica** por el SRI inválido (F-06), así que ninguna revisión visual es fiable hasta corregirlo.
6. **El worker de cola no tiene política de reinicio** y puede quedar caído sin que nadie lo note (F-05).

## 11. Criterios de entrada y salida

**Entrada** (todo debe cumplirse antes de ejecutar):

- Los 6 contenedores están `healthy` y `http://localhost:8080` responde 200.
- `php artisan migrate:status` sin migraciones pendientes y seeders aplicados.
- Rama con el árbol limpio y sin `.env` rastreado.

**Salida** (todo debe cumplirse para dar la fase por aprobada):

- 100 % de los casos **P1** en verde o con defecto documentado y aceptado.
- `php artisan test` sin fallos y `vendor/bin/pint --test` en PASS.
- `composer audit` sin vulnerabilidades de severidad alta.
- Los casos P2/P3 sin ejecutar quedan registrados como deuda, no como aprobados.
- Cada defecto nuevo tiene fila en la tabla de la sección 8 con evidencia reproducible.

## 12. Trazabilidad

| Requisito o artefacto | Casos |
|---|---|
| Planning §12.1 — cálculo de XP, niveles y rachas | U-01 a U-09, I-03 |
| Planning §12.1 — motor de evaluación de ejercicios | B-01 |
| Planning §12.1 — traductor Braille | B-02 |
| Planning §12.1 — permisos por rol | B-03, F-04 a F-06 |
| UC-13 Ver ranking semanal | F-02, F-03, U-13 |
| UC-14 Configurar ranking | F-04, F-05, F-06 |
| UC-15 Ver insignias | F-07, U-10, U-11 |
| UC-16 Cuidar mascota | F-08, F-09, F-10, U-12, E-02 |
| UC-23 Calcular ranking semanal | C-01, C-02, C-03, U-13 |
| WCAG 2.2 AA (`detailed_design.md` §11) | N-04 a N-08, E-01, E-02 |
| Riesgos R-01 a R-05 | I-03, I-04, I-05, E-02, B-04 |
| Definición de "Hecho" (§12.2) | Secciones 11 y Anexo C |

## 13. Plantilla de reporte de defecto

```text
ID:            F-XX
Título:        <qué falla, en una línea>
Severidad:     Alta | Media | Baja
Prioridad:     P1 | P2 | P3
Entorno:       <commit> · PHP <versión> · MySQL <versión> · navegador
Precondición:  <datos y sesión necesarios>
Pasos:         1. … 2. … 3. …
Esperado:      <resultado correcto>
Real:          <resultado observado>
Evidencia:     <log, captura o salida de comando>
Caso de prueba:<ID del plan>
Responsable:   <integrante>
```

## 14. Registro de la última ejecución

Fecha: 2026-12-02 · Rama `richard-ayala` · Commit `1738902`.

| Verificación | Comando | Resultado real |
|---|---|---|
| Pruebas automatizadas | `docker compose exec -T app php artisan test` | `Tests: 12 passed (22 assertions)` en 103,81 s |
| Estilo | `docker compose exec -T app ./vendor/bin/pint --test` | `PASS 60 files` |
| Esquema | `docker compose exec -T app php artisan db:show --counts` | 16 tablas; 9 migraciones aplicadas |
| Seeders | `docker compose exec -T app php artisan db:seed --force` | Idempotente, exit 0 |
| Dependencias | `composer audit` | No ejecutado en esta corrida (pendiente N-10) |

Los 12 tests existentes cubren U-01, U-06, U-07, U-10, U-12 (parcial), U-13 (parcial), I-01 (genérico), F-01, F-02, F-07 (parcial) y F-09. El resto de los casos de este plan está sin automatizar.

## Anexo A — Comandos

```bash
# Arranque y estado
docker compose up -d
docker compose ps

# Base de datos
docker compose exec -T app php artisan migrate:status
docker compose exec -T app php artisan db:seed --force

# Calidad
docker compose exec -T app php artisan test
docker compose exec -T app php artisan test --filter=GamificationTest
docker compose exec -T app ./vendor/bin/pint --test
docker compose exec -T app composer audit

# Consola y scheduler
docker compose exec -T app php artisan gamification:generate-leaderboard
docker compose exec -T app php artisan schedule:list
docker compose exec -T app php artisan queue:work --tries=3 --timeout=90
```

## Anexo B — Checklist manual de accesibilidad

Se revisa en `/`, `/ranking`, `/logros` y `/mascota`.

- [ ] `lang="es"` y `<title>` único por página.
- [ ] Un solo `h1` y jerarquía sin saltos.
- [ ] Enlace "saltar al contenido" y foco visible en todos los interactivos.
- [ ] Todo el recorrido se completa solo con teclado, sin trampas de foco.
- [ ] Formularios con `label` asociado y mensajes de error anunciados.
- [ ] Tablas con `scope` en encabezados y nombre accesible.
- [ ] Estado de las insignias comprensible sin depender del color.
- [ ] Contraste mínimo 4,5:1 en texto normal y 3:1 en texto grande.
- [ ] Contenido comprensible al 200 % de zoom y en 320 px de ancho.
- [ ] Con NVDA: encabezados, tabla y confirmaciones se anuncian con su rol.

## Anexo C — Checklist de regresión por pull request

- [ ] `docker compose up -d` deja los 6 servicios `healthy` y `http://localhost:8080` responde 200 (F-02).
- [ ] `php artisan test` y `pint --test` en verde.
- [ ] Migraciones y seeders idempotentes (dos ejecuciones seguidas sin error).
- [ ] El worker de cola sigue vivo después de procesar un `LessonCompleted` (F-05).
- [ ] Las vistas cargan su hoja de estilos desde `public/vendor/` (F-06).
- [ ] Ningún `.env`, clave ni contraseña en el diff.
- [ ] Los casos P1 afectados por el cambio se ejecutaron y su resultado quedó registrado.
