# Documento de diseño detallado — Conecta

| Campo | Valor |
|---|---|
| **Proyecto** | Conecta — plataforma web de cursos interactivos de comunicación inclusiva |
| **Materia** | Construcción de Software |
| **Equipo** | 8 integrantes |
| **Alcance de este documento** | Primer parcial (50% del proyecto) |
| **Autor / coordinación** | Richard Gabriel Ayala Navarrete — integrante 7 (documentación, diagramas y plan de pruebas) |
| **Versión** | 2.0 |
| **Fecha** | 2026-12-09 |
| **Estado** | Actualizado al estado real del repositorio |
| **Fuente de verdad** | [`docs/planning_plataforma_lenguaje_inclusivo.md`](../planning_plataforma_lenguaje_inclusivo.md) |

## Control de versiones

| Versión | Fecha | Autor | Cambio |
|---|---|---|---|
| 1.0 | 2026-12-01 | Richard Ayala | Versión inicial: arquitectura, modelo de datos y estado de implementación |
| 2.0 | 2026-12-09 | Richard Ayala | Actualización integral: Identity, catálogo y administración de contenido, roles y Policies, diagramas Archify, estrategia de pruebas y métricas reales |

---

## 1. Propósito del documento

Este documento describe **cómo está construido Conecta**: su arquitectura, sus módulos, su modelo de datos, los patrones de diseño aplicados, las decisiones de seguridad y accesibilidad, y el estado real de implementación al cierre del primer parcial.

No reemplaza al planning: lo **detalla**. Las diferencias entre lo planificado y lo implementado se indican en la sección 5 y en la sección 15.

## 2. Referencias

| Documento | Uso |
|---|---|
| [`docs/planning_plataforma_lenguaje_inclusivo.md`](../planning_plataforma_lenguaje_inclusivo.md) | Fuente de verdad funcional y técnica |
| [`AGENTS.md`](../../AGENTS.md) y [`AGENT_GUIDE.md`](../../AGENT_GUIDE.md) | Reglas de trabajo, stack y validación previa |
| [`INTEGRANTES_RESPONSABILIDADES.md`](../../INTEGRANTES_RESPONSABILIDADES.md) | Reparto de responsabilidades del primer parcial |
| [`docs/deliverable/Conecta_Documentacion_PrimerParcial.pdf`](../deliverable/Conecta_Documentacion_PrimerParcial.pdf) | Documento consolidado de entrega (también disponible en `.docx`) |
| `docker-compose.yml`, `docker/php/entrypoint.sh`, `docker/nginx/default.conf` | Entorno de ejecución real |
| `src/database/migrations/` | Esquema real de la base de datos |
| `src/tests/` | Suite automatizada de pruebas |

---

## 3. Visión general del sistema

### 3.1 Problema y propuesta de valor

Aprender Braille o lengua de señas requiere habitualmente cursos presenciales costosos o recursos dispersos sin seguimiento del progreso. Conecta ofrece **lecciones cortas, práctica inmediata y gamificación sana** (XP, niveles, rachas, ranking, insignias y mascota virtual), de forma gratuita o de muy bajo costo.

### 3.2 Actores

| Actor | Rol en el sistema | Permisos actuales |
|---|---|---|
| **Visitante** | Persona sin sesión iniciada | Ver portada y catálogo público de cursos |
| **Estudiante** | Usuario registrado (`learner`) | Iniciar sesión, verificar correo, editar perfil y preferencias, ver ranking, insignias y mascota |
| **Editor** | Miembro del equipo de contenido (`editor`) | Crear y editar cursos, lecciones y medios |
| **Administrador** | Responsable del sistema (`admin`) | Todo lo del editor + gestión de usuarios y roles |
| **Planificador / Queue** | Procesos automáticos | Cálculo del ranking semanal, listeners en cola, rachas |

Los roles `learner`, `editor` y `admin` están implementados en el módulo **Identity** (enumeración `Role`, columna `users.role`) y se autorizan con `UserPolicy` y el gate `manage-content`.

### 3.3 Alcance del primer parcial

Se entrega un **avance funcional** con tres frentes ya operativos:

1. **Identidad**: registro, inicio y cierre de sesión, verificación de correo, recuperación de contraseña y perfil con preferencias de accesibilidad.
2. **Contenido**: catálogo público de cursos, detalle con unidades y lecciones, panel de administración de cursos y lecciones, y subida de medios con texto alternativo.
3. **Gamificación**: XP, niveles, rachas, insignias, ranking semanal y mascota, alimentados por eventos.

El segundo parcial completa el recorrido de aprendizaje (inscripción, resolución de ejercicios, progreso e intentos), la práctica Braille interactiva y la administración de usuarios desde la interfaz.

---

## 4. Arquitectura

### 4.1 Estilo arquitectónico

**Monolito modular en capas**, una sola aplicación Laravel 13 con Blade (sin React ni Vue, sin microservicios). La lógica de negocio se aísla en **Actions/Services** dentro de cada módulo de dominio; los controladores solo orquestan y validan con Form Requests.

| Capa | Responsabilidad | Ubicación |
|---|---|---|
| Presentación | Rutas, controladores, Form Requests, vistas Blade | `src/routes/`, `src/app/Http/`, `src/app/Modules/*/Http/`, `src/resources/views/` |
| Dominio | Reglas de negocio en Actions/Services, eventos y listeners | `src/app/Modules/*/Actions/`, `Events/`, `Listeners/` |
| Persistencia | Modelos Eloquent y migraciones | `src/app/Modules/*/Models/`, `src/app/Models/`, `src/database/migrations/` |
| Autorización | Roles, Policies y gates | `src/app/Modules/Identity/`, `src/app/Policies/`, `AppServiceProvider` |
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
        PO[Policies y gates por rol]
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

La versión navegable de este diagrama está en [`diagrams/D1-components.html`](diagrams/D1-components.html).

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
│   ├── Http/
│   │   ├── Controllers/        CourseController, MediaAssetController
│   │   └── Requests/           StoreCourseRequest, UpdateCourseRequest
│   ├── Models/                 User, Course, Unit, Lesson, LessonContent,
│   │                           Exercise, MediaAsset
│   ├── Policies/               CoursePolicy
│   ├── Modules/
│   │   ├── Identity/           Actions, Enums, Http, Models, Policies
│   │   └── Gamification/       Actions, Console, Events, Http, Listeners, Models
│   └── Providers/AppServiceProvider.php   Policies, gates y listeners
├── database/
│   ├── migrations/             18 migraciones
│   ├── seeders/                DatabaseSeeder, BadgeSeeder, PetSpeciesSeeder, CourseSeeder
│   └── factories/              UserFactory, CourseFactory
├── resources/views/            20 vistas Blade (identidad, cursos, admin, medios, gamificación)
├── routes/web.php              32 rutas
└── routes/console.php          schedule del ranking semanal
```

> El contenido vive hoy en `app/Models` y `app/Http` porque es compartido por varios módulos. Si el equipo decide moverlo a `app/Modules/Content/`, las rutas y los namespaces de los modelos deben actualizarse en el mismo cambio.

---

## 5. Módulos y estado real de implementación

| Módulo | Responsable | Estado | Evidencia verificada |
|---|---|---|---|
| **Identity** | Maik Bermeo | ✅ Implementado | 5 Actions, 5 controladores, 5 Form Requests, `Role`, `Profile` y `UserPolicy`; rutas de sesión, registro, verificación y perfil |
| **Gamification** | Peter Pinela | ✅ Implementado | 6 Actions, 4 listeners, 3 controladores, 7 modelos, comando semanal y 4 archivos de prueba |
| **Contenido (catálogo y administración)** | Andrés Dueñas | ✅ Implementado | 6 modelos, `CourseController` con catálogo y panel, `MediaAssetController`, `CourseSeeder` con 3 cursos, 6 unidades y 9 lecciones |
| **Braille interactivo** | Benjamín Espinoza | ⬜ Planificado | Existen tipos de contenido y lecciones de Braille, pero no la celda interactiva ni el traductor |
| **Lengua de señas** | Gredy Pionce | 🟡 Parcial | Existen `media_assets`, contenido de video con texto alternativo y lecciones de señas; falta el reproductor accesible |
| **Roles y administración de usuarios** | Maik Bermeo | 🟡 Parcial | Rol, `UserPolicy` y gate `manage-content` existen; falta la pantalla de administración y aplicar la autorización por rol a las rutas |
| **Infraestructura / CI** | Antony Tandazo | ✅ Entorno operativo | 6 contenedores, PHP 8.5.13, MySQL 9.7.4, Laravel 13.40.0, CI en GitHub Actions |
| **Documentación** | Richard Ayala | ✅ Actualizada | Este documento, `use_cases.md`, `sequence_complete_lesson.md` y el set de diagramas |
| **Manuales / entrega** | Adrian Villalba | 🔄 En curso | Guía de entrega y documento consolidado |

**Consecuencia para el diseño:** el diagrama de clases de la sección 8 incluye las entidades **planificadas** del resto del recorrido de aprendizaje, marcadas `<<planned>>`, para que sirva de contrato entre integrantes. Las marcadas `<<implemented>>` existen hoy como migración y modelo Eloquent.

---

## 6. Patrones de diseño aplicados

| Patrón | Dónde se aplica | Evidencia en el código |
|---|---|---|
| **MVC** | Toda la aplicación | `routes/web.php` → controladores → vistas Blade |
| **Action / Service** | Reglas de negocio fuera de controladores | `RegisterUserAction`, `AuthenticateUserAction`, `AwardXpAction`, `CalculateWeeklyLeaderboardAction`, entre otras |
| **Form Request** | Validación y autorización de entrada | `RegisterRequest`, `LoginRequest`, `UpdateProfileRequest`, `StoreCourseRequest` |
| **Observer / Eventos** | Gamificación desacoplada del aprendizaje | `LessonCompleted` + 4 listeners registrados en `AppServiceProvider::boot()` |
| **Cola / asincronía** | Listeners que no bloquean la petición | Los 4 listeners implementan `ShouldQueue` |
| **State** | Etapas de la mascota | `EvolvePetAction` + `pet_species.stages` (JSON con `xp_required`) |
| **Command / Scheduler** | Ranking semanal | `gamification:generate-leaderboard` + `Schedule::command(...)->weekly()` |
| **Dependency Injection** | Acciones inyectadas en listeners y controladores | Constructores de listeners y Actions |
| **Policy / Gate** | Permisos por rol | `UserPolicy`, `CoursePolicy`, gate `manage-content` |
| **Strategy** | Evaluadores de ejercicios (uno por tipo) | ⬜ Planificado para el recorrido de aprendizaje |
| **Factory / Seeder** | Datos de prueba y demostración | `UserFactory`, `CourseFactory`, `DatabaseSeeder`, `CourseSeeder` |

### 6.1 Regla de idempotencia de seeders

El entrypoint del contenedor ejecuta `php artisan db:seed --force` en **cada arranque**, por lo que todos los seeders deben ser idempotentes:

- `BadgeSeeder`, `PetSpeciesSeeder` y `CourseSeeder` usan `updateOrCreate` ✅
- `DatabaseSeeder` usa `User::firstOrCreate` para el usuario de demostración ✅
- Un segundo `db:seed --force` consecutivo termina con exit 0 ✅

---

## 7. Modelo de datos

### 7.1 Convenciones

- Tablas y código en **inglés**; textos de interfaz en **español** mediante archivos de idioma.
- Claves primarias autoincrementales (`id`), claves foráneas con `constrained()` y borrado en cascada en datos dependientes del usuario.
- Fechas con `timestamps()`; estados con `string`, `enum` o `boolean` explícitos.
- Datos estructurados variables en columnas **JSON** (`criteria`, `stages`, `accessibility_preferences`, `payload`).
- Motor: MySQL 9.7.4, `utf8mb4` / `utf8mb4_0900_ai_ci`.

### 7.2 Tablas implementadas (23 en total: 17 de aplicación + 6 de framework)

**Identidad**

| Tabla | Columnas clave | Notas |
|---|---|---|
| `users` | `id`, `name`, `email` (unique), `email_verified_at`, `password`, `role`, `remember_token` | `role` es `learner` por defecto |
| `profiles` | `id`, `user_id` (unique), `display_name`, `accessibility_preferences` (JSON) | Una fila por usuario |
| `password_reset_tokens`, `sessions` | — | Gestión de sesión y recuperación |

**Contenido**

| Tabla | Columnas clave | Notas |
|---|---|---|
| `courses` | `id`, `slug` (unique), `title`, `description`, `language_type`, `variant`, `level`, `is_published` | `language_type`: braille, sign_language, inclusive_communication |
| `units` | `id`, `course_id` FK, `position`, `title` | Orden por `position` |
| `lessons` | `id`, `unit_id` FK, `position`, `title`, `summary` (nullable), `est_minutes`, `xp_reward` | `summary` se hizo nullable para lecciones creadas desde el panel |
| `lesson_contents` | `id`, `lesson_id` FK, `position`, `type`, `body`, `media_asset_id`, `alt_text`, `transcript` | `type`: text, video, image, braille_chart |
| `exercises` | `id`, `lesson_id` FK, `position`, `type`, `prompt`, `payload` (JSON), `xp_reward`, `hint` | Sin evaluador todavía |
| `media_assets` | `id`, `disk`, `path`, `mime`, `duration`, `alt_text`, `transcript`, `credit`, `license` | `alt_text` obligatorio en la subida |

**Gamificación**

| Tabla | Columnas clave | Notas |
|---|---|---|
| `user_stats` | `id`, `user_id` FK, `total_xp`, `level`, `current_streak`, `best_streak`, `last_activity_date`, `coins`, `display_name`, `show_in_ranking` | Resumen para consultas rápidas |
| `xp_events` | `id`, `user_id` FK, `source_type`, `source_id`, `amount`, `created_at` | **Libro de movimientos**: el ranking se calcula desde aquí |
| `badges` | `id`, `key` (unique), `name`, `description`, `icon`, `criteria` (JSON) | Catálogo de insignias |
| `user_badges` | `id`, `user_id` FK, `badge_id` FK, `awarded_at`, unique(`user_id`,`badge_id`) | Evita insignias duplicadas |
| `pet_species` | `id`, `name`, `stages` (JSON) | Etapas con `xp_required` |
| `user_pets` | `id`, `user_id` FK, `pet_species_id` FK, `name`, `stage`, `happiness`, `last_fed_at` | Mascota por usuario |
| `leaderboard_snapshots` | `id`, `week_start`, `user_id` FK, `xp`, `rank`, index(`week_start`,`rank`) | Foto semanal del ranking |

Tablas de framework: `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`.

### 7.3 Tablas planificadas (según el planning, sección 7.2)

| Tabla | Módulo | Campos clave |
|---|---|---|
| `enrollments` | Aprendizaje | `user_id`, `course_id`, `status`, `started_at`, `completed_at` |
| `lesson_progress` | Aprendizaje | `user_id`, `lesson_id`, `status`, `score`, `attempts`, `completed_at` |
| `exercise_attempts` | Aprendizaje | `user_id`, `exercise_id`, `is_correct`, `answer` (JSON), `time_ms` |
| `content_reports` | Contenido | `user_id`, `target_type`, `target_id`, `message`, `status` |
| `pet_items` | Gamificación | Accesorios desbloqueables con monedas |
| `audit_log` | Transversal | `user_id`, `action`, `entity`, `old_values`, `new_values` |

### 7.4 Reglas de integridad

1. Un usuario tiene **como máximo una** fila en `user_stats`, **una** en `profiles` y **una** en `user_pets` (relación 1:1 lógica, garantizada por el código con `firstOrCreate` y por el índice único).
2. `user_badges` es única por (`user_id`, `badge_id`).
3. `xp_events` es un libro **solo de inserción**: nunca se actualiza ni se borra un movimiento; el total se recalcula desde aquí.
4. Borrar un usuario elimina en cascada su perfil, estadísticas, eventos de XP, insignias, mascota y snapshots.
5. Borrar un curso elimina en cascada sus unidades, lecciones, contenidos y ejercicios.
6. `leaderboard_snapshots` se regenera por semana: antes de insertar se borran las filas de ese `week_start`.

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
        +string role
        +datetime created_at
        +datetime updated_at
    }

    class Profile {
        <<implemented>>
        +int id
        +int user_id
        +string display_name
        +array accessibility_preferences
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

    class Course {
        <<implemented>>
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
        <<implemented>>
        +int id
        +int course_id
        +int position
        +string title
    }

    class Lesson {
        <<implemented>>
        +int id
        +int unit_id
        +int position
        +string title
        +string summary
        +int est_minutes
        +int xp_reward
    }

    class LessonContent {
        <<implemented>>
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
        <<implemented>>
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
        <<implemented>>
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

    User "1" --> "0..1" Profile : tiene
    User "1" --> "0..1" UserStat : acumula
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

    note for User "El rol learner/editor/admin vive en Identity y UserPolicy controla el acceso"
    note for UserStat "Una fila por usuario. total_xp se recalcula desde xp_events"
    note for XpEvent "Libro de solo insercion: nunca se actualiza ni se borra"
    note for LeaderboardSnapshot "Se regenera por semana desde xp_events de quienes optaron por el ranking"
```

La versión navegable, con el mismo contenido y estado, está en [`diagrams/D1-class-domain.html`](diagrams/D1-class-domain.html).

### 8.1 Correspondencia con el código

| Clase | Modelo Eloquent | Migración |
|---|---|---|
| `User` | `src/app/Models/User.php` | `0001_01_01_000000_create_users_table.php` + `2026_12_04_000000_add_role_to_users_table.php` |
| `Profile` | `src/app/Modules/Identity/Models/Profile.php` | `2026_12_03_000000_create_profiles_table.php` |
| `UserStat` | `.../Gamification/Models/UserStat.php` | `2026_12_01_032146_create_user_stats_table.php` |
| `XpEvent` | `.../Gamification/Models/XpEvent.php` | `2026_12_01_032146_create_xp_events_table.php` |
| `Badge` | `.../Gamification/Models/Badge.php` | `2026_12_01_032147_create_badges_tables.php` |
| `UserBadge` | `.../Gamification/Models/UserBadge.php` | `2026_12_01_032147_create_badges_tables.php` |
| `PetSpecies` | `.../Gamification/Models/PetSpecies.php` | `2026_12_01_032150_create_pets_tables.php` |
| `UserPet` | `.../Gamification/Models/UserPet.php` | `2026_12_01_032150_create_pets_tables.php` |
| `LeaderboardSnapshot` | `.../Gamification/Models/LeaderboardSnapshot.php` | `2026_12_01_035808_create_leaderboard_snapshots_table.php` |
| `Course` | `src/app/Models/Course.php` | `2026_12_03_011557_create_courses_table.php` |
| `Unit` | `src/app/Models/Unit.php` | `2026_12_03_011610_create_units_table.php` |
| `Lesson` | `src/app/Models/Lesson.php` | `2026_12_03_011622_create_lessons_table.php` + `2026_12_07_000000_make_lesson_summary_nullable.php` |
| `LessonContent` | `src/app/Models/LessonContent.php` | `2026_12_03_011635_create_lesson_contents_table.php` |
| `Exercise` | `src/app/Models/Exercise.php` | `2026_12_03_011650_create_exercises_table.php` |
| `MediaAsset` | `src/app/Models/MediaAsset.php` | `2026_12_03_011600_create_media_assets_table.php` |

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

Los cuatro listeners implementan `ShouldQueue`: se ejecutan en el servicio `queue`, por lo que la respuesta al estudiante no espera a la gamificación. El diagrama navegable está en [`diagrams/D1-gamification-events.html`](diagrams/D1-gamification-events.html).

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
| **Programación** | Comando `gamification:generate-leaderboard` registrado y programado semanalmente | `routes/console.php` |

### 9.2 Observaciones para el segundo parcial

1. `EvaluateAndAwardBadgesAction` otorga `first_lesson` de forma incondicional; la consulta de duplicados impide repetirla, pero convendría evaluarla contra `lesson_progress` cuando exista.
2. `UserStat.display_name` duplica el propósito de `Profile.display_name`. Al completar el recorrido de aprendizaje conviene unificar la fuente del apodo del ranking.
3. La fórmula de nivel es lineal (100 XP por nivel); el planning propone una **curva creciente**. Decisión pendiente para el segundo parcial.

---

## 10. Diseño de seguridad

| Riesgo (OWASP) | Medida en Conecta | Estado |
|---|---|---|
| Inyección SQL | Eloquent y consultas parametrizadas; sin SQL concatenado | ✅ |
| XSS | Escape automático de Blade (`{{ }}`); CSP pendiente | 🟡 Parcial |
| CSRF | Token en todos los formularios POST (`@csrf`) | ✅ |
| Autenticación | Hash `bcrypt`/`argon2id` vía cast `hashed`; sesión, verificación de correo y recuperación de contraseña | ✅ |
| Fuerza bruta | `throttle:6,1` en recuperación de contraseña y reenvío de verificación | ✅ |
| Control de acceso | `auth` y `verified` en perfil, mascota y preferencias de ranking; `UserPolicy` y gate `manage-content` definidos | 🟡 Parcial: las rutas `/admin` y `/media` solo exigen `auth`; falta aplicar el rol |
| Subida de archivos | Lista blanca de extensiones, tamaño máximo 20 MB, nombre UUID y disco privado; `alt_text` obligatorio | 🟡 Parcial: falta validar contenido real y limpiar EXIF |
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
| Errores de formulario | Resumen de errores en texto (`identity/partials/error-summary`) además del mensaje por campo |
| Contraste | Mínimo 4.5:1 en texto; modo de alto contraste activable desde preferencias |
| Texto | Tamaño ajustable; nunca texto dentro de imágenes |
| Video de señas | Sin audio obligatorio, con descripción textual y transcripción |
| Movimiento | Respetar `prefers-reduced-motion`; animaciones de la mascota desactivables |
| Objetivos táctiles | Mínimo 44 × 44 px |
| Formularios | Etiqueta asociada a cada campo; errores explicados en texto, no solo con color |
| Braille | La celda debe resolverse con teclado (F D S J K L) y anuncios de texto, no solo con clic |

La suite `IdentityAccessibilityTest` verifica etiquetas, resumen de errores y estructura de las pantallas de identidad. **Pendiente:** auditoría con axe/Lighthouse en CI y prueba manual con NVDA.

---

## 12. Estrategia de pruebas y verificación del entorno

### 12.1 Organización de la suite

| Archivo | Qué cubre |
|---|---|
| `AuthenticationTest` | Login, logout, credenciales inválidas y sesión |
| `RegistrationTest` | Registro, validación y creación de perfil |
| `EmailVerificationTest` | Aviso, verificación y reenvío |
| `PasswordResetTest` | Solicitud y restablecimiento de contraseña |
| `ProfileTest`, `ProfileSettingsTest` | Perfil y preferencias de accesibilidad |
| `RoleAuthorizationTest` | Rol, `UserPolicy` y permisos |
| `IdentityAccessibilityTest` | Etiquetas, resumen de errores y estructura |
| `CourseCatalogTest` | Catálogo, detalle, medios y administración de cursos y lecciones |
| `GamificationTest` | XP, racha y encolado de listeners |
| `AchievementTest`, `LeaderboardTest`, `PetTest` | Insignias, ranking y mascota |

Las pruebas usan **SQLite en memoria** (`phpunit.xml`), por lo que no dependen de la base de datos de desarrollo.

### 12.2 Comandos

```bash
docker compose exec -T app php artisan test
docker compose exec -T app ./vendor/bin/pint --test
docker compose exec -T app php artisan route:list --except-vendor
docker compose exec -T app php artisan migrate:status
```

### 12.3 Última verificación registrada

Corrida del **2026-12-09** en el entorno Docker del repositorio:

| Verificación | Resultado |
|---|---|
| Pruebas automatizadas | **85 pruebas, 291 aserciones**, todas en verde |
| Estilo | Pint **PASS**, 113 archivos |
| Rutas | **32** rutas de aplicación |
| Esquema | **23** tablas, **18** migraciones |
| Seeders | Idempotentes: dos ejecuciones consecutivas con exit 0 |
| Datos de demostración | 3 cursos, 6 unidades, 9 lecciones, 3 medios, insignias y especies de mascota |
| Portada y catálogo | `GET /` y `GET /courses` responden HTTP 200 |

> Estas cifras corresponden a la última corrida completa del equipo en el entorno Docker. Antes de cerrar una tarea se vuelven a ejecutar `php artisan test` y Pint, según las reglas del repositorio.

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

## 14. Incidencias resueltas y observaciones abiertas

### 14.1 Incidencias resueltas

| ID | Incidencia | Acción |
|---|---|---|
| **I-01** | `DatabaseSeeder` no era idempotente y el segundo arranque fallaba con `Duplicate entry 'test@example.com'` | Reemplazado por `User::firstOrCreate`; verificado con dos `db:seed` consecutivos |
| **I-02** | Faltaba `.env.example` en la raíz y `.gitignore` lo excluía | Plantilla creada y regla eliminada |
| **I-03** | `.gitignore` excluía `docs/`, por lo que la documentación no se versionaba | Regla eliminada |
| **I-04** | Las pruebas escribían en la base de datos real | Aisladas a SQLite en memoria con overrides en `phpunit.xml` |
| **I-05** | La validación de medios no exigía texto alternativo | `alt_text` pasó a `required` |
| **I-06** | El comando del ranking semanal no estaba registrado | Registrado en `routes/console.php` |
| **I-07** | `lessons.summary` era obligatorio y rompía el alta de lecciones sin resumen | Migración `make_lesson_summary_nullable` |
| **I-08** | Los Form Requests de cursos estaban vacíos (`authorize()` falso, sin reglas) y el formulario no enviaba `slug`; crear o editar un curso devolvía 403 | Reglas completas, `slug` generado y único, `is_published` normalizado; dos pruebas nuevas en `CourseCatalogTest` |

### 14.2 Observaciones abiertas (no bloqueantes para la entrega)

| ID | Observación | Responsable sugerido |
|---|---|---|
| **O-01** | `src/config/app.php` fija `'timezone' => 'UTC'` y no lee `APP_TIMEZONE` del `.env` | Antony Tandazo |
| **O-02** | No existe `src/public/vendor/` con Bootstrap 5.3.8; las vistas usan CDN | Gredy Pionce |
| **O-03** | La portada sigue siendo la vista de bienvenida de Laravel | Gredy Pionce |
| **O-04** | El healthcheck de `app` comprueba `/tmp/ready` antes de que PHP-FPM escuche; tras `up -d` puede haber unos segundos de 502 | Antony Tandazo |
| **O-05** | Las rutas `/admin` y `/media` solo exigen `auth`; falta aplicar `can:manage-content` o la Policy correspondiente | Maik Bermeo |
| **O-06** | `CoursePolicy` es un esqueleto que devuelve `false` en todos los métodos y no se usa todavía | Andrés Dueñas |
| **O-07** | Los medios se guardan en disco privado pero no existe una ruta que los sirva; el reproductor accesible queda para el segundo parcial | Gredy Pionce |

---

## 15. Trazabilidad con el planning

| Tarea del planning | Descripción | Estado |
|---|---|---|
| T-00 | Estructura del repositorio y Docker Compose | ✅ |
| T-01 | Laravel 13 en `src/`, idioma `es`, migraciones | ✅ |
| T-02 | Verificación de versiones (PHP ≥ 8.5.12, MySQL ≥ 9.7.4) | ✅ |
| T-03 | CI en GitHub Actions | ✅ |
| T-04 | README con arranque en 3 pasos | ✅ |
| T-05 | Layout base accesible con Bootstrap 5.3.8 | 🟡 Parcial (falta `public/vendor/`) |
| T-10 | Registro, login, verificación de correo | ✅ |
| T-11 | Roles y Policies | 🟡 Roles y `UserPolicy` listos; falta aplicar la autorización y la pantalla de administración |
| T-12 | Perfil y preferencias de accesibilidad | ✅ |
| T-20 | Migraciones y modelos de cursos y lecciones | ✅ |
| T-21 | Catálogo público de cursos | ✅ |
| T-22 | Panel de administración | ✅ Cursos y lecciones, con alta y edición verificadas |
| T-23 | Subida segura de medios | ✅ |
| T-24 | Seeder idempotente con curso de ejemplo | ✅ |
| T-30 | Motor de evaluación con Strategy | ⬜ |
| T-31 | Pantalla de lección con retroalimentación | ⬜ |
| T-32 | Progreso e intentos | ⬜ |
| T-33 | Celda Braille y traductor | ⬜ |
| T-40 | Evento `LessonCompleted` y listeners | 🟡 Evento y listeners listos; falta el productor en la pantalla de lección |
| T-41 | `xp_events` + `user_stats`, niveles y rachas | ✅ |
| T-42 | Ranking semanal con scheduler | ✅ |
| T-43 | Insignias y pantalla de logros | ✅ |
| T-44 | Mascota: especies, etapas, evolución | ✅ |
| T-50 | Perfil público | ⬜ |
| T-51 | Reporte de errores de contenido | ⬜ |
| T-52 | Auditoría de accesibilidad | 🟡 Pruebas automatizadas de identidad; falta axe/NVDA |
| T-53 | Revisión de seguridad OWASP | 🟡 Ver sección 10 |
| T-54 | Datos de demostración | ✅ |

---

## Anexo A — Diagramas del proyecto

Los diagramas se generan con **Archify** y se versionan en tres formatos dentro de [`docs/design/diagrams/`](diagrams/):

| Diagrama | Archivo navegable | Vectorial | Fuente |
|---|---|---|---|
| Clases del dominio | `D1-class-domain.html` | `D1-class-domain.svg` | `D1-class-domain.json` |
| Componentes | `D1-components.html` | `D1-components.svg` | `D1-components.json` |
| Eventos de gamificación | `D1-gamification-events.html` | `D1-gamification-events.svg` | `D1-gamification-events.json` |
| Secuencia — cargar y evaluar | `D2a-sequence-load-and-evaluate.html` | `.svg` | `.json` |
| Secuencia — completar y encolar | `D2b-sequence-complete-and-enqueue.html` | `.svg` | `.json` |
| Secuencia — jobs de gamificación | `D2c-sequence-gamification-jobs.html` | `.svg` | `.json` |
| Casos de uso | `D3-use-cases.html` | `D3-use-cases.svg` | `D3-use-cases.json` |
| Detalle UC-09 | `D3-use-case-uc09.html` | `D3-use-case-uc09.svg` | `D3-use-case-uc09.json` |

Cada HTML incluye tema claro/oscuro, leyenda interactiva y exportación. Los SVG en tema claro son los que se insertan en el documento de entrega.

## Anexo B — Diagramas pendientes

| # | Diagrama | Estado |
|---|---|---|
| 1 | Entidad-relación ampliado | ⬜ Opcional |
| 2 | Despliegue (Docker) | ⬜ Opcional |
| 3 | Estados de la mascota | ⬜ Opcional |
