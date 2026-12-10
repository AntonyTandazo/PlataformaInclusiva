# Diagrama de casos de uso — Conecta

| Campo | Valor |
|---|---|
| **Proyecto** | Conecta — plataforma de cursos de comunicación inclusiva |
| **Diagrama** | #3 del documento de diseño detallado |
| **Autor** | Richard Gabriel Ayala Navarrete — integrante 7 |
| **Versión** | 2.0 |
| **Fecha** | 2026-12-09 |
| **Documento padre** | [`detailed_design.md`](detailed_design.md) |

---

## 1. Objetivo

Identificar los **actores** del sistema y los **casos de uso** que cada uno puede ejecutar, distinguiendo lo que ya está implementado de lo que está parcial o planificado, para que el equipo sepa qué puede demostrar en la defensa del primer parcial.

## 2. Notación

El diagrama principal está dibujado con **Archify** y se versiona en [`diagrams/D3-use-cases.html`](diagrams/D3-use-cases.html) (navegable) y [`diagrams/D3-use-cases.svg`](diagrams/D3-use-cases.svg) (vectorial para el documento).

| Elemento UML | Representación |
|---|---|
| Actor | Tarjeta lateral con icono de persona |
| Caso de uso | Tarjeta dentro del límite «Sistema Conecta» |
| Límite del sistema | Región «Sistema Conecta» |
| `<<include>>` / `<<extend>>` | Relación etiquetada (ver sección 7) |

**Colores de estado:**

- 🟩 verde → **implementado y verificado**
- 🟨 ámbar → **parcial**: una parte funciona y otra depende de trabajo pendiente
- ⬜ azul → **planificado** (sin código todavía)

El diagrama Archify representa los **20 casos de uso con interacción humana**. Los casos UC-10, UC-11 y UC-12 son disparados por el sistema y se detallan en el [diagrama de secuencia](sequence_complete_lesson.md); por eso el catálogo de la sección 5 tiene 23 filas.

## 3. Actores

| Actor | Descripción | Estado |
|---|---|---|
| **Visitante** | Sin sesión iniciada | ✅ Puede ver el catálogo público |
| **Estudiante** (`learner`) | Usuario registrado y autenticado | ✅ Rol y sesión implementados |
| **Editor** (`editor`) | Crea y edita contenido | ✅ Rol implementado; autorización por aplicar en rutas |
| **Administrador** (`admin`) | Gestiona usuarios, roles y reportes | ✅ Rol y `UserPolicy` implementados; falta la pantalla de administración |
| **Planificador** | Proceso automático del sistema | ✅ Servicio `scheduler` y comando semanal |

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
    SCH[Planificador]:::actor

    subgraph SYS["Sistema Conecta"]
        direction TB
        UC01([UC-01 Registrarse]):::done
        UC02([UC-02 Iniciar sesión]):::done
        UC03([UC-03 Verificar correo]):::done
        UC04([UC-04 Cerrar sesión]):::done
        UC05([UC-05 Editar perfil y preferencias]):::done
        UC06([UC-06 Ver catálogo de cursos]):::done
        UC07([UC-07 Ver curso y unidades]):::done
        UC08([UC-08 Inscribirse en curso]):::todo
        UC09([UC-09 Hacer lección]):::todo
        UC10([UC-10 Evaluar ejercicio]):::todo
        UC11([UC-11 Registrar progreso e intentos]):::todo
        UC12([UC-12 Recibir XP, racha, insignias y mascota]):::part
        UC13([UC-13 Ver ranking semanal]):::done
        UC14([UC-14 Configurar ranking]):::done
        UC15([UC-15 Ver insignias]):::done
        UC16([UC-16 Cuidar mascota]):::done
        UC17([UC-17 Practicar Braille]):::todo
        UC18([UC-18 Administrar contenido]):::done
        UC19([UC-19 Subir medios]):::done
        UC20([UC-20 Reportar error de contenido]):::todo
        UC21([UC-21 Revisar reportes]):::todo
        UC22([UC-22 Gestionar usuarios y roles]):::part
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
| UC-01 | Registrarse | Visitante | ✅ Implementado | `GET/POST /registro`, `RegisteredUserController`, `RegisterUserAction` |
| UC-02 | Iniciar sesión | Visitante, Estudiante | ✅ Implementado | `GET/POST /login`, `AuthenticatedSessionController`; el middleware `auth` redirige correctamente |
| UC-03 | Verificar correo | Estudiante | ✅ Implementado | Rutas `verification.*`, `EmailVerificationController`; correo visible en Mailpit |
| UC-04 | Cerrar sesión | Estudiante | ✅ Implementado | `POST /logout` |
| UC-05 | Editar perfil y preferencias de accesibilidad | Estudiante | ✅ Implementado | `GET/PUT /perfil`, `ProfileController`, tabla `profiles` |
| UC-06 | Ver catálogo de cursos | Visitante | ✅ Implementado | `GET /courses`, solo cursos publicados |
| UC-07 | Ver curso y sus unidades | Visitante | ✅ Implementado | `GET /courses/{slug}` con unidades y lecciones ordenadas |
| UC-08 | Inscribirse en curso | Estudiante | ⬜ Planificado | Tabla `enrollments` no existe |
| UC-09 | Hacer lección | Estudiante | ⬜ Planificado | Contenidos y ejercicios existen en la base; falta la pantalla (ver sección 6) |
| UC-10 | Evaluar ejercicio | Sistema (auto) | ⬜ Planificado | Falta el motor de evaluación con Strategy (T-30) |
| UC-11 | Registrar progreso e intentos | Sistema (auto) | ⬜ Planificado | Falta `lesson_progress` y `exercise_attempts` (T-32) |
| UC-12 | Recibir XP, racha, insignias y mascota | Sistema (auto) | 🟨 Parcial | 4 listeners y 6 Actions probadas; falta la pantalla que dispara `LessonCompleted` |
| UC-13 | Ver ranking semanal | Visitante, Estudiante | ✅ Implementado | `GET /ranking` → HTTP 200 |
| UC-14 | Configurar participación en el ranking | Estudiante | ✅ Implementado | `POST /ranking/preferences`, requiere sesión verificada |
| UC-15 | Ver insignias y logros | Visitante, Estudiante | ✅ Implementado | `GET /logros` → HTTP 200 |
| UC-16 | Cuidar mascota | Estudiante | ✅ Implementado | `GET /mascota`, `POST /mascota/alimentar` |
| UC-17 | Practicar con celda Braille y traductor | Estudiante | ⬜ Planificado | Tarea T-33 |
| UC-18 | Administrar cursos, unidades y lecciones | Editor, Administrador | ✅ Implementado | Panel `/admin/courses` con alta, edición, borrado y alta de lecciones |
| UC-19 | Subir medios de contenido | Editor | ✅ Implementado | `GET /media/upload`, `POST /media` con `alt_text` obligatorio |
| UC-20 | Reportar error de contenido | Estudiante | ⬜ Planificado | Tabla `content_reports` no existe |
| UC-21 | Revisar reportes de contenido | Administrador | ⬜ Planificado | Depende de UC-20 |
| UC-22 | Gestionar usuarios y roles | Administrador | 🟨 Parcial | Rol, `UserPolicy` y gate `manage-content`; falta la pantalla y aplicar la autorización a las rutas |
| UC-23 | Calcular ranking semanal | Planificador | ✅ Implementado | `gamification:generate-leaderboard` + `Schedule::weekly()` |

**Resumen:** 14 casos implementados, 2 parciales y 7 planificados.

## 6. Detalle del caso de uso UC-09 — Hacer una lección

Es el caso de uso central del recorrido de aprendizaje; los demás lo alimentan.

```mermaid
flowchart LR
    classDef actor fill:#cfe2ff,stroke:#0d6efd,stroke-width:2px
    classDef done fill:#d1e7dd,stroke:#198754,stroke-width:2px
    classDef part fill:#fff3cd,stroke:#ffc107,stroke-width:2px
    classDef todo fill:#f8f9fa,stroke:#adb5bd,stroke-width:1px,stroke-dasharray: 5 5

    E[Estudiante]:::actor --> UC09([UC-09 Hacer lección]):::todo
    UC09 -.->|include| UC10([UC-10 Evaluar ejercicio]):::todo
    UC09 -.->|include| UC11([UC-11 Registrar progreso e intentos]):::todo
    UC09 -.->|extend| UC20([UC-20 Reportar error de contenido]):::todo
    UC11 -.->|include| UC12([UC-12 Recibir XP, racha, insignias y mascota]):::part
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
| **Estado real** | Las tablas de contenido y ejercicios ya existen; faltan las tablas de progreso y la pantalla |

## 7. Relaciones entre casos de uso

| Relación | Origen | Destino | Justificación |
|---|---|---|---|
| `<<include>>` | UC-09 Hacer lección | UC-10 Evaluar ejercicio | No se puede completar sin evaluar |
| `<<include>>` | UC-09 Hacer lección | UC-11 Registrar progreso | No se puede completar sin persistir el avance |
| `<<include>>` | UC-11 Registrar progreso | UC-12 Recibir recompensas | Completar progreso dispara `LessonCompleted` |
| `<<extend>>` | UC-09 Hacer lección | UC-20 Reportar error | El estudiante puede reportar contenido defectuoso en cualquier momento |
| Generalización | UC-17 Practicar Braille | UC-09 Hacer lección | Es un tipo de lección especializada |

## 8. Estado de los hallazgos anteriores

| Hallazgo | Estado actual |
|---|---|
| **F-01** — `/mascota` sin sesión lanzaba `RouteNotFoundException: Route [login] not defined` | ✅ **Resuelto**: existen `/login`, `/registro`, recuperación y verificación; el middleware redirige al login |
| **F-02** — El healthcheck marca `healthy` antes de que PHP-FPM escuche y la primera petición puede devolver 502 | 🟡 **Abierto**: ver O-04 en [`detailed_design.md`](detailed_design.md#142-observaciones-abiertas-no-bloqueantes-para-la-entrega) |
| **F-03** — `/logros` tardaba 6,58 s | ✅ **No reproducido**: el controlador hace dos consultas; la demora correspondía al arranque en frío del contenedor |
| **F-04** — No existían rutas de autenticación | ✅ **Resuelto**: 32 rutas registradas, incluidas todas las de identidad |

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
# Rutas realmente registradas (32)
docker compose exec -T app php artisan route:list --except-vendor

# Casos públicos responden 200
curl.exe -s -o NUL -w "catalogo -> HTTP %{http_code}`n" http://localhost:8080/courses
curl.exe -s -o NUL -w "ranking  -> HTTP %{http_code}`n" http://localhost:8080/ranking
curl.exe -s -o NUL -w "logros   -> HTTP %{http_code}`n" http://localhost:8080/logros

# Caso autenticado: sin sesión redirige al login
curl.exe -s -o NUL -w "mascota  -> HTTP %{http_code}`n" http://localhost:8080/mascota

# Pruebas de identidad, contenido y gamificación
docker compose exec -T app php artisan test --filter=AuthenticationTest
docker compose exec -T app php artisan test --filter=CourseCatalogTest
docker compose exec -T app php artisan test --filter=GamificationTest
```
