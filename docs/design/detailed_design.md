# Documento de diseño detallado — Conecta

| Campo | Valor |
|---|---|
| **Proyecto** | Conecta (provisional) — plataforma web de cursos interactivos de comunicación inclusiva |
| **Materia** | Construcción de Software |
| **Equipo** | 8 integrantes |
| **Alcance de este documento** | Primer parcial (50% del proyecto) |
| **Autor / coordinación** | Richard Gabriel Ayala Navarrete — integrante 7 (documentación, diagramas y plan de pruebas) |
| **Versión** | 1.0 |
| **Fecha** | 2026-12-01 |
| **Estado** | Borrador para revisión del equipo |
| **Fuente de verdad** | [`docs/planning_plataforma_lenguaje_inclusivo.md`](../planning_plataforma_lenguaje_inclusivo.md) |

## Control de versiones

| Versión | Fecha | Autor | Cambio |
|---|---|---|---|
| 1.0 | 2026-12-01 | Richard Ayala | Versión inicial: arquitectura, modelo de datos, diagrama de clases del dominio y estado real de implementación |

---

## 1. Propósito del documento

Este documento describe **cómo está construido Conecta**: su arquitectura, sus módulos, su modelo de datos, los patrones de diseño aplicados, las decisiones de seguridad y accesibilidad, y el estado real de implementación al cierre del primer parcial.

No reemplaza al planning: lo **detalla**. Cuando existe una diferencia entre lo planificado y lo implementado, se indica explícitamente en la sección 5 y en la sección 15.

## 2. Referencias

| Documento | Uso |
|---|---|
| [`docs/planning_plataforma_lenguaje_inclusivo.md`](../planning_plataforma_lenguaje_inclusivo.md) | Fuente de verdad funcional y técnica |
| [`AGENT_GUIDE.md`](../../AGENT_GUIDE.md) | Reglas de trabajo, stack y validación previa |
| [`INTEGRANTES_RESPONSABILIDADES.md`](../../INTEGRANTES_RESPONSABILIDADES.md) | Reparto de responsabilidades del primer parcial |
| `docker-compose.yml`, `docker/php/Dockerfile`, `docker/nginx/default.conf` | Entorno de ejecución real |
| `src/database/migrations/` | Esquema real de la base de datos |

---

## 3. Visión general del sistema

### 3.1 Problema y propuesta de valor

Aprender Braille o lengua de señas requiere habitualmente cursos presenciales costosos o recursos dispersos sin seguimiento del progreso. Conecta ofrece **lecciones cortas, práctica inmediata y gamificación sana** (XP, niveles, rachas, ranking, insignias y mascota virtual), de forma gratuita o de muy bajo costo.

### 3.2 Actores

| Actor | Descripción | Permisos esperados |
|---|---|---|
| **Visitante** | Persona sin sesión iniciada | Ver catálogo público de cursos y páginas informativas |
| **Estudiante** (`learner`) | Usuario registrado | Inscribirse, hacer lecciones, ver su progreso, ranking, insignias y mascota |
| **Editor** (`editor`) | Miembro del equipo de contenido | Crear y editar cursos, lecciones, ejercicios y medios |
| **Administrador** (`admin`) | Responsable del sistema | Todo lo del editor + gestión de usuarios y roles |
| **Scheduler / Queue** | Procesos automáticos | Cálculo del ranking semanal, listeners en cola, rachas |

> **Estado real:** el rol (`learner`, `editor`, `admin`) y su autorización por Policies pertenecen al módulo **Identity**, que **aún no está implementado** en este repositorio (ver sección 5).

El detalle de cada caso de uso, con su estado de implementación y los hallazgos verificados, está en [`use_cases.md`](use_cases.md).

### 3.3 Alcance del primer parcial

Se entrega un **avance funcional**: entorno Docker operativo, base de datos migrada, y los módulos principales en construcción. El segundo parcial completa el resto del MVP.

---

## 4. Arquitectura

### 4.1 Estilo arquitectónico

**Monolito modular en capas**, una sola aplicación Laravel 13 con Blade (sin React ni Vue, sin microservicios). La lógica de negocio se aísla en **Actions/Services** dentro de cada módulo de dominio; los controladores solo orquestan.

| Capa | Responsabilidad | Ubicación |
|---|---|---|
| Presentación | Rutas, controladores, Form Requests, vistas Blade | `src/routes/`, `src/app/Modules/*/Http/`, `src/resources/views/` |
| Dominio | Reglas de negocio en Actions/Services, eventos y listeners | `src/app/Modules/*/Actions/`, `Events/`, `Listeners/` |
| Persistencia | Modelos Eloquent y migraciones | `src/app/Modules/*/Models/`, `src/app/Models/`, `src/database/migrations/` |
| Autorización | Policies por rol | `src/app/Modules/*/Policies/` (planificado) |
| Transversal | Accesibilidad, i18n, seguridad, auditoría | Configuración de Laravel + vistas |

### 4.2 Diagrama de componentes

```mermaid
flowchart TB
    B[Navegador accesible<br/>teclado y lector de pantalla] --> N[Nginx<br/>puerto 8080]
    N --> A[Laravel 13 · PHP-FPM 8.5]

    subgraph APP[Aplicación Laravel — monolito modular]
        direction TB
        R[Rutas + Controladores + Form Requests]
        AC[Actions / Services de dominio]
        MD[Modelos Eloquent]
        PO[Policies por rol]
        EV[Eventos + Listeners en cola]
        R --> AC
        AC --> MD
        R --> PO
        AC --> EV
    end

    A --> APP
    MD --> DB[(MySQL 9.7)]
    EV --> Q[(Cola en base de datos)]
    W[queue worker] --> Q
    SCH[scheduler] --> AC
    MD --> ST[(storage/app — medios privados)]
    MAIL[Mailpit :8025] --- A
```

### 4.3 Servicios del entorno

| Servicio | Imagen | Función |
|---|---|---|
| `nginx` | `nginx:stable` | Servidor web, expone `:8080` |
| `app` | Imagen propia sobre `php:8.5-fpm` | Laravel + PHP-FPM, ejecuta el setup al arrancar |
| `queue` | Misma imagen de `app` | Procesa listeners en cola (`ShouldQueue`) |
| `scheduler` | Misma imagen de `app` | Tareas programadas (ranking semanal) |
| `db` | `mysql:9.7` | Base de datos, puerto expuesto solo a `127.0.0.1` |
| `mailpit` | `axllent/mailpit` | Bandeja de correo de pruebas, `:8025` |

No se usa Redis ni Node: sesiones, caché y colas viven en MySQL.

### 4.4 Estructura de carpetas

```
src/
├── app/
│   ├── Models/                 User (modelo compartido)
│   ├── Modules/
│   │   └── Gamification/       único módulo implementado hoy
│   │       ├── Actions/        AwardXp, UpdateStreak, EvaluateAndAwardBadges,
│   │       │                   FeedPet, EvolvePet, CalculateWeeklyLeaderboard
│   │       ├── Console/Commands/  gamification:generate-leaderboard
│   │       ├── Events/         LessonCompleted
│   │       ├── Http/Controllers/  Achievement, Leaderboard, Pet
│   │       ├── Listeners/      AwardXp, UpdateStreak, EvaluateBadges, FeedPet
│   │       └── Models/         Badge, UserBadge, UserStat, XpEvent,
│   │                           PetSpecies, UserPet, LeaderboardSnapshot
│   └── Providers/AppServiceProvider.php   registro de listeners
├── database/migrations/        16 tablas (ver sección 7)
├── database/seeders/           DatabaseSeeder, BadgeSeeder, PetSpeciesSeeder
├── resources/views/            welcome + gamification/{achievements,leaderboard,pet}
├── routes/web.php              rutas web
└── routes/console.php          schedule del ranking semanal
```

> La estructura definitiva del planning (`Identity`, `Learning`, `Braille`, `Sign`, `Content` como carpetas de `app/Modules/`) se irá creando a medida que cada integrante entregue su módulo. Hoy solo existe `Gamification`.

---

## 5. Módulos y estado real de implementación

| Módulo | Responsable | Estado al cierre de este documento | Evidencia verificada |
|---|---|---|---|
| **Gamification** | Peter Pinela | ✅ Implementado (XP, niveles, rachas, ranking, insignias, mascota) | 22 archivos PHP, 8 tablas, 5 rutas, 4 tests de feature |
| **Identity** | Maik Bermeo | ⬜ No implementado | No existe `app/Modules/Identity/`; `users` no tiene columna `role` |
| **Learning** | Andrés Dueñas | ⬜ No implementado | No existen tablas `courses`, `units`, `lessons`, `exercises` |
| **Braille** | Benjamín Espinoza | ⬜ No implementado | No existe `app/Modules/Braille/` ni componente de celda |
| **Sign** | Gredy Pionce | ⬜ No implementado | No existen `media_assets` ni reproductor |
| **Content (admin)** | Andrés Dueñas | ⬜ No implementado | No hay panel de administración ni Policies |
| **Infraestructura / CI** | Antony Tandazo | ✅ Entorno operativo | 6 contenedores healthy, PHP 8.5.13, MySQL 9.7.4, Laravel 13.40.0 |
| **Documentación** | Richard Ayala | 🔄 En curso | Este documento (D1) |
| **Manuales / entrega** | Adrian Villalba | ⬜ Pendiente | — |

**Consecuencia para el diseño:** el diagrama de clases de la sección 8 incluye las entidades **planificadas** del resto de módulos, marcadas con `<<planned>>`, para que el documento sirva de contrato entre integrantes. Solo las marcadas `<<implemented>>` existen hoy en la base de datos.

---

## 6. Patrones de diseño aplicados

| Patrón | Dónde se aplica | Evidencia en el código |
|---|---|---|
| **MVC** | Toda la aplicación | `routes/web.php` → `Http/Controllers` → vistas Blade |
| **Action / Service** | Reglas de negocio fuera de controladores | `AwardXpAction`, `UpdateStreakAction`, `FeedPetAction`, `EvolvePetAction`, `EvaluateAndAwardBadgesAction`, `CalculateWeeklyLeaderboardAction` |
| **Observer / Eventos** | Gamificación desacoplada del aprendizaje | `LessonCompleted` + 4 listeners registrados en `AppServiceProvider::boot()` |
| **Cola / asincronía** | Listeners que no bloquean la petición | Los 4 listeners implementan `ShouldQueue` |
| **State** | Etapas de la mascota | `EvolvePetAction` + `pet_species.stages` (JSON con `xp_required`) |
| **Command / Scheduler** | Ranking semanal | `gamification:generate-leaderboard` + `Schedule::command(...)->weekly()` |
| **Dependency Injection** | Acciones inyectadas en listeners | Constructores de los listeners reciben la Action por tipo |
| **Strategy** | Evaluadores de ejercicios (uno por tipo) | ⬜ Planificado en `Learning` (sección 7.3 del planning) |
| **Policy** | Permisos por rol | ⬜ Planificado en `Identity` |
| **Factory / Seeder** | Datos de prueba y demostración | `UserFactory`, `DatabaseSeeder`, `BadgeSeeder`, `PetSpeciesSeeder` |

### 6.1 Regla de idempotencia de seeders

El entrypoint del contenedor ejecuta `php artisan db:seed --force` en **cada arranque**, por lo que todos los seeders deben ser idempotentes:

- `BadgeSeeder` y `PetSpeciesSeeder` usan `updateOrCreate` ✅
- `DatabaseSeeder` usaba `User::factory()->create()` y fallaba en el segundo arranque con `Duplicate entry 'test@example.com'`. **Corregido** con `User::firstOrCreate(['email' => ...])` ✅ (ver sección 14, incidencia I-01)

---

## 7. Modelo de datos

### 7.1 Convenciones

- Tablas y código en **inglés**; textos de interfaz en **español** mediante archivos de idioma.
- Claves primarias autoincrementales (`id`), claves foráneas con `constrained()` y borrado en cascada en datos dependientes del usuario.
- Fechas con `timestamps()`; estados con `string` o `boolean` explícitos.
- Datos estructurados variables en columnas **JSON** (`criteria`, `stages`).
- Motor: MySQL 9.7.4, `utf8mb4` / `utf8mb4_0900_ai_ci`.

### 7.2 Tablas implementadas (verificadas en la base de datos `DBConstLeng`)

| Tabla | Columnas clave | Notas |
|---|---|---|
| `users` | `id`, `name`, `email` (unique), `email_verified_at`, `password`, `remember_token` | Modelo compartido. Sin `role` todavía |
| `user_stats` | `id`, `user_id` FK, `total_xp`, `level`, `current_streak`, `best_streak`, `last_activity_date`, `coins`, `display_name`, `show_in_ranking` | Resumen para consultas rápidas |
| `xp_events` | `id`, `user_id` FK, `source_type`, `source_id`, `amount` | **Libro de movimientos**: el ranking se calcula desde aquí |
| `badges` | `id`, `key` (unique), `name`, `description`, `icon`, `criteria` (JSON) | Catálogo de insignias |
| `user_badges` | `id`, `user_id` FK, `badge_id` FK, `awarded_at`, unique(`user_id`,`badge_id`) | Evita insignias duplicadas |
| `pet_species` | `id`, `name`, `stages` (JSON) | Etapas con `xp_required` |
| `user_pets` | `id`, `user_id` FK, `pet_species_id` FK, `name`, `stage`, `happiness`, `last_fed_at` | Mascota por usuario |
| `leaderboard_snapshots` | `id`, `week_start`, `user_id` FK, `xp`, `rank`, index(`week_start`,`rank`) | Foto semanal del ranking |

Tablas de framework: `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `sessions`, `password_reset_tokens`, `migrations`.

### 7.3 Tablas planificadas (según el planning, sección 7.2)

| Tabla | Módulo | Campos clave |
|---|---|---|
| `profiles` | Identity | `user_id`, `display_name`, `bio`, `avatar_key`, `show_in_ranking`, `accessibility_prefs` (JSON) |
| `courses` | Learning | `slug`, `title`, `description`, `language_type`, `variant`, `level`, `is_published` |
| `units` | Learning | `course_id`, `position`, `title` |
| `lessons` | Learning | `unit_id`, `position`, `title`, `summary`, `est_minutes`, `xp_reward` |
| `lesson_contents` | Learning | `lesson_id`, `position`, `type`, `body`, `media_asset_id`, `alt_text`, `transcript` |
| `exercises` | Learning | `lesson_id`, `position`, `type`, `prompt`, `payload` (JSON), `xp_reward`, `hint` |
| `media_assets` | Content | `disk`, `path`, `mime`, `duration`, `alt_text`, `transcript`, `credit`, `license` |
| `enrollments` | Learning | `user_id`, `course_id`, `status`, `started_at`, `completed_at` |
| `lesson_progress` | Learning | `user_id`, `lesson_id`, `status`, `score`, `attempts`, `completed_at` |
| `exercise_attempts` | Learning | `user_id`, `exercise_id`, `is_correct`, `answer` (JSON), `time_ms` |
| `pet_items` | Gamification | Accesorios desbloqueables con monedas |
| `content_reports` | Content | `user_id`, `target_type`, `target_id`, `message`, `status` |
| `audit_log` | Transversal | `user_id`, `action`, `entity`, `old_values`, `new_values` |

### 7.4 Reglas de integridad

1. Un usuario tiene **como máximo una** fila en `user_stats` y **como máximo una** en `user_pets` (relación 1:1 lógica, garantizada por el código con `firstOrCreate`).
2. `user_badges` es única por (`user_id`, `badge_id`).
3. `xp_events` es un libro **solo de inserción**: nunca se actualiza ni se borra un movimiento; el total se recalcula desde aquí.
4. Borrar un usuario elimina en cascada sus estadísticas, eventos de XP, insignias, mascota y snapshots.
5. `leaderboard_snapshots` se regenera por semana: antes de insertar se borran las filas de ese `week_start`.

---

## 8. Diagrama de clases del dominio

**Leyenda**

- `<<implemented>>`: entidad existente en la base de datos y con modelo Eloquent en el repositorio (verificado).
- `<<planned>>`: entidad definida en el planning, aún sin migración ni modelo.
- Las multiplicidades reflejan las reglas de negocio descritas en 7.4.

```mermaid
classDiagram
    direction LR

    class User {
        <<implemented>>
        +int id
        +string name
        +string email
        +datetime email_verified_at
        +string password
        +datetime created_at
        +datetime updated_at
    }

    class UserStat {
        <<implemented>>
        +int id
        +int user_id
        +int total_xp
        +int level
        +int current_streak
        +int best_streak
        +date last_activity_date
        +int coins
        +string display_name
        +bool show_in_ranking
    }

    class XpEvent {
        <<implemented>>
        +int id
        +int user_id
        +string source_type
        +int source_id
        +int amount
        +datetime created_at
    }

    class Badge {
        <<implemented>>
        +int id
        +string key
        +string name
        +string description
        +string icon
        +array criteria
    }

    class UserBadge {
        <<implemented>>
        +int id
        +int user_id
        +int badge_id
        +datetime awarded_at
    }

    class PetSpecies {
        <<implemented>>
        +int id
        +string name
        +array stages
    }

    class UserPet {
        <<implemented>>
        +int id
        +int user_id
        +int pet_species_id
        +string name
        +int stage
        +int happiness
        +datetime last_fed_at
    }

    class LeaderboardSnapshot {
        <<implemented>>
        +int id
        +date week_start
        +int user_id
        +int xp
        +int rank
    }

    class Profile {
        <<planned>>
        +int id
        +int user_id
        +string display_name
        +string bio
        +string avatar_key
        +bool show_in_ranking
        +array accessibility_prefs
    }

    class Course {
        <<planned>>
        +int id
        +string slug
        +string title
        +string description
        +string language_type
        +string variant
        +string level
        +bool is_published
    }

    class Unit {
        <<planned>>
        +int id
        +int course_id
        +int position
        +string title
    }

    class Lesson {
        <<planned>>
        +int id
        +int unit_id
        +int position
        +string title
        +string summary
        +int est_minutes
        +int xp_reward
    }

    class LessonContent {
        <<planned>>
        +int id
        +int lesson_id
        +int position
        +string type
        +text body
        +int media_asset_id
        +string alt_text
        +string transcript
    }

    class Exercise {
        <<planned>>
        +int id
        +int lesson_id
        +int position
        +string type
        +string prompt
        +array payload
        +int xp_reward
        +string hint
    }

    class MediaAsset {
        <<planned>>
        +int id
        +string disk
        +string path
        +string mime
        +int duration
        +string alt_text
        +string transcript
        +string credit
        +string license
    }

    class Enrollment {
        <<planned>>
        +int id
        +int user_id
        +int course_id
        +string status
        +datetime started_at
        +datetime completed_at
    }

    class LessonProgress {
        <<planned>>
        +int id
        +int user_id
        +int lesson_id
        +string status
        +int score
        +int attempts
        +datetime completed_at
    }

    class ExerciseAttempt {
        <<planned>>
        +int id
        +int user_id
        +int exercise_id
        +bool is_correct
        +array answer
        +int time_ms
    }

    class ContentReport {
        <<planned>>
        +int id
        +int user_id
        +string target_type
        +int target_id
        +string message
        +string status
    }

    User "1" --> "0..1" UserStat : acumula
    User "1" --> "0..1" Profile : tiene
    User "1" --> "0..*" XpEvent : gana
    User "1" --> "0..*" UserBadge : obtiene
    Badge "1" --> "0..*" UserBadge : otorga
    User "1" --> "0..1" UserPet : cuida
    PetSpecies "1" --> "0..*" UserPet : define
    User "1" --> "0..*" LeaderboardSnapshot : posiciona
    User "1" --> "0..*" Enrollment : se_inscribe
    Course "1" --> "0..*" Enrollment : recibe
    Course "1" --> "0..*" Unit : contiene
    Unit "1" --> "0..*" Lesson : contiene
    Lesson "1" --> "0..*" LessonContent : muestra
    Lesson "1" --> "0..*" Exercise : practica
    Lesson "1" --> "0..*" LessonProgress : registra
    User "1" --> "0..*" LessonProgress : avanza
    Exercise "1" --> "0..*" ExerciseAttempt : recibe
    User "1" --> "0..*" ExerciseAttempt : intenta
    MediaAsset "1" --> "0..*" LessonContent : usa
    User "1" --> "0..*" ContentReport : reporta

    note for User "El rol learner/editor/admin se agrega en el modulo Identity (planificado)"
    note for UserStat "Una fila por usuario. total_xp se recalcula desde xp_events"
    note for XpEvent "Libro de solo insercion: nunca se actualiza ni se borra"
    note for LeaderboardSnapshot "Se regenera por semana desde xp_events de quienes optaron por el ranking"
```

### 8.1 Correspondencia con el código

| Clase | Modelo Eloquent | Migración |
|---|---|---|
| `User` | `src/app/Models/User.php` | `0001_01_01_000000_create_users_table.php` |
| `UserStat` | `src/app/Modules/Gamification/Models/UserStat.php` | `2026_12_01_032146_create_user_stats_table.php` + `..._add_ranking_preferences_to_user_stats_table.php` |
| `XpEvent` | `.../Models/XpEvent.php` | `2026_12_01_032146_create_xp_events_table.php` |
| `Badge` | `.../Models/Badge.php` | `2026_12_01_032147_create_badges_tables.php` |
| `UserBadge` | `.../Models/UserBadge.php` | `2026_12_01_032147_create_badges_tables.php` |
| `PetSpecies` | `.../Models/PetSpecies.php` | `2026_12_01_032150_create_pets_tables.php` |
| `UserPet` | `.../Models/UserPet.php` | `2026_12_01_032150_create_pets_tables.php` |
| `LeaderboardSnapshot` | `.../Models/LeaderboardSnapshot.php` | `2026_12_01_035808_create_leaderboard_snapshots_table.php` |

---

## 9. Diseño de la gamificación por eventos

La gamificación **no se mezcla** con el código de las lecciones. Al completar una lección se dispara `LessonCompleted` y cada módulo interesado reacciona de forma independiente.

```mermaid
flowchart LR
    LC[LessonCompleted<br/>user, lessonId, xpReward] --> A[AwardXpListener<br/>+XP y monedas, nivel]
    LC --> S[UpdateStreakListener<br/>racha diaria]
    LC --> B[EvaluateBadgesListener<br/>insignias]
    LC --> P[FeedPetListener<br/>felicidad y evolucion]

    A --> T1[(xp_events + user_stats)]
    S --> T1
    B --> T2[(user_badges)]
    P --> T3[(user_pets)]
```

Los cuatro listeners implementan `ShouldQueue`: se ejecutan en el servicio `queue`, por lo que la respuesta al estudiante no espera a la gamificación.

> El flujo completo, paso a paso y con sus flujos alternativos, está en el [diagrama de secuencia "Completar una lección"](sequence_complete_lesson.md).

### 9.1 Reglas implementadas (verificadas en el código)

| Elemento | Regla real en el código | Ubicación |
|---|---|---|
| **XP por lección** | `xpReward` del evento, por defecto **10** | `Events/LessonCompleted.php` |
| **Registro de XP** | Se inserta una fila en `xp_events` por cada otorgamiento | `Actions/AwardXpAction.php` |
| **Monedas** | `coins += int(amount / 5)` → 1 moneda por cada 5 XP | `Actions/AwardXpAction.php` |
| **Nivel** | `level = max(1, floor(total_xp / 100) + 1)` → sube cada 100 XP | `Actions/AwardXpAction.php` |
| **Racha** | Sin actividad previa → 1 · misma fecha → sin cambio · ayer → +1 · más antiguo → reinicia a 1 · `best_streak` guarda el máximo | `Actions/UpdateStreakAction.php` |
| **Insignias** | `first_lesson`, `streak_7` (racha ≥ 7), `level_5` (nivel ≥ 5); nunca se duplican | `Actions/EvaluateAndAwardBadgesAction.php` |
| **Mascota — felicidad** | `happiness = min(100, happiness + 15)`; crea la mascota si no existe | `Actions/FeedPetAction.php` |
| **Mascota — evolución** | Etapas Huevo 0 XP · Cría 50 · Joven 150 · Adulta 300 | `Actions/EvolvePetAction.php`, `PetSpeciesSeeder` |
| **Ranking semanal** | Suma de `xp_events` de la semana, solo usuarios con `show_in_ranking = true`, orden descendente y `rank` 1..n | `Actions/CalculateWeeklyLeaderboardAction.php` |
| **Programación** | Comando `gamification:generate-leaderboard` semanal | `routes/console.php` |

### 9.2 Observaciones para la revisión del equipo

1. `EvaluateAndAwardBadgesAction` otorga `first_lesson` de forma incondicional; funciona porque la consulta de duplicados impide repetirla, pero convendría evaluarla contra el criterio `lessons_completed >= 1` cuando exista `lesson_progress`.
2. `UserStat.display_name` duplica el propósito de `profiles.display_name` (planificado). Al implementar Identity conviene unificar la fuente del apodo del ranking.
3. La fórmula de nivel es lineal (100 XP por nivel); el planning propone una **curva creciente**. Decisión pendiente para el segundo parcial.

---

## 10. Diseño de seguridad

| Riesgo (OWASP) | Medida en Conecta | Estado |
|---|---|---|
| Inyección SQL | Eloquent y consultas parametrizadas; sin SQL concatenado | ✅ |
| XSS | Escape automático de Blade (`{{ }}`); CSP pendiente | 🟡 Parcial |
| CSRF | Token en todos los formularios POST (`@csrf`) | ✅ |
| Autenticación | Hash `bcrypt`/`argon2id` vía cast `hashed`; login y verificación de correo pendientes | 🟡 Parcial |
| Control de acceso | `auth` middleware en `/mascota` y preferencias de ranking; Policies pendientes | 🟡 Parcial |
| Subida de archivos | Validación de tipo real, EXIF y almacenamiento privado pendientes | ⬜ |
| Configuración | `APP_DEBUG=true` solo en local; secretos en `.env` fuera de Git; MySQL expuesto solo a `127.0.0.1` | ✅ |
| Cabeceras | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` en Nginx | ✅ |
| Registro de acciones | `audit_log` planificado | ⬜ |

Regla permanente: **`.env` nunca se versiona**. La plantilla versionada es `.env.example` (raíz, variables de Docker) y `src/.env.example` (variables de Laravel).

---

## 11. Diseño de accesibilidad (WCAG 2.2 AA)

La plataforma enseña comunicación inclusiva, por lo que la accesibilidad es un **requisito funcional**, no un extra.

| Área | Decisión de diseño |
|---|---|
| Estructura | HTML semántico (`header`, `nav`, `main`, `footer`), un solo `h1` por página, jerarquía de encabezados correcta |
| Teclado | Todo interactivo alcanzable con `Tab`, foco visible, sin trampas de foco |
| Lector de pantalla | `aria-label` en controles, `aria-live="polite"` para la retroalimentación de ejercicios |
| Contraste | Mínimo 4.5:1 en texto; modo de alto contraste activable desde preferencias |
| Texto | Tamaño ajustable; nunca texto dentro de imágenes |
| Video de señas | Sin audio obligatorio, con descripción textual y transcripción |
| Movimiento | Respetar `prefers-reduced-motion`; animaciones de la mascota desactivables |
| Objetivos táctiles | Mínimo 44 × 44 px |
| Formularios | Etiqueta asociada a cada campo; errores explicados en texto, no solo con color |
| Braille | La celda debe resolverse con teclado (F D S J K L) y anuncios de texto, no solo con clic |

**Pendiente de verificación:** auditoría con axe/Lighthouse en CI y prueba manual con NVDA (responsable: Maik Bermeo, con apoyo de Gredy Pionce).

---

## 12. Entorno de ejecución verificado

Validación ejecutada el 2026-12-01 con salidas reales:

| Verificación | Comando | Resultado |
|---|---|---|
| Docker | `docker --version` | `Docker version 29.9.2, build a82e528` |
| Docker Compose | `docker compose version` | `Docker Compose version v5.6.1` |
| Build | `docker compose build --pull` | `Image conecta-app:dev Built` (sin errores) |
| Servicios | `docker compose ps` | 6/6 `running`; `app`, `db`, `mailpit` en `healthy` |
| PHP | `docker compose exec -T app php -v` | `PHP 8.5.13 (cli)` → cumple ≥ 8.5.12 |
| Laravel | `docker compose exec -T app php artisan --version` | `Laravel Framework 13.40.0` |
| MySQL vivo | `mysqladmin ping -uroot -p... --silent` | `mysqld is alive` (exit 0) |
| Versión MySQL | `SELECT VERSION();` | `9.7.4` → cumple ≥ 9.7.4 |
| Base de datos | `information_schema.tables` | 16 tablas en `DBConstLeng` |
| Aplicación | `GET http://localhost:8080` | `HTTP 200 OK`, 70 403 bytes, `<title>Conecta</title>` |
| Seeders | `php artisan db:seed --force` ×2 | exit 0 en ambas ejecuciones (idempotente) |

---

## 13. Convenciones de desarrollo

1. Código, tablas y commits en **inglés**; textos de interfaz en **español** (archivos de idioma).
2. Lógica de negocio en **Actions/Services**; los controladores solo orquestan y validan con Form Requests.
3. Commits pequeños tipo **Conventional Commits** (`feat:`, `fix:`, `docs:`, `test:`, `refactor:`), sin atribución de IA.
4. Seeders **idempotentes** obligatoriamente (el entrypoint los ejecuta en cada arranque).
5. Cada funcionalidad crítica lleva **pruebas**; antes de cerrar una tarea se ejecutan `php artisan test` y Pint.
6. No se agregan dependencias (Composer o npm) sin aprobación del equipo.
7. Todo comando PHP/Composer/Artisan/MySQL se ejecuta con `docker compose exec`.

---

## 14. Incidencias detectadas y resueltas en esta revisión

| ID | Incidencia | Impacto | Acción |
|---|---|---|---|
| **I-01** | `DatabaseSeeder` no era idempotente: `User::factory()->create()` con `test@example.com` lanzaba `SQLSTATE[23000] ... Duplicate entry 'test@example.com'` y el contenedor `app` salía con código 1 en el segundo arranque | **Crítico**: `docker compose up -d` dejaba la aplicación caída para todo el equipo | Corregido con `User::firstOrCreate(['email' => ...])`. Verificado con dos `db:seed` consecutivos (exit 0) |
| **I-02** | Faltaba `.env.example` en la raíz y `.gitignore` lo excluía con `/.env.example` | Bloqueaba la validación previa obligatoria y el arranque de nuevos integrantes | Creado `.env.example` y eliminada la regla del `.gitignore` |
| **I-03** | `.gitignore` excluía `docs/`, por lo que la documentación y los diagramas no se versionaban | Riesgo de pérdida del entregable de documentación | Eliminada la regla `docs/` del `.gitignore` |

### 14.1 Observaciones abiertas (no bloqueantes)

| ID | Observación | Responsable sugerido |
|---|---|---|
| **O-01** | `src/config/app.php` fija `'timezone' => 'UTC'` y no lee `APP_TIMEZONE` del `.env` (`America/Argentina/Buenos_Aires`) | Antony Tandazo |
| **O-02** | No existe `src/public/vendor/` con Bootstrap 5.3.8, requerido por el stack | Gredy Pionce |
| **O-03** | `users` no tiene columna `role`; sin ella no se pueden implementar las Policies | Maik Bermeo |
| **O-04** | `docker/php/entrypoint.sh` aparece modificado en Git solo por fin de línea (LF → CRLF) | Antony Tandazo |
| **O-05** | El título de la página principal es "Conecta" pero la vista sigue siendo la de bienvenida de Laravel | Gredy Pionce |
| **O-06** | No existe ruta `login`; entrar a `/mascota` sin sesión lanza `RouteNotFoundException: Route [login] not defined` (ver `use_cases.md`, F-01) | Maik Bermeo |
| **O-07** | El healthcheck de `app` comprueba `/tmp/ready` antes de que PHP-FPM escuche; tras `up -d` hay ~10 s con HTTP 502 (ver `use_cases.md`, F-02) | Antony Tandazo |
| **O-08** | `/logros` tarda 6,58 s; probable falta de precarga de relaciones (ver `use_cases.md`, F-03) | Peter Pinela |

---

## 15. Trazabilidad con el planning

| Tarea del planning | Descripción | Estado |
|---|---|---|
| T-00 | Estructura del repositorio y Docker Compose | ✅ |
| T-01 | Laravel 13 en `src/`, idioma `es`, migraciones | ✅ |
| T-02 | Verificación de versiones (PHP ≥ 8.5.12, MySQL ≥ 9.7.4) | ✅ |
| T-03 | CI en GitHub Actions | ✅ (`.github/workflows/ci.yml` presente) |
| T-04 | README con arranque en 3 pasos | ✅ |
| T-05 | Layout base accesible con Bootstrap 5.3.8 | 🟡 Parcial (falta `public/vendor/`) |
| T-10 | Registro, login, verificación de correo | ⬜ |
| T-11 | Roles y Policies | ⬜ |
| T-12 | Perfil y preferencias de accesibilidad | ⬜ |
| T-20 | Migraciones y modelos de cursos y lecciones | ⬜ |
| T-21 | Catálogo público de cursos | ⬜ |
| T-22 | Panel de administración | ⬜ |
| T-23 | Subida segura de medios | ⬜ |
| T-24 | Seeder idempotente con curso de ejemplo | 🟡 (seeders de gamificación sí, curso no) |
| T-30 | Motor de evaluación con Strategy | ⬜ |
| T-31 | Pantalla de lección con retroalimentación | ⬜ |
| T-32 | Progreso e intentos | ⬜ |
| T-33 | Celda Braille y traductor | ⬜ |
| T-40 | Evento `LessonCompleted` y listeners | ✅ |
| T-41 | `xp_events` + `user_stats`, niveles y rachas | ✅ |
| T-42 | Ranking semanal con scheduler | ✅ |
| T-43 | Insignias y pantalla de logros | ✅ |
| T-44 | Mascota: especies, etapas, evolución | ✅ |
| T-50 | Perfil público | ⬜ |
| T-51 | Reporte de errores de contenido | ⬜ |
| T-52 | Auditoría de accesibilidad | ⬜ |
| T-53 | Revisión de seguridad OWASP | 🟡 Parcial (ver sección 10) |
| T-54 | Datos de demostración | 🟡 (gamificación sí, cursos no) |

---

## Anexo A — Cómo visualizar los diagramas

Los diagramas están escritos en **Mermaid**, que se renderiza nativamente en GitHub, GitLab y en la vista previa de Markdown de Visual Studio Code (extensión *Markdown Preview Mermaid Support*).

Alternativas si se necesita exportar a imagen para la entrega:

1. **archify.si** — pegar el bloque Mermaid y exportar PNG/SVG.
2. **mermaid.live** — editor oficial, permite exportar PNG/SVG.
3. **Draw.io / Lucidchart** — importar el archivo `.mmd` o redibujar con la plantilla UML de la asignatura.

Recomendación para la entrega del parcial: exportar cada diagrama a **SVG** (vectorial, no pierde nitidez) y adjuntarlo junto a este documento.

## Anexo B — Diagramas pendientes

| # | Diagrama | Estado | Ubicación |
|---|---|---|---|
| 1 | Clases del dominio | ✅ Terminado | Sección 8 de este documento |
| 2 | Secuencia — completar una lección | ✅ Terminado | [`sequence_complete_lesson.md`](sequence_complete_lesson.md) |
| 3 | Casos de uso | ✅ Terminado | [`use_cases.md`](use_cases.md) |
| 4 | Entidad-relación ampliado | ⬜ Opcional | — |
| 5 | Despliegue (Docker) | ⬜ Opcional | — |
