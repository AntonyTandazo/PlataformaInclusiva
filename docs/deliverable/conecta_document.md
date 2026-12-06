# Conecta - Documentación del primer parcial

| Campo | Valor |
|---|---|
| **Proyecto** | Conecta — plataforma de cursos de comunicación inclusiva |
| **Documento** | Documento consolidado del primer parcial (borrador) |
| **Autor** | Richard Gabriel Ayala Navarrete — integrante 7 |
| **Versión** | 1.0 |
| **Fecha** | 2026-12-02 |
| **Estado** | Plantilla propia, para completar manualmente |

> **Punto de partida.** El docente no entrega plantilla: la estructura y el formato los definimos nosotros. Esta guía fija ese formato, ordena el documento consolidado por importancia y marca, sección por sección, qué ya existe en el repositorio y qué hay que escribir.

## 1. Portada y control de versiones

| Campo | Valor |
|---|---|
| **Institución** | [POR COMPLETAR] |
| **Asignatura** | Construcción de Software |
| **Docente** | [POR COMPLETAR] |
| **Periodo** | [POR COMPLETAR] |
| **Proyecto** | Conecta — plataforma de cursos de comunicación inclusiva |
| **Entrega** | Primer parcial |
| **Integrantes** | [POR COMPLETAR — los 8 nombres] |
| **Versión** | 1.0 |
| **Fecha** | [POR COMPLETAR] |

### Control de versiones

| Versión | Fecha | Autor | Cambio |
|---|---|---|---|
| 1.0 | 2026-12-02 | Richard Gabriel Ayala Navarrete | Texto base de las secciones 2 y 3 |

### Indice

1. [Portada y control de versiones](#1-portada-y-control-de-versiones)
2. [Resumen, problema y alcance](#2-resumen-problema-y-alcance)
3. [Requisitos funcionales y no funcionales](#3-requisitos-funcionales-y-no-funcionales)
4. Arquitectura y decisiones técnicas
5. Modelo de datos
6. Seguridad
7. Accesibilidad WCAG 2.2 AA
8. Pruebas
9. Conclusiones y experiencias aprendidas
10. Anexos

## 2. Resumen, problema y alcance

### 2.1 Resumen

Conecta es una plataforma web académica para aprender comunicación inclusiva —Braille, lengua de señas y pautas de comunicación accesible— construida con Laravel 13 sobre Docker.

El primer parcial entrega el módulo de gamificación: experiencia (XP), niveles, rachas, insignias, ranking semanal y mascota virtual. La gamificación no está dentro del controlador de la lección: se dispara con un evento de dominio, `LessonCompleted`, y cuatro listeners en cola actualizan cada sistema por separado. Esa decisión es el aporte técnico central de esta entrega.

El resto de la plataforma —cursos, lecciones, evaluación de ejercicios, traductor Braille e identidad— está diseñado, modelado y trazado hasta el nivel de caso de uso y de tabla, pero todavía no tiene código.

### 2.2 Problema

Aprender Braille o lengua de señas exige práctica constante y retroalimentación inmediata, y las plataformas de cursos habituales tratan la accesibilidad como una capa final: texto alternativo añadido al final, formularios que solo funcionan con ratón y contenido que un lector de pantalla no puede recorrer.

El proyecto parte de tres restricciones reales:

1. **Las personas usuarias tienen discapacidad visual o auditiva.** La accesibilidad no es una mejora: es el requisito principal.
2. **El presupuesto es cero.** No hay servicios gestionados, ni CDN de pago, ni infraestructura en la nube.
3. **El equipo son ocho estudiantes en dieciséis semanas.** El alcance debe caber en el tiempo y en la capacidad real del grupo.

De ahí salen las tres decisiones que atraviesan todo el diseño: un monolito modular en lugar de microservicios, MySQL para todo —datos, sesiones, caché y colas— en lugar de añadir Redis, y WCAG 2.2 AA desde el diseño en lugar de como auditoría final.

### 2.3 Usuarios

| Actor | Descripción | Estado del rol |
|---|---|---|
| **Visitante** | Persona sin sesión iniciada | — |
| **Estudiante** (`learner`) | Persona registrada que cursa lecciones | Rol no implementado (Identity pendiente) |
| **Editor** (`editor`) | Crea y edita contenido y medios | Rol no implementado |
| **Administrador** (`admin`) | Gestiona usuarios, roles y reportes | Rol no implementado |
| **Scheduler** | Proceso automático semanal | ✅ Implementado (servicio `scheduler`) |

### 2.4 Alcance del primer parcial

| Estado | Qué incluye |
|---|---|
| **Entregado y verificable** | Gamificación completa: XP y niveles, rachas, insignias, mascota y ranking semanal. Cuatro casos de uso implementados de veintitrés |
| **Implementado, bloqueado** | Configurar la participación en el ranking y cuidar la mascota: la ruta existe, pero el middleware `auth` falla porque no hay ruta `login` (defecto F-01) |
| **Diseñado, sin código** | Cursos, lecciones, evaluación de ejercicios, traductor Braille, identidad y roles, administración de contenido y moderación |
| **Fuera del proyecto** | Aplicación móvil nativa, videollamadas, notificaciones push y recomendaciones con inteligencia artificial |

### 2.5 Métricas del avance

| Indicador | Valor | Cómo se verifica |
|---|---|---|
| Casos de uso identificados | 23 | [`use_cases.md`](../design/use_cases.md) §5 |
| Casos de uso implementados | 4 (UC-12, UC-13, UC-15, UC-23) | Rutas y pruebas |
| Casos de uso bloqueados | 2 (UC-14, UC-16) | F-01 |
| Casos de uso planificados | 17 | `use_cases.md` |
| Tablas de base de datos | 16 | `php artisan db:show --counts` |
| Migraciones | 9 | `php artisan migrate:status` |
| Actions de dominio | 6 | `src/app/Modules/Gamification/Actions` |
| Listeners en cola | 4 | `src/app/Modules/Gamification/Listeners` |
| Rutas HTTP | 6 | `src/routes/web.php` |
| Pruebas automatizadas | 12 (22 aserciones) | `php artisan test` |
| Casos de prueba definidos | 44 ejecutables y 5 bloqueados | [`test_plan.md`](../quality/test_plan.md) |

> Las cifras corresponden a la verificación del 2026-12-02 y deben actualizarse en cada entrega. No son estimaciones.

### 2.6 Cómo leer este documento

Las secciones 3 a 8 describen el sistema; la 9 recoge lo aprendido; los anexos contienen los diagramas y el script de base de datos.

## 3. Requisitos funcionales y no funcionales

### 3.1 Requisitos funcionales

Los veintitrés requisitos funcionales corresponden uno a uno con los casos de uso. Los identificadores se mantienen estables para que la trazabilidad no se rompa al avanzar el proyecto.

| ID | Requisito | Módulo | UC | Prioridad | Estado |
|---|---|---|---|---|---|
| RF-01 | El visitante puede registrarse con correo y contraseña | Identity | UC-01 | Alta | Planificado |
| RF-02 | El usuario puede iniciar y cerrar sesión | Identity | UC-02, UC-04 | Alta | Planificado |
| RF-03 | El sistema verifica el correo antes de habilitar la cuenta | Identity | UC-03 | Media | Planificado |
| RF-04 | El usuario edita su perfil y sus preferencias de accesibilidad | Identity | UC-05 | Alta | Planificado |
| RF-05 | El administrador gestiona usuarios y asigna roles | Identity | UC-22 | Media | Planificado |
| RF-06 | Cualquier persona consulta el catálogo de cursos | Contenido | UC-06 | Alta | Planificado |
| RF-07 | El estudiante consulta un curso, sus unidades y lecciones | Contenido | UC-07 | Alta | Planificado |
| RF-08 | El editor administra cursos, unidades y lecciones | Contenido | UC-18 | Media | Planificado |
| RF-09 | El editor sube imágenes y videos con validación de tipo y tamaño | Contenido | UC-19 | Media | Planificado |
| RF-10 | El estudiante reporta un error en un contenido | Moderación | UC-20 | Baja | Planificado |
| RF-11 | El administrador revisa y resuelve los reportes | Moderación | UC-21 | Baja | Planificado |
| RF-12 | El estudiante se inscribe en un curso | Aprendizaje | UC-08 | Alta | Planificado |
| RF-13 | El estudiante cursa una lección con contenido accesible | Aprendizaje | UC-09 | Alta | Planificado |
| RF-14 | El sistema evalúa un ejercicio y devuelve retroalimentación en texto | Aprendizaje | UC-10 | Alta | Planificado |
| RF-15 | El sistema registra el intento con acierto, respuesta y tiempo | Aprendizaje | UC-11 | Alta | Planificado |
| RF-16 | Al completar una lección se otorgan XP, racha, insignias y mascota | Gamificación | UC-12 | Alta | ✅ Implementado |
| RF-17 | El estudiante consulta el ranking semanal | Gamificación | UC-13 | Alta | ✅ Implementado |
| RF-18 | El estudiante decide si aparece en el ranking y con qué apodo | Gamificación | UC-14 | Media | ⛔ Bloqueado (F-01) |
| RF-19 | El estudiante consulta sus insignias obtenidas y pendientes | Gamificación | UC-15 | Alta | ✅ Implementado |
| RF-20 | El estudiante cuida y hace evolucionar a su mascota | Gamificación | UC-16 | Alta | ⛔ Bloqueado (F-01) |
| RF-21 | El sistema calcula y publica el ranking cada semana | Gamificación | UC-23 | Alta | ✅ Implementado |
| RF-22 | El estudiante practica Braille con teclado y lector de pantalla | Braille | UC-17 | Alta | Planificado |
| RF-23 | Toda pantalla es operable con teclado y comprensible con lector de pantalla | Transversal | — | Alta | Parcial |

### 3.2 Requisitos no funcionales

| ID | Requisito | Criterio medible | Estado |
|---|---|---|---|
| RNF-01 | Accesibilidad WCAG 2.2 AA | Cumplir los criterios de nivel AA aplicables a las pantallas entregadas | Sin verificar (falta revisión con lector de pantalla) |
| RNF-02 | Operación completa con teclado | Ningún recorrido exige ratón; el foco es visible y no queda atrapado | Sin verificar |
| RNF-03 | Compatibilidad con lector de pantalla | Encabezados, tablas, formularios y avisos se anuncian con su rol | Sin verificar |
| RNF-04 | Contraste suficiente | 4,5:1 en texto normal y 3:1 en texto grande | Sin verificar |
| RNF-05 | Idioma y etiquetado | `lang="es"` y título propio en cada vista; etiquetas en español | ✅ Cumple |
| RNF-06 | Rendimiento | Menos de 1 segundo por pantalla en el entorno de desarrollo | ❌ No cumple (`/logros`: 6,58 s) |
| RNF-07 | Autenticación y autorización | Las rutas privadas redirigen a `login`; los roles limitan las acciones | ❌ No cumple (F-01) |
| RNF-08 | Protección de formularios y salida | Todo `POST` con CSRF; la salida de usuario se escapa | ✅ Cumple |
| RNF-09 | Sin credenciales en el repositorio | Ningún `.env`, clave ni contraseña versionada | ❌ No cumple (contraseña en el README) |
| RNF-10 | Despliegue reproducible | `docker compose up -d` deja el sistema operativo | ✅ Cumple |
| RNF-11 | Compatibilidad con navegadores actuales | Las hojas de estilo se cargan y aplican | ❌ No cumple (F-06) |
| RNF-12 | Mantenibilidad | Pint sin cambios y pruebas en verde antes de cada entrega | ✅ Cumple |
| RNF-13 | Base de datos | MySQL 9.7 con migraciones versionadas e idempotentes | ✅ Cumple |
| RNF-14 | Operación asíncrona confiable | El worker procesa y sobrevive a reinicios del esquema | ❌ No cumple (F-05) |

### 3.3 Prioridad

| Nivel | Significado |
|---|---|
| **Alta** | Sin esto no hay demostración posible en el parcial |
| **Media** | Necesario para el proyecto completo, no para esta entrega |
| **Baja** | Mejora deseable; se puede postergar sin afectar la evaluación |

### 3.4 Requisitos descartados para el primer parcial

| Requisito | Motivo |
|---|---|
| Notificaciones push | No aporta a la demostración y añade infraestructura |
| Aplicación móvil nativa | La web responsive cubre el caso de uso |
| Videollamadas para lengua de señas | Fuera del alcance de dieciséis semanas |
| Recomendaciones con inteligencia artificial | No hay datos suficientes ni tiempo para evaluarlas |

### 3.5 Trazabilidad

La matriz completa requisito → caso de uso → caso de prueba está en [`test_plan.md`](../quality/test_plan.md) §12. Se actualiza en cada entrega; ningún requisito debe quedar sin al menos un caso de prueba asociado.

---

> **Siguiente paso:** las secciones 4 y 5 se añaden ahora; las secciones 6 a 10 se añaden en cuanto el usuario lo autorice.

## 4. Arquitectura y decisiones técnicas

### 4.1 Arquitectura actual del entregable

| Elemento | Valor |
|---|---|
| Patrón | Monolito modular (`src/app/Modules/<modulo>`) |
| Framework | Laravel 13.40.0 |
| Lenguaje | PHP 8.5.13 (NTS) |
| Base de datos | MySQL 9.7.4 |
| Despliegue | Docker Compose: `app`, `db`, `nginx`, `mailpit`, `queue`, `scheduler` |
| Persistencia de sesiones, caché y colas | `database` (misma base que el dominio) |
| Frontend | Blade con Bootstrap 5.3.8 desde CDN |
| Acceso a datos | Eloquent (`Models` y `Modules/<m>/Models`) |

### 4.2 Decisiones adoptadas

| ID | Decisión | Contexto | Opción elegida | Alternativa descartada | Consecuencia |
|---|---|---|---|---|---|
| D-01 | El feedback por lección se dispara con un evento | El módulo de gamificación tiene cuatro sistemas independientes (XP, racha, insignias, mascota) que no comparten código | `LessonCompleted` + 4 listeners con cola | Invocar directamente las Actions desde el controller | Desacoplamiento correcto; deja abierto el riesgo R-02 y el orden R-03 |
| D-02 | Las colas viven en MySQL | Presupuesto, sin infraestructura gestionada | `QUEUE_CONNECTION=database`, tablas `jobs` / `job_batches` / `failed_jobs` | Redis | Evita un segundo servicio; introduce dependencia fuerte de disponibilidad (F-05) |
| D-03 | El monolito es modular | Equipo de ocho en dieciséis semanas | Directorio por módulo (`Modules/Gamification`) | Microservicios | Coste de operación que el equipo no puede absorber |
| D-04 | La accesibilidad se resuelve con atributos semánticos en el Blade | Sin build de frontend (no hay Node) | Atributos nativos: `lang`, `h1–h3`, `aria-*`, `role`, foco | Componente UI reutilizable sin build | Menos capa de abstracción; cumple WCAG con menos código |
| D-05 | Los seeders y migraciones son idempotentes | El entrypoint corre `db:seed --force` en cada arranque | `firstOrCreate`, migraciones versionadas | Ejecutar scripts a mano | Reproducibilidad del entorno |

### 4.3 Estado y limitaciones

- El healthcheck de la aplicación y el arranque rápido de PHP-FPM se analizaron en el F-02.
- La arquitectura no incluye autenticación real porque la ruta `login` no existe; la decisión sigue documentada como F-01 en lugar de asumir una autenticación que no está.

## 5. Modelo de datos

### 5.1 Tablas del sistema

| Tabla | Tipo | Descripción |
|---|---|---|
| `users` | Dominio | Personas con cuenta (auth, roles pendientes) |
| `password_reset_tokens` | Infraestructura | Recuperación de contraseña |
| `sessions` | Infraestructura | Sesiones por usuario |
| `cache` / `cache_locks` | Infraestructura | Caché de aplicaciones y bloqueados |
| `jobs` / `job_batches` / `failed_jobs` | Infraestructura | Cola de trabajo asíncrona |
| `user_stats` | Dominio | Estadísticas por usuario: XP, niveles, racha, monedas, preferencias de ranking |
| `xp_events` | Dominio | Libro de eventos de XP (append-only) |
| `badges` / `user_badges` | Dominio | Catálogo de insignias y habilitación por usuario |
| `pet_species` / `user_pets` | Dominio | Especies y mascota por usuario |
| `leaderboard_snapshots` | Dominio | Puestos por semana |

### 5.2 Diccionario del núcleo

| Tabla | Campo | Tipo | Nulo | Descripción |
|---|---|---|---|---|
| `users` | `id` | bigint (PK) | No | Identificador |
| `users` | `name` | string | No | Nombre visible |
| `users` | `email` | string (único) | No | Correo de acceso |
| `users` | `password` | string | No | Hash (con hash/bcrypt) |
| `users` | `rememberToken` / `created_at`, `updated_at` | — | — | Gestión de sesión / timestamps |
| `user_stats` | `user_id` | bigint (FK) | No | Propietario; la estadística es de un solo usuario |
| `user_stats` | `total_xp` | int | No | Suma acumulada desde `xp_events` |
| `user_stats` | `level` | int | No | `floor(total_xp / 100) + 1` |
| `user_stats` | `current_streak` / `best_streak` | int | No | Racha diaria |
| `user_stats` | `last_activity_date` | date | Sí | Último día de actividad |
| `user_stats` | `coins` | int | No | Monedas (1 por cada 5 XP) |
| `user_stats` | `display_name` / `show_in_ranking` | string / bool | Sí | Preferencias del ranking (migración 2026_12_01_035809) |
| `xp_events` | `user_id` | bigint (FK) | No | Propietario |
| `xp_events` | `source_type` / `source_id` | string / bigint | No | Fuente: lección (`lesson`) y su identificador |
| `xp_events` | `amount` | int | No | XP otorgada |
| `badges` | `key`, `name`, `description`, `icon`, `criteria` (JSON) | — | — | Catálogo; `criteria` define el umbral |
| `user_badges` | `user_id`, `badge_id`, `awarded_at` | — | — | Habilitación; único `(user_id, badge_id)` |
| `pet_species` | `name`, `stages` (JSON) | — | — | Especies y secuencias de etapas (por ejemplo 1 → 2 → 3) |
| `user_pets` | `user_id`, `pet_species_id`, `name`, `stage`, `happiness`, `last_fed_at` | — | — | Mascota del usuario |
| `leaderboard_snapshots` | `week_start`, `user_id`, `xp`, `rank` | — | — | Puesto por semana; índice `(week_start, rank)` |

### 5.3 Semántica del dominio

- **Libro de eventos:** `xp_events` es append-only; el total se deriva (`user_stats.total_xp`). No se actualiza ni se borra.
- **Desnormalización:** `user_stats.total_xp` y `level` se materializan para consulta rápida del ranking.
- **Idempotencia:** `user_badges` tiene clave única por `(user_id, badge_id)`; no se reparte el award.
- **Semanas:** el ranking se agrupa por `week_start` (lunes) y se regenera completo en cada disparo.

### 5.4 Decisiones de datos

| ID | Decisión | Motivo | Consecuencia |
|---|---|---|---|
| D-06 | `xp_events` como fuente de verdad | No se pierde historial al recalcular | El usuario puede tener `user_stats` y eventos |
| D-07 | `user_stats` denormalizada | Consultas de ranking rápidas | Se debe recalcular en el job, no en el lector |
| D-08 | `leaderboard_snapshots` semanales con `week_start` | Repetibility | Se reemplazan, no se añaden |

---

## 6. Seguridad

### 6.1 Alcance real del entregable

El primer parcial no contiene autenticación funcional completa: la ruta `login` no existe, por lo que las rutas protegidas con middleware de autenticación no pueden completar su flujo y lanzan la excepción documentada como defecto F-01. Esta sección describe el estado real del control, no el que el diseño proyectaba.

### 6.2 Controles presentes en el código

| Control | Implementación | Evidencia |
|---|---|---|
| Contraseñas | Hash en `users.password` | Migration `0001_01_01_000000_create_users_table` |
| CSRF | `@csrf` en cada `POST` protegido | `leaderboard.blade.php`, `pet.blade.php` |
| Validación | Validación en controladores (por ejemplo preferencias de ranking) | `LeaderboardController::updatePreferences` |
| Escape de salida | Escape por defecto de Blade | Vistas Blade |
| Gestión de secretos | `.env` fuera de Git; `.env.example` versionado | `.gitignore`, raíz y `src/.env.example` |

### 6.3 Controles pendientes

| Control | Requerimiento | Defecto asociado |
|---|---|---|
| Registro, login, logout y verificación de correo | RF-01…RF-05 | F-01, F-04 |
| Políticas por rol (`learner`, `editor`, `admin`) | RF-05, RF-22 | T-11 |
| Bloqueo por intentos y rate limiting | Seguridad | No abordado en el parcial |

### 6.4 Estado registrado

| Requisito | Estado | Evidencia |
|---|---|---|
| RNF-07 | No cumple | F-01 y F-04 |
| RNF-08 | Cumple | CSRF + escape |
| RNF-09 | No cumple | Contraseña en el README |

### 6.5 Criterio de esta sección

- No afirmar una autenticación que no existe; registrar el defecto en lugar de inventar el control.

---

## 7. Accesibilidad WCAG 2.2 AA

### 7.1 Alcance y criterios

La accesibilidad es un requisito transversal del primer parcial y se apoya en `detailed_design.md` §11.

| Criterio | Alcance en el entregable |
|---|---|
| `lang="es"` y títulos únicos | Cumplido en las vistas existentes |
| Jerarquía de encabezados | h1 único, sin saltos |
| Texto alternativo y roles | Aplicar a contenido dinámico |
| Teclado y foco | Navegación completa sin ratón |
| Contraste | 4,5:1 para texto normal |
| `aria-live` | Avisos de gamificación (XP, insignias, mascota) |

### 7.2 Estado registrado

| Requisito | Estado | Evidencia |
|---|---|---|
| RNF-01 | Sin verificar | Falta revisión con lector de pantalla |
| RNF-02 | Sin verificar | Falta revisión con lector de pantalla |
| RNF-03 | Sin verificar | Falta revisión con lector de pantalla |
| RNF-04 | Sin verificar | Falta revisión con lector de pantalla |

### 7.3 Criterio de esta sección

- No declarar cumplimiento sin verificación; registrar la revisión pendiente con lector de pantalla.

---

> **Siguiente paso:** la sección 8 (pruebas), la 9 (conclusiones) y la 10 (anexos); el usuario decide qué secciones seguir. No se añaden más commits hasta que se autorice.

---

## 8. Pruebas

### 8.1 Objetivo

Definir **qué se prueba, cómo se prueba y con qué criterio se acepta** el primer parcial del proyecto Conecta, de modo que cualquier integrante pueda ejecutar la misma batería y obtener el mismo veredicto.

### 8.2 Alcance

El plan cubre el único módulo con código funcional hoy (**Gamification**) y deja marcados los casos que dependen de módulos todavía planificados (Learning, Braille, Identity).

### 8.3 Resultado de la última ejecución

| Verificación | Comando | Resultado real |
|---|---|---|
| Pruebas automatizadas | `docker compose exec -T app php artisan test` | `Tests: 12 passed (22 assertions)` en 103,81 s |
| Estilo | `docker compose exec -T app ./vendor/bin/pint --test` | `PASS 60 files` |
| Esquema | `docker compose exec -T app php artisan db:show --counts` | 16 tablas; 9 migraciones aplicadas |
| Seeders | `docker compose exec -T app php artisan db:seed --force` | Idempotente, exit 0 |

### 8.4 Casos y estados

Los 12 tests existentes cubren U-01, U-06, U-07, U-10, U-12 (parcial), U-13 (parcial), I-01 (genérico), F-01, F-02, F-07 (parcial) y F-09. El resto de los casos del plan está sin automatizar.

Los estados utilizados en el plan son: ✅ cubierto · ⬜ sin cubrir · ❌ falla hoy · ⛔ bloqueado por el defecto F-01.

### 8.5 Criterio de salida

- 100 % de los casos **P1** en verde o con defecto documentado y aceptado.
- `php artisan test` sin fallos y `vendor/bin/pint --test` en PASS.
- Los casos P2/P3 sin ejecutar quedan registrados como deuda, no como aprobados.

## 9. Conclusiones y experiencias aprendidas

### 9.1 Conclusión del primer parcial

El primer parcial entrega el módulo de gamificación con el aporte técnico central de esta entrega: el feedback por lección se dispara con un evento de dominio (`LessonCompleted`) y cuatro listeners en cola actualizan XP, racha, insignias y mascota por separado.

### 9.2 Lecciones aprendidas

- **Registrar el estado real, no el proyectado:** los controles de autenticación, rendimiento y estilo se declararon cumplidos en el diseño y no lo estuvieron (F-01, F-03, F-06).
- **La idempotencia es una responsabilidad del dominio:** repetir la finalización otorga XP dos veces sin guarda (R-01, I-03).
- **La arquitectura modular con colas en MySQL fue la decisión correcta del alcance:** evitó microservicios y Redis con el presupuesto disponible.

### 9.3 Deuda conocida

Los casos P2/P3 sin ejecutar quedan registrados como deuda en el plan de pruebas, no como aprobados.

---

## 10. Anexos

### 10.1 Diagramas Archify

- D1 componentes, D1 clase de dominio, D1 eventos de gamificación, D2 secuencias (D2a/carga y evaluación, D2b finalización y encolado, D2c listeners), D3 casos de uso y D3 UC-09: en [`design/diagrams/README.md`](../design/diagrams/README.md).

### 10.2 Documentos relacionados

- [`design/detailed_design.md`](../design/detailed_design.md)
- [`design/sequence_complete_lesson.md`](../design/sequence_complete_lesson.md)
- [`design/use_cases.md`](../design/use_cases.md)
- [`quality/test_plan.md`](../quality/test_plan.md)
- [`submission_guide.md`](../submission_guide.md)

### 10.3 Registro de la última ejecución

- Commit `1738902` · Rama `richard-ayala` · Fecha 2026-12-02.

---

> **Siguiente paso:** el documento consolidado del primer parcial está completo. No se añaden más commits hasta que se autorice con el equipo.
