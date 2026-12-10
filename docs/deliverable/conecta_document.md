# Conecta — Documento del primer parcial

> Plataforma web de aprendizaje de comunicación inclusiva: Braille, lengua de señas y pautas de comunicación accesible.

## Ficha del documento

| Campo | Valor |
|---|---|
| **Proyecto** | Conecta |
| **Descripción** | Plataforma académica para aprender comunicación inclusiva con cursos, seguimiento del progreso y gamificación |
| **Asignatura** | Construcción de Software |
| **Equipo** | 8 integrantes |
| **Autor de esta consolidación** | Richard Gabriel Ayala Navarrete |
| **Entrega** | Primer parcial |
| **Rama de trabajo** | `richard-ayala` |
| **Versión** | 1.1 |
| **Fecha** | 2026-12-06 |
| **Estado** | Entregable para revisión del equipo |

### Control de versiones

| Versión | Fecha | Autor | Cambio |
|---|---|---|---|
| 1.0 | 2026-12-02 | Richard Gabriel Ayala Navarrete | Texto base de las secciones de resumen, requisitos y arquitectura |
| 1.1 | 2026-12-06 | Richard Gabriel Ayala Navarrete | Reescritura completa: integración de los módulos de identidad, contenido y gamificación, métricas verificadas y guía de operación |

### Índice

1. [Resumen ejecutivo](#1-resumen-ejecutivo)
2. [Contexto y problema](#2-contexto-y-problema)
3. [Alcance de la entrega](#3-alcance-de-la-entrega)
4. [Arquitectura](#4-arquitectura)
5. [Módulos implementados](#5-módulos-implementados)
6. [Modelo de datos](#6-modelo-de-datos)
7. [Seguridad](#7-seguridad)
8. [Accesibilidad](#8-accesibilidad)
9. [Pruebas y calidad](#9-pruebas-y-calidad)
10. [Operación y demostración](#10-operación-y-demostración)
11. [Límites y trabajo futuro](#11-límites-y-trabajo-futuro)
12. [Conclusiones](#12-conclusiones)
13. [Anexos](#13-anexos)

---

## 1. Resumen ejecutivo

**Conecta** es una plataforma web para aprender comunicación inclusiva. Reúne cursos de Braille, lengua de señas y comunicación respetuosa, y acompaña el avance del estudiante con experiencia (XP), niveles, rachas, insignias, una mascota virtual y un ranking semanal.

La aplicación se construyó con **Laravel 13**, **PHP 8.5** y **MySQL 9.7**, sobre un entorno **Docker Compose** que incluye aplicación, servidor web, base de datos, servidor de correo de pruebas, cola de trabajo y planificador. El diseño sigue un **monolito modular**: cada dominio vive en su propio directorio y se comunica mediante acciones, eventos y políticas, sin la complejidad operativa de los microservicios.

El primer parcial consolida tres módulos funcionales:

1. **Identidad.** Registro, inicio y cierre de sesión, verificación de correo, recuperación de contraseña, perfil y preferencias de accesibilidad, además de roles y políticas de autorización.
2. **Contenido.** Catálogo público de cursos, detalle con unidades y lecciones, panel administrativo para gestionar cursos y lecciones, y carga de medios con texto alternativo.
3. **Gamificación.** Motor de XP y niveles, rachas, insignias, mascota evolutiva, ranking semanal y comando programado para generar las instantáneas de la clasificación.

La gamificación no se ejecuta dentro del controlador de la lección: se dispara con el evento de dominio `LessonCompleted` y cuatro listeners en cola actualizan cada sistema por separado. Esa separación es uno de los aportes técnicos de la entrega y la base sobre la que se integrará el reproductor de lecciones.

### Novedades integradas en esta versión

| Área | Estado anterior | Estado actual |
|---|---|---|
| Identidad | Solo diseñada | Registro, login, verificación de correo, recuperación de contraseña, perfil, preferencias de accesibilidad y roles en código |
| Contenido | Solo diseñado | Catálogo público, detalle de curso con unidades y lecciones, panel administrativo y carga de medios |
| Gamificación | Implementada | Se conserva y se integra con el nuevo flujo de identidad y contenido |
| Autorización | Pendiente | `Role`, `UserPolicy` y `Gate::define('manage-content')` con pruebas |
| Accesibilidad | Lineamientos | Formularios con errores asociados, resumen anunciado, salto al contenido y preferencias visuales por usuario |
| Operación | Manual | Comando semanal registrado y planificador activo |

### Cifras verificadas de la entrega

| Indicador | Valor |
|---|---|
| Módulos de dominio | 3 (Identity, Content, Gamification) |
| Rutas HTTP registradas | 32 |
| Tablas en la base de datos | 23 |
| Migraciones aplicadas | 18 |
| Archivos de prueba | 15 |
| Pruebas automatizadas | 83 aprobadas |
| Aserciones ejecutadas | 280 |
| Archivos validados con Pint | 113 |
| Cursos sembrados | 3 |
| Unidades / lecciones sembradas | 6 / 9 |
| Insignias disponibles | 3 |

> Las cifras corresponden a la verificación del 2026-12-06 sobre la rama `richard-ayala` y se actualizan en cada entrega.

### Qué puede hacer una persona hoy

- Registrarse, verificar su correo, iniciar sesión y recuperar su contraseña.
- Editar su apodo y sus preferencias de accesibilidad: alto contraste, tamaño de letra y reducción de movimiento.
- Consultar el catálogo de cursos y abrir el detalle de cada curso con sus unidades y lecciones.
- Entrar al panel administrativo para crear, editar y eliminar cursos y agregar lecciones.
- Subir imágenes o videos con texto alternativo.
- Ver el ranking semanal, consultar las insignias y cuidar su mascota.
- Elegir si aparece en el ranking y con qué apodo.

---

## 2. Contexto y problema

### 2.1 El problema

Aprender Braille o lengua de señas requiere práctica constante y retroalimentación inmediata. Las plataformas de cursos convencionales suelen tratar la accesibilidad como un ajuste posterior: texto alternativo agregado al final, formularios que solo funcionan con ratón y contenido que un lector de pantalla no puede recorrer.

Conecta parte de una premisa distinta: **la accesibilidad es el requisito principal**, no una capa opcional. Por eso las pantallas se diseñan con navegación por teclado, jerarquía de encabezados, mensajes de error asociados a cada campo y preferencias visuales configurables por la persona usuaria.

### 2.2 Público objetivo

| Actor | Necesidad | Rol en el sistema |
|---|---|---|
| **Visitante** | Conocer la oferta y explorar cursos sin registrarse | Sin sesión |
| **Estudiante** (`learner`) | Aprender a su ritmo, medir su avance y mantener la motivación | Usuario registrado y verificado |
| **Editor** (`editor`) | Crear y mantener cursos, lecciones y medios | Rol con capacidad de gestión de contenido |
| **Administrador** (`admin`) | Gestionar usuarios, roles, contenido y reportes | Rol con permisos completos |
| **Planificador** | Generar el ranking semanal sin intervención humana | Proceso automático del sistema |

El público incluye familiares, docentes, compañeros de trabajo, personal de salud y de atención al cliente, así como personas ciegas o sordas que quieran aprender.

### 2.3 Principios de diseño

1. **Accesibilidad desde el diseño.** Los criterios WCAG 2.2 AA se aplican mientras se construye cada pantalla.
2. **Costo cero de infraestructura.** Todo el sistema funciona con software libre y servicios locales; no hay dependencias de pago.
3. **Simplicidad operativa.** Un monolito modular con MySQL para datos, sesiones, caché y colas evita sumar servicios que el equipo no podría mantener.
4. **Trazabilidad.** Cada funcionalidad tiene una ruta, una prueba y un registro en la documentación; las cifras se verifican antes de publicarlas.

---

## 3. Alcance de la entrega

### 3.1 Funcionalidades entregadas

| Módulo | Funcionalidad | Estado | Evidencia |
|---|---|---|---|
| Identidad | Registro con nombre, correo y contraseña | Implementado | Rutas `register`, `register.store`; `RegistrationTest` |
| Identidad | Inicio y cierre de sesión con límite de intentos | Implementado | Rutas `login`, `login.store`, `logout`; `AuthenticationTest` |
| Identidad | Verificación de correo por enlace firmado | Implementado | Rutas `verification.*`; `EmailVerificationTest` |
| Identidad | Recuperación y restablecimiento de contraseña | Implementado | Rutas `password.*`; `PasswordResetTest` |
| Identidad | Perfil, apodo y preferencias de accesibilidad | Implementado | Rutas `profile.edit`, `profile.update`; `ProfileTest`, `ProfileSettingsTest` |
| Identidad | Roles, política de usuario y capacidad de gestión | Implementado | `Role`, `UserPolicy`, `RoleAuthorizationTest` |
| Contenido | Catálogo público de cursos publicados | Implementado | Ruta `courses.index`; `CourseCatalogTest` |
| Contenido | Detalle de curso con unidades y lecciones ordenadas | Implementado | Ruta `courses.show`; `CourseCatalogTest` |
| Contenido | Panel administrativo de cursos y lecciones | Implementado | Rutas `admin.courses.*`, `admin.lessons.*`; `CourseCatalogTest` |
| Contenido | Carga de medios con validación y texto alternativo | Implementado | Rutas `media.upload`, `media.store` |
| Gamificación | XP, niveles y monedas | Implementado | `AwardXpAction`; `GamificationTest` |
| Gamificación | Rachas diarias | Implementado | `UpdateStreakAction`; `GamificationTest` |
| Gamificación | Insignias automáticas e idempotentes | Implementado | `EvaluateAndAwardBadgesAction`; `AchievementTest` |
| Gamificación | Mascota, alimentación y evolución | Implementado | `FeedPetAction`, `EvolvePetAction`; `PetTest` |
| Gamificación | Ranking semanal y preferencias de participación | Implementado | `LeaderboardController`; `LeaderboardTest` |
| Gamificación | Cálculo programado del ranking | Implementado | Comando `gamification:generate-leaderboard`; `schedule:list` |

### 3.2 Casos de uso

| ID | Caso de uso | Estado |
|---|---|---|
| UC-01 | Registrarse | Implementado |
| UC-02 | Iniciar sesión | Implementado |
| UC-03 | Verificar correo | Implementado |
| UC-04 | Cerrar sesión | Implementado |
| UC-05 | Editar perfil y preferencias de accesibilidad | Implementado |
| UC-06 | Ver catálogo de cursos | Implementado |
| UC-07 | Ver curso y sus unidades | Implementado |
| UC-08 | Inscribirse en un curso | Planificado |
| UC-09 | Realizar una lección | Planificado |
| UC-10 | Evaluar un ejercicio con retroalimentación | Planificado |
| UC-11 | Registrar el intento de un ejercicio | Planificado |
| UC-12 | Otorgar XP, racha, insignias y mascota al completar una lección | Motor implementado; falta la pantalla que dispara el evento |
| UC-13 | Ver ranking semanal | Implementado |
| UC-14 | Configurar la participación en el ranking | Implementado |
| UC-15 | Ver insignias obtenidas y pendientes | Implementado |
| UC-16 | Cuidar y hacer evolucionar la mascota | Implementado |
| UC-17 | Practicar Braille con teclado y lector de pantalla | Planificado |
| UC-18 | Administrar cursos, unidades y lecciones | Implementado |
| UC-19 | Subir medios con texto alternativo | Implementado |
| UC-20 | Reportar un error de contenido | Planificado |
| UC-21 | Revisar reportes de contenido | Planificado |
| UC-22 | Gestionar usuarios y roles | Roles y política implementados; interfaz de administración planificada |
| UC-23 | Calcular el ranking semanal | Implementado |

### 3.3 Fuera del alcance del primer parcial

- Aplicación móvil nativa: la interfaz web responsive cubre el caso de uso.
- Videollamadas para práctica de lengua de señas.
- Notificaciones push y correo transaccional en producción.
- Recomendaciones con inteligencia artificial: no hay datos suficientes para entrenarlas ni evaluarlas.
- Pasarela de pagos y certificados verificables.

---

## 4. Arquitectura

### 4.1 Estilo arquitectónico

Conecta es un **monolito modular en capas**. Un solo despliegue contiene todos los módulos, pero el código se organiza por dominio para que cada equipo pueda trabajar sin acoplarse al resto:

- **Presentación:** vistas Blade, layouts y componentes de accesibilidad.
- **Aplicación:** controladores delgados, Form Requests y Actions con la lógica de negocio.
- **Dominio:** modelos Eloquent, enums, eventos y políticas.
- **Infraestructura:** migraciones, seeders, colas, caché, correo y almacenamiento de archivos.

La regla de dependencia es simple: los controladores no implementan reglas de negocio; las acciones sí. Por ejemplo, `RegisterUserAction` crea la cuenta y dispara `Registered`, mientras el controlador solo valida y redirige.

### 4.2 Vista de módulos

```mermaid
flowchart TB
    subgraph Cliente
        Navegador[Navegador web accesible]
    end

    subgraph Aplicacion[Laravel 13]
        Web[Rutas y middleware]
        Identity[Módulo Identity]
        Content[Módulo Content]
        Gamification[Módulo Gamification]
        Views[Vistas Blade]
    end

    subgraph Datos[Infraestructura]
        MySQL[(MySQL 9.7)]
        Cola[Cola en base de datos]
        Mail[Mailpit]
        Storage[Almacenamiento local / S3]
    end

    Navegador --> Web
    Web --> Identity
    Web --> Content
    Web --> Gamification
    Identity --> Views
    Content --> Views
    Gamification --> Views
    Identity --> MySQL
    Content --> MySQL
    Gamification --> MySQL
    Gamification --> Cola
    Identity --> Mail
    Content --> Storage
```

### 4.3 Capas y responsabilidades

| Capa | Elementos | Responsabilidad |
|---|---|---|
| Rutas | `src/routes/web.php` | Declarar URLs, nombres y middleware |
| Middleware | `auth`, `guest`, `verified`, `signed`, `throttle` | Controlar acceso y abuso |
| Controladores | `CourseController`, `MediaAssetController`, controladores de cada módulo | Orquestar la petición y devolver una respuesta |
| Form Requests | `LoginRequest`, `RegisterRequest`, `StoreCourseRequest`, `UpdateProfileRequest` | Validar y normalizar la entrada |
| Actions | `AwardXpAction`, `FeedPetAction`, `RegisterUserAction`, `UpdateProfileAction` | Ejecutar una regla de negocio completa |
| Modelos | `User`, `Course`, `Unit`, `Lesson`, `UserStat`, `Profile` | Representar y relacionar los datos |
| Eventos y listeners | `LessonCompleted` + 4 listeners | Desacoplar la gamificación del flujo de la lección |
| Políticas | `UserPolicy`, `Gate::define('manage-content')` | Autorizar acciones por rol y propiedad |
| Vistas | Blade + Bootstrap 5.3 | Presentar la interfaz en español con criterios de accesibilidad |

### 4.4 Stack tecnológico

| Componente | Versión / elección | Motivo |
|---|---|---|
| Lenguaje | PHP 8.5.13 | Requisito del proyecto y soporte moderno de tipos |
| Framework | Laravel 13.40.0 | Autenticación, colas, migraciones, validación y pruebas integradas |
| Base de datos | MySQL 9.7.4 | Un solo motor para dominio, sesiones, caché y colas |
| Servidor web | Nginx estable | Configuración simple y probada |
| Frontend | Blade + Bootstrap 5.3.8 | Sin compilación de assets ni dependencia de Node |
| Correo de pruebas | Mailpit | Verificación de correo y recuperación sin enviar correos reales |
| Pruebas | PHPUnit / Artisan Test | Suite integrada con Laravel |
| Estilo | Laravel Pint | Formato automático y uniforme |
| Contenedores | Docker Compose | Entorno reproducible para los ocho integrantes |

### 4.5 Servicios del entorno

| Servicio | Función |
|---|---|
| `app` | PHP-FPM con el código de Laravel |
| `nginx` | Publica la aplicación en el puerto 8080 |
| `db` | MySQL 9.7 con la base `DBConstLeng` |
| `queue` | Procesa los listeners en cola |
| `scheduler` | Ejecuta las tareas programadas |
| `mailpit` | Captura los correos de verificación y recuperación |

### 4.6 Estructura del repositorio

```text
PlataformaInclusiva/
├── docker/                  Configuración de PHP, Nginx y entrypoint
├── docker-compose.yml       Servicios del entorno
├── docs/                    Planning, diseño, calidad y entregables
├── src/
│   ├── app/
│   │   ├── Http/            Controladores y Form Requests del contenido
│   │   ├── Models/          Modelos compartidos del dominio
│   │   ├── Modules/
│   │   │   ├── Gamification/ Actions, eventos, listeners, modelos y controladores
│   │   │   └── Identity/     Autenticación, perfil, roles y políticas
│   │   └── Providers/       Registro de eventos y políticas
│   ├── database/            Migraciones, factories y seeders idempotentes
│   ├── lang/es/             Textos de interfaz en español
│   ├── resources/views/     Vistas Blade accesibles
│   ├── routes/web.php       Rutas de la aplicación
│   └── tests/               Pruebas de feature y de unidad
└── README.md                Guía de instalación y operación
```

### 4.7 Decisiones de arquitectura

| ID | Decisión | Contexto | Alternativa descartada | Consecuencia |
|---|---|---|---|---|
| D-01 | La gamificación se dispara con el evento `LessonCompleted` | Cuatro sistemas independientes deben reaccionar al mismo hecho | Invocar las Actions desde el controlador | Desacoplamiento y extensibilidad; el flujo es asíncrono |
| D-02 | Las colas viven en MySQL | Presupuesto cero y un solo motor ya disponible | Redis | Menos servicios; la cola comparte disponibilidad con la base |
| D-03 | Monolito modular | Ocho estudiantes en dieciséis semanas | Microservicios | Menor costo operativo y despliegue único |
| D-04 | Accesibilidad con HTML semántico y atributos nativos | No hay build de frontend | Biblioteca de componentes con Node | Menos abstracción y más control sobre el resultado accesible |
| D-05 | Seeders y migraciones idempotentes | El entrypoint ejecuta `db:seed --force` en cada arranque | Scripts manuales | Entorno reproducible sin duplicar datos |
| D-06 | `xp_events` como libro append-only | Se necesita historial y recálculo | Guardar solo el total | Auditoría completa del XP otorgado |
| D-07 | Instantáneas semanales del ranking | El ranking debe ser estable durante la semana | Calcular en cada visita | Consulta rápida y resultados reproducibles |

### 4.8 Flujo de una lección completada

```mermaid
sequenceDiagram
    autonumber
    participant U as Estudiante
    participant C as Controlador de lección
    participant E as Evento LessonCompleted
    participant Q as Cola (MySQL)
    participant L1 as AwardXpListener
    participant L2 as UpdateStreakListener
    participant L3 as EvaluateBadgesListener
    participant L4 as FeedPetListener
    participant DB as Base de datos

    U->>C: Completa la lección
    C->>E: dispatch(LessonCompleted)
    E->>Q: Encola cuatro listeners
    Q->>L1: Otorga XP y actualiza nivel/monedas
    Q->>L2: Actualiza racha diaria
    Q->>L3: Evalúa y otorga insignias
    Q->>L4: Alimenta y evalúa evolución de la mascota
    L1->>DB: xp_events + user_stats
    L2->>DB: user_stats
    L3->>DB: user_badges
    L4->>DB: user_pets
```

El evento ya está registrado en `AppServiceProvider` y los cuatro listeners están cubiertos por pruebas. La pantalla que completa la lección y dispara el evento forma parte de la siguiente iteración del módulo de aprendizaje.

---

## 5. Módulos implementados

La entrega no se limita a la gamificación. Los tres módulos siguientes tienen rutas, vistas, lógica de negocio y pruebas:

| Módulo | Qué resuelve | Rutas principales | Pruebas |
|---|---|---|---|
| **Identity** | Acceso, verificación, recuperación, perfil y roles | `/login`, `/registro`, `/perfil` | `AuthenticationTest`, `RegistrationTest`, `EmailVerificationTest`, `PasswordResetTest`, `ProfileTest`, `ProfileSettingsTest`, `RoleAuthorizationTest` |
| **Contenido** | Catálogo, cursos, lecciones, administración y medios | `/courses`, `/admin/courses`, `/media/upload` | `CourseCatalogTest` |
| **Gamification** | XP, rachas, insignias, mascota y ranking | `/ranking`, `/logros`, `/mascota` | `GamificationTest`, `AchievementTest`, `LeaderboardTest`, `PetTest` |

### 5.1 Módulo Identity

El módulo de identidad resuelve el acceso y la personalización. Su código vive en `src/app/Modules/Identity` y se apoya en el modelo `User`, que implementa `MustVerifyEmail`.

#### Componentes principales

| Componente | Archivos | Función |
|---|---|---|
| Acciones | `RegisterUserAction`, `AuthenticateUserAction`, `SendPasswordResetLinkAction`, `ResetUserPasswordAction`, `UpdateProfileAction` | Encapsulan cada flujo de identidad |
| Form Requests | `RegisterRequest`, `LoginRequest`, `PasswordResetLinkRequest`, `NewPasswordRequest`, `UpdateProfileRequest` | Validan y normalizan la entrada |
| Controladores | `Auth\*`, `ProfileController` | Orquestan las acciones y devuelven vistas o redirecciones |
| Modelo | `Profile` | Guarda apodo y preferencias de accesibilidad como JSON |
| Roles | `Role` (`learner`, `editor`, `admin`) | Tipa el rol del usuario |
| Política | `UserPolicy` | Define quién puede verse, editarse o cambiar roles |

#### Flujos de identidad

1. **Registro.** El formulario valida nombre, correo único y contraseña confirmada. `RegisterUserAction` crea el usuario, dispara el evento `Registered` y Laravel envía el correo de verificación.
2. **Inicio de sesión.** `AuthenticateUserAction` normaliza el correo, aplica un límite de cinco intentos por minuto y usa `Auth::attempt`. Al entrar, la sesión se regenera y se redirige a la ruta prevista o al perfil.
3. **Verificación de correo.** El enlace usa URL firmada y throttling. Mientras la cuenta no esté verificada, las rutas del grupo `verified` no son accesibles.
4. **Recuperación de contraseña.** Se envía un enlace con token; el formulario de restablecimiento valida el token, el correo y la nueva contraseña.
5. **Perfil y accesibilidad.** `UpdateProfileAction` crea el perfil si no existe y combina las preferencias recibidas con las predeterminadas, sin aceptar claves desconocidas.

#### Rutas del módulo

| Método | URI | Nombre | Acceso |
|---|---|---|---|
| GET / POST | `/login` | `login`, `login.store` | Invitados |
| GET / POST | `/registro` | `register`, `register.store` | Invitados |
| GET / POST | `/recuperar-contrasena` | `password.request`, `password.email` | Invitados |
| GET / POST | `/restablecer-contrasena` | `password.reset`, `password.store` | Invitados |
| POST | `/logout` | `logout` | Autenticados |
| GET | `/verificar-correo` | `verification.notice` | Autenticados |
| GET | `/verificar-correo/{id}/{hash}` | `verification.verify` | Enlace firmado |
| POST | `/verificar-correo/reenviar` | `verification.send` | Autenticados |
| GET / PUT | `/perfil` | `profile.edit`, `profile.update` | Autenticados y verificados |

#### Preferencias de accesibilidad

| Preferencia | Valores | Efecto |
|---|---|---|
| `high_contrast` | `true` / `false` | Aumenta el contraste de la interfaz |
| `font_size` | `normal`, `large`, `extra_large` | Ajusta el tamaño del texto |
| `reduce_motion` | `true` / `false` | Reduce animaciones y transiciones |

Las preferencias se guardan en `profiles.accessibility_preferences` y se combinan con los valores predeterminados mediante `Profile::preferences()`.

### 5.2 Módulo de contenido y cursos

El contenido se modela con seis entidades: `Course`, `Unit`, `Lesson`, `LessonContent`, `Exercise` y `MediaAsset`. Los controladores viven en `App\Http\Controllers` porque el módulo aún comparte el espacio de nombres principal.

| Entidad | Función |
|---|---|
| `Course` | Curso con slug, tipo de lenguaje, nivel y estado de publicación |
| `Unit` | Agrupación ordenada de lecciones dentro de un curso |
| `Lesson` | Lección con resumen, duración estimada y recompensa de XP |
| `LessonContent` | Bloque de texto, video, imagen o gráfico Braille |
| `Exercise` | Ejercicio asociado a una lección |
| `MediaAsset` | Archivo con MIME, texto alternativo, crédito y licencia |

#### Rutas públicas y de medios

| Método | URI | Nombre | Acceso |
|---|---|---|---|
| GET | `/courses` | `courses.index` | Público |
| GET | `/courses/{course:slug}` | `courses.show` | Público |
| GET | `/media/upload` | `media.upload` | Autenticados |
| POST | `/media` | `media.store` | Autenticados |

#### Catálogo público

La ruta `GET /courses` muestra únicamente los cursos publicados. La consulta selecciona los campos necesarios, cuenta las unidades y ordena por título. Cada tarjeta presenta el tipo de curso, el nivel, la cantidad de unidades y un enlace con texto oculto para lectores de pantalla.

#### Detalle del curso

La ruta `GET /courses/{course:slug}` carga las unidades y sus lecciones ordenadas por posición. La vista presenta un acordeón accesible con la duración estimada y la recompensa de XP de cada lección. Si el slug no existe, Laravel devuelve 404.

#### Panel administrativo

| Ruta | Acción |
|---|---|
| `GET /admin/courses` | Lista todos los cursos con sus unidades y lecciones |
| `GET /admin/courses/create` | Formulario de creación |
| `POST /admin/courses` | Crea el curso y su estructura inicial según el tipo |
| `GET /admin/courses/{course}/edit` | Formulario de edición |
| `PUT /admin/courses/{course}` | Actualiza el curso |
| `DELETE /admin/courses/{course}` | Elimina el curso y su contenido en cascada |
| `GET /admin/courses/{course}/lessons/create` | Formulario para agregar una lección |
| `POST /admin/courses/{course}/lessons` | Crea la lección y calcula la siguiente posición |

Al crear un curso, el sistema genera una estructura inicial coherente con su tipo: dos unidades y entre cinco y seis lecciones para Braille, lengua de señas o comunicación inclusiva. La validación de la lección comprueba que la unidad pertenezca al curso antes de crearla.

#### Medios

La carga de medios exige autenticación y valida el tipo de archivo (video, audio o imagen), el tamaño máximo de 20 MB y un texto alternativo obligatorio. El archivo se guarda con un nombre UUID para evitar colisiones y se registra en `media_assets` con su MIME, crédito y licencia.

### 5.3 Módulo Gamification

El módulo vive en `src/app/Modules/Gamification` y se organiza en acciones, eventos, listeners, modelos y controladores. Su objetivo es sostener la motivación sin acoplar la lógica de juego al contenido.

#### Reglas de juego

| Sistema | Regla | Implementación |
|---|---|---|
| XP | Cada lección otorga la recompensa definida en `lessons.xp_reward` | `AwardXpAction` |
| Nivel | `floor(total_xp / 100) + 1` | `AwardXpAction` |
| Monedas | Una moneda por cada cinco XP | `AwardXpAction` |
| Racha | Se incrementa si la última actividad fue ayer; se reinicia si hubo un día sin actividad | `UpdateStreakAction` |
| Insignias | Primera lección, racha de siete días y nivel cinco | `EvaluateAndAwardBadgesAction` |
| Mascota | La felicidad sube hasta 100; evoluciona según el XP acumulado | `FeedPetAction`, `EvolvePetAction` |
| Ranking | XP semanal de quienes aceptaron aparecer, ordenado de mayor a menor | `CalculateWeeklyLeaderboardAction` |

#### Insignias iniciales

| Clave | Nombre | Criterio |
|---|---|---|
| `first_lesson` | Primera Lección | Completar la primera lección |
| `streak_7` | Racha de Fuego | Mantener siete días consecutivos de actividad |
| `level_5` | Estudiante Avanzado | Alcanzar el nivel cinco |

La entrega de insignias es idempotente: la clave única `(user_id, badge_id)` y la comprobación previa impiden duplicados aunque la acción se ejecute varias veces.

#### Ranking semanal

El cálculo parte de los usuarios que activaron `show_in_ranking`. Suma los eventos de XP de la semana, ordena de mayor a menor y reemplaza las instantáneas existentes de esa semana. El comando `gamification:generate-leaderboard` ejecuta la acción y el planificador lo corre semanalmente.

```text
0 0 * * 0  php artisan gamification:generate-leaderboard
```

#### Mascota

Cada usuario puede tener una mascota de una especie definida en `pet_species`. Alimentarla aumenta su felicidad en 15 puntos y actualiza `last_fed_at`. La evolución compara el XP total con los umbrales de la especie y sube de etapa cuando corresponde.

### 5.4 Elementos transversales

| Elemento | Implementación |
|---|---|
| Idioma | `lang/es` y `lang/es.json`; toda la interfaz se muestra en español |
| Layout de autenticación | Enlace para saltar al contenido, `main` con identificador y foco visible |
| Mensajes de error | Resumen con `tabindex="-1"` y `role="alert"`; cada campo enlaza su error con `aria-describedby` |
| Formularios | `fieldset` y `legend` para agrupar preferencias; ayudas asociadas a los campos |
| Seeders | Idempotentes: `BadgeSeeder`, `PetSpeciesSeeder`, `CourseSeeder` y `DatabaseSeeder` |
| Zona horaria y semanas | Carbon con `startOfWeek()` para agrupar el ranking |

---

## 6. Modelo de datos

### 6.1 Vista general

```mermaid
erDiagram
    USERS ||--o| PROFILES : tiene
    USERS ||--o| USER_STATS : acumula
    USERS ||--o{ XP_EVENTS : registra
    USERS ||--o{ USER_BADGES : obtiene
    BADGES ||--o{ USER_BADGES : se_otorga
    USERS ||--o| USER_PETS : cuida
    PET_SPECIES ||--o{ USER_PETS : define
    USERS ||--o{ LEADERBOARD_SNAPSHOTS : clasifica
    COURSES ||--o{ UNITS : contiene
    UNITS ||--o{ LESSONS : contiene
    LESSONS ||--o{ LESSON_CONTENTS : presenta
    LESSONS ||--o{ EXERCISES : evalúa
    MEDIA_ASSETS ||--o{ LESSON_CONTENTS : ilustra
```

### 6.2 Tablas por dominio

| Dominio | Tablas | Propósito |
|---|---|---|
| Identidad | `users`, `profiles`, `password_reset_tokens` | Cuentas, preferencias y recuperación |
| Contenido | `courses`, `units`, `lessons`, `lesson_contents`, `exercises`, `media_assets` | Oferta formativa y materiales |
| Gamificación | `user_stats`, `xp_events`, `badges`, `user_badges`, `pet_species`, `user_pets`, `leaderboard_snapshots` | Progreso, recompensas y clasificación |
| Infraestructura | `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations` | Sesiones, caché, colas y control de esquema |

### 6.3 Diccionario del núcleo

| Tabla | Campo | Tipo | Nulo | Descripción |
|---|---|---|---|---|
| `users` | `id` | bigint (PK) | No | Identificador |
| `users` | `name` | string | No | Nombre visible |
| `users` | `email` | string (único) | No | Correo de acceso |
| `users` | `password` | string | No | Hash de la contraseña |
| `users` | `role` | enum | No | `learner`, `editor` o `admin` |
| `users` | `email_verified_at` | timestamp | Sí | Fecha de verificación |
| `profiles` | `user_id` | bigint (FK, único) | No | Propietario del perfil |
| `profiles` | `display_name` | string | Sí | Apodo público |
| `profiles` | `accessibility_preferences` | JSON | No | Contraste, tamaño de letra y movimiento |
| `courses` | `slug` | string (único) | No | Identificador legible para la URL |
| `courses` | `language_type` | enum | No | Braille, lengua de señas o comunicación inclusiva |
| `courses` | `level` | enum | No | Principiante, intermedio o avanzado |
| `courses` | `is_published` | boolean | No | Visibilidad en el catálogo |
| `units` | `course_id`, `position`, `title` | FK, int, string | No | Orden y nombre de la unidad |
| `lessons` | `unit_id`, `position`, `title` | FK, int, string | No | Orden y nombre de la lección |
| `lessons` | `summary` | text | Sí | Descripción breve |
| `lessons` | `est_minutes`, `xp_reward` | int | No | Duración estimada y recompensa |
| `lesson_contents` | `type` | enum | No | `text`, `video`, `image` o `braille_chart` |
| `exercises` | `type`, `payload`, `position` | enum, JSON, int | No | Ejercicio y su configuración |
| `media_assets` | `disk`, `path`, `mime` | string | No | Ubicación y tipo del archivo |
| `media_assets` | `alt_text` | string | Sí | Texto alternativo |
| `user_stats` | `total_xp`, `level`, `coins` | int | No | Progreso materializado |
| `user_stats` | `current_streak`, `best_streak` | int | No | Racha actual y máxima |
| `user_stats` | `show_in_ranking`, `display_name` | bool, string | No / Sí | Preferencias del ranking |
| `xp_events` | `source_type`, `source_id`, `amount` | string, bigint, int | No | Libro append-only de XP |
| `badges` | `key`, `name`, `description`, `criteria` | string, JSON | No | Catálogo de insignias |
| `user_badges` | `user_id`, `badge_id`, `awarded_at` | FK, FK, timestamp | No | Insignias obtenidas; único por usuario |
| `user_pets` | `stage`, `happiness`, `last_fed_at` | int, int, timestamp | No | Estado de la mascota |
| `leaderboard_snapshots` | `week_start`, `user_id`, `xp`, `rank` | date, FK, int, int | No | Puesto semanal |

### 6.4 Reglas del dominio

- **Libro de eventos.** `xp_events` solo se inserta; el total se deriva y se materializa en `user_stats`.
- **Desnormalización controlada.** `user_stats.total_xp` y `level` existen para consultar el ranking sin sumar todo el historial en cada visita.
- **Idempotencia.** `user_badges` tiene una clave única por usuario e insignia; los seeders usan `updateOrCreate` o `firstOrCreate`.
- **Semanas.** El ranking se agrupa por el lunes de la semana (`week_start`) y se reemplaza completo en cada cálculo.
- **Borrado en cascada.** Eliminar un curso elimina sus unidades, lecciones, contenidos y ejercicios; eliminar un usuario elimina su perfil, estadísticas, eventos y mascota.

### 6.5 Datos iniciales

| Recurso | Cantidad | Origen |
|---|---|---|
| Cursos | 3 | `CourseSeeder` |
| Unidades | 6 | `CourseSeeder` |
| Lecciones | 9 | `CourseSeeder` |
| Contenidos de lección | 9 | `CourseSeeder` |
| Ejercicios | 9 | `CourseSeeder` |
| Medios de ejemplo | 3 | `CourseSeeder` |
| Insignias | 3 | `BadgeSeeder` |
| Especies de mascota | 1 | `PetSpeciesSeeder` |
| Usuario de prueba | 1 | `DatabaseSeeder` (`test@example.com`) |

---

## 7. Seguridad

### 7.1 Controles implementados

| Control | Implementación | Evidencia |
|---|---|---|
| Hash de contraseñas | Cast `hashed` en `User` y `bcrypt` de Laravel | Modelo `User`, migración de usuarios |
| Verificación de correo | `MustVerifyEmail` y rutas firmadas | `EmailVerificationController`, `EmailVerificationTest` |
| Límite de intentos | Cinco intentos por minuto por correo e IP | `AuthenticateUserAction`, `AuthenticationTest` |
| Regeneración de sesión | `session()->regenerate()` al iniciar y `invalidate()` al cerrar | `AuthenticatedSessionController` |
| CSRF | Middleware web y `@csrf` en cada formulario | Vistas y pruebas de feature |
| Validación | Form Requests y validación de controladores | `RegisterRequest`, `StoreCourseRequest`, etc. |
| Escape de salida | Escape automático de Blade | Todas las vistas |
| Enlaces firmados | Middleware `signed` en la verificación de correo | `routes/web.php` |
| Autorización por rol | `UserPolicy` y `Gate::define('manage-content')` | `RoleAuthorizationTest` |
| Secretos fuera de Git | `.env` ignorado y `.env.example` versionado sin credenciales reales | `.gitignore`, `README.md` |

### 7.2 Roles y permisos

| Rol | Capacidades |
|---|---|
| `learner` | Consultar contenido, editar su perfil, participar en el ranking y cuidar su mascota |
| `editor` | Todo lo anterior y `manage-content` para gestionar cursos y medios |
| `admin` | Todo lo anterior, ver y editar cualquier usuario, eliminar usuarios y asignar roles |

La política impide que un administrador se elimine o se cambie el rol a sí mismo. La capacidad `manage-content` se evalúa con `$user->canManageContent()` y está cubierta por pruebas.

> El panel administrativo de cursos exige autenticación. La conexión de las rutas del panel con la política de roles se completará en la siguiente iteración, junto con la interfaz de gestión de usuarios.

### 7.3 Buenas prácticas de operación

- Cada integrante mantiene su propio `.env`; nunca se versiona.
- Las contraseñas de ejemplo del README son marcadores, no credenciales reales.
- Las migraciones y los seeders se ejecutan con `--force` solo en el entorno controlado.
- Los archivos subidos se renombran con UUID y se validan por MIME y tamaño.
- Los errores de validación no revelan si un correo existe.

### 7.4 Endurecimiento previsto

| Mejora | Objetivo |
|---|---|
| Aplicar `can:manage-content` a las rutas administrativas | Restringir el panel a editores y administradores |
| Segundo factor para administradores | Proteger cuentas con privilegios |
| Registro de auditoría de cambios de rol | Trazabilidad de acciones sensibles |
| Análisis estático y revisión de dependencias | Detectar vulnerabilidades antes de desplegar |
| Copias de seguridad automáticas de MySQL | Recuperación ante fallos |

---

## 8. Accesibilidad

### 8.1 Enfoque

La accesibilidad se trata como un requisito funcional. El objetivo es que una persona pueda completar los recorridos principales con teclado y con lector de pantalla, y que pueda ajustar la presentación a sus necesidades. El proyecto toma como referencia **WCAG 2.2 nivel AA**.

### 8.2 Medidas implementadas

| Criterio | Implementación |
|---|---|
| Idioma de la página | `<html lang="es">` en los layouts |
| Título único | Cada vista define un `<title>` descriptivo |
| Estructura | Un `h1` por pantalla y jerarquía sin saltos |
| Salto al contenido | Enlace “Saltar al contenido principal” visible al recibir foco |
| Navegación por teclado | Controles nativos, orden de tabulación lógico y foco visible |
| Formularios | `label` asociado, ayudas con `aria-describedby` y errores con identificador propio |
| Resumen de errores | Contenedor con `tabindex="-1"` y `role="alert"` anunciado una sola vez |
| Agrupación | `fieldset` y `legend` en las preferencias de accesibilidad |
| Contraste | Paleta con texto oscuro sobre fondo claro y estados con contraste suficiente |
| Movimiento | Preferencia `reduce_motion` para disminuir animaciones |
| Texto alternativo | Campo obligatorio al subir medios y textos alternativos en el contenido sembrado |
| Tablas | Encabezados semánticos y descripción textual |
| Mensajes de estado | Regiones `role="status"` para confirmaciones |

### 8.3 Verificación

La suite incluye `IdentityAccessibilityTest`, que comprueba:

- La traducción del resumen de errores.
- La asociación `aria-describedby` entre campos y errores en login, registro, recuperación y perfil.
- La presencia de un único `role="alert"` en la pantalla de error.
- El enlace de salto al contenido traducido.
- La agrupación de preferencias con `fieldset` y `legend`.

Además, `CourseCatalogTest` verifica que el catálogo y el detalle rendericen títulos, unidades y lecciones, y que el texto oculto de los enlaces describa el curso.

### 8.4 Próxima auditoría

| Actividad | Criterio de aceptación |
|---|---|
| Recorrido completo con lector de pantalla | NVDA o VoiceOver anuncian encabezados, formularios y errores sin ambigüedad |
| Revisión de contraste con herramienta | 4,5:1 en texto normal y 3:1 en texto grande |
| Navegación solo con teclado | Ningún recorrido queda atrapado y el foco siempre es visible |
| Prueba con zoom al 200 % | El contenido sigue siendo legible y operable |
| Análisis automático | Sin errores críticos en una herramienta como axe o Lighthouse |

---

## 9. Pruebas y calidad

### 9.1 Estrategia

La suite combina pruebas de feature, que recorren rutas y verifican respuestas, con pruebas unitarias de reglas de negocio. Cada funcionalidad crítica tiene al menos una prueba que la protege:

- Identidad: registro, login, verificación, recuperación, perfil y roles.
- Contenido: catálogo, detalle, panel administrativo y carga de medios.
- Gamificación: XP, rachas, insignias, mascota y ranking.
- Transversal: accesibilidad de formularios y aislamiento de la base de pruebas.

### 9.2 Composición de la suite

| Archivo | Pruebas | Enfoque |
|---|---|---|
| `AchievementTest.php` | 2 | Otorgamiento idempotente de insignias |
| `AuthenticationTest.php` | 5 | Login, logout, credenciales inválidas y límite de intentos |
| `CourseCatalogTest.php` | 6 | Catálogo, detalle, 404, medios y creación de lecciones |
| `EmailVerificationTest.php` | 10 | Aviso, verificación, reenvío y acceso restringido |
| `ExampleTest.php` | 1 | La aplicación responde correctamente |
| `GamificationTest.php` | 3 | XP, rachas y listeners en cola |
| `IdentityAccessibilityTest.php` | 7 | Errores asociados, resumen y salto al contenido |
| `LeaderboardTest.php` | 2 | Cálculo semanal y exclusión de quienes no participan |
| `PasswordResetTest.php` | 11 | Solicitud, token, validación y restablecimiento |
| `PetTest.php` | 3 | Creación, alimentación y evolución de la mascota |
| `ProfileSettingsTest.php` | 9 | Apodo, preferencias y validación |
| `ProfileTest.php` | 3 | Acceso y actualización del perfil |
| `RegistrationTest.php` | 5 | Registro, duplicados y validación |
| `RoleAuthorizationTest.php` | 15 | Roles, política de usuario y capacidad de contenido |
| `tests/Unit/ExampleTest.php` | 1 | Prueba unitaria base |
| **Total** | **83** | **280 aserciones** |

### 9.3 Resultados de la última ejecución

| Verificación | Comando | Resultado |
|---|---|---|
| Pruebas automatizadas | `docker compose exec -T app php artisan test` | **83 passed (280 assertions)** en 68,28 s |
| Formato | `docker compose exec -T app ./vendor/bin/pint --test` | **PASS 113 files** |
| Migraciones | `docker compose exec -T app php artisan migrate:status` | 18 migraciones aplicadas |
| Seeders | `docker compose exec -T app php artisan db:seed --force` | Idempotente, sin duplicados |
| Rutas | `docker compose exec -T app php artisan route:list` | 32 rutas registradas |
| Planificador | `docker compose exec -T app php artisan schedule:list` | `gamification:generate-leaderboard` semanal |

### 9.4 Aislamiento de la base de pruebas

Las pruebas se ejecutan contra **SQLite en memoria**, no contra la base de desarrollo. `phpunit.xml` fija `APP_ENV=testing`, `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `CACHE_STORE=array` y `SESSION_DRIVER=array`. Además, las mismas variables se declaran en `$_SERVER` porque Docker inyecta valores del entorno que, de otro modo, sobrescriben la configuración de PHPUnit.

Una prueba específica (`test_test_suite_uses_isolated_in_memory_database`) verifica esa configuración. Gracias a ella, ejecutar la suite no modifica los datos sembrados en MySQL.

### 9.5 Cómo ejecutar la suite

```bash
docker compose exec -T app php artisan test
docker compose exec -T app ./vendor/bin/pint --test
```

Para aplicar formato automáticamente:

```bash
docker compose exec -T app ./vendor/bin/pint
```

### 9.6 Criterios de aceptación

- Todas las pruebas deben pasar antes de cada entrega.
- Pint debe terminar en `PASS` sin cambios pendientes.
- Las migraciones deben aplicar desde cero sin errores.
- Los seeders deben poder ejecutarse dos veces sin duplicar datos.
- Ninguna funcionalidad crítica se considera terminada sin una prueba que la cubra.

---

## 10. Operación y demostración

### 10.1 Requisitos

| Herramienta | Versión mínima |
|---|---|
| Docker | 24 o superior |
| Docker Compose | v2 |
| Git | 2.40 o superior |

No se requiere PHP, Composer ni MySQL instalados en la máquina: todo se ejecuta en contenedores.

### 10.2 Puesta en marcha

```bash
git clone https://github.com/AntonyTandazo/PlataformaInclusiva.git
cd PlataformaInclusiva
cp .env.example .env
# Editar .env y definir DB_PASSWORD y DB_ROOT_PASSWORD
docker compose up -d --build
docker compose exec -T app php artisan key:generate
docker compose exec -T app php artisan migrate --force
docker compose exec -T app php artisan db:seed --force
```

El entrypoint del contenedor aplica migraciones y seeders de forma idempotente, por lo que reiniciar el entorno no duplica la información.

### 10.3 Direcciones del entorno

| Servicio | URL |
|---|---|
| Aplicación | http://localhost:8080 |
| Catálogo de cursos | http://localhost:8080/courses |
| Ranking | http://localhost:8080/ranking |
| Logros | http://localhost:8080/logros |
| Mascota | http://localhost:8080/mascota |
| Perfil | http://localhost:8080/perfil |
| Panel de cursos | http://localhost:8080/admin/courses |
| Mailpit | http://localhost:8025 |
| MySQL | 127.0.0.1:3306 |

### 10.4 Usuarios de demostración

| Correo | Contraseña | Rol | Uso |
|---|---|---|---|
| `test@example.com` | `password` | `learner` | Cuenta verificada sembrada por defecto |
| `ana@example.com` | `password` | `learner` | Ranking, insignias y mascota |
| `luis@example.com` | `password` | `learner` | Ranking |
| `maria@example.com` | `password` | `learner` | Ranking |
| `carlos@example.com` | `password` | `learner` | Ranking |

> Las cuentas de demostración se crean en el entorno local con fines de revisión. No forman parte de los seeders versionados, salvo `test@example.com`.

### 10.5 Comandos útiles

| Tarea | Comando |
|---|---|
| Ver rutas | `docker compose exec -T app php artisan route:list` |
| Ver estado de migraciones | `docker compose exec -T app php artisan migrate:status` |
| Sembrar datos | `docker compose exec -T app php artisan db:seed --force` |
| Generar ranking | `docker compose exec -T app php artisan gamification:generate-leaderboard` |
| Ver tareas programadas | `docker compose exec -T app php artisan schedule:list` |
| Abrir consola interactiva | `docker compose exec -T app php artisan tinker` |
| Ver registros | `docker compose logs -f app` |
| Detener el entorno | `docker compose down` |

### 10.6 Guion de demostración

1. Abrir el catálogo y mostrar los tres cursos con sus tipos, niveles y unidades.
2. Entrar a un curso y desplegar una unidad para ver sus lecciones, duración y XP.
3. Registrarse o iniciar sesión con `test@example.com`.
4. Verificar el correo desde Mailpit y volver a la aplicación.
5. Editar el perfil: cambiar el apodo y activar alto contraste o reducir movimiento.
6. Abrir el ranking y mostrar la clasificación semanal.
7. Abrir logros y la mascota; alimentarla y observar la felicidad.
8. Entrar al panel administrativo, crear una lección y comprobar que aparece en el curso.
9. Subir una imagen con texto alternativo desde `/media/upload`.
10. Cerrar sesión y confirmar que las rutas privadas redirigen al login.

---

## 11. Límites y trabajo futuro

La entrega actual cubre identidad, contenido y gamificación. El siguiente bloque de trabajo completa el recorrido de aprendizaje:

| Área | Siguiente paso |
|---|---|
| Aprendizaje | Inscripción a cursos, reproductor de lecciones y progreso por unidad |
| Ejercicios | Evaluación automática, retroalimentación en texto y registro de intentos |
| Gamificación | Disparar `LessonCompleted` desde la pantalla de lección y mostrar el resumen de recompensas |
| Administración | Interfaz de usuarios y roles; aplicar `manage-content` a las rutas del panel |
| Medios | Transcripciones, miniaturas y procesamiento de duración de audio y video |
| Braille | Practicador interactivo con teclado y compatible con lector de pantalla |
| Moderación | Reporte de errores de contenido y bandeja de revisión |
| Calidad | Auditoría formal de accesibilidad y pruebas de rendimiento |
| Operación | Despliegue en el servidor de la universidad y copias de seguridad |

Estas tareas están planificadas y no afectan la demostración de los módulos ya entregados.

---

## 12. Conclusiones

### 12.1 Logros del primer parcial

El proyecto pasó de un diseño documentado a una aplicación funcional con tres módulos integrados: **Identity**, **Contenido** y **Gamification**. Hoy es posible registrarse, verificar la cuenta, personalizar la experiencia, explorar cursos, administrar contenido, subir medios y sostener la motivación con XP, rachas, insignias, mascota y ranking.

La identidad aportó el acceso completo y la personalización; el contenido aportó el catálogo, el detalle de curso, el panel administrativo y la carga de medios; la gamificación aportó el motor de recompensas. La decisión de separar la gamificación mediante el evento `LessonCompleted` permitió que cuatro sistemas evolucionaran sin mezclarse. La misma separación facilitará conectar el reproductor de lecciones sin reescribir las reglas de juego.

La accesibilidad dejó de ser una intención: los formularios asocian sus errores, las pantallas tienen jerarquía semántica, el foco es visible y las preferencias de contraste, tamaño y movimiento se guardan por usuario.

### 12.2 Aprendizajes

- **La arquitectura importa más que la cantidad de código.** Un monolito modular con Actions y eventos fue suficiente para ocho personas y un plazo de dieciséis semanas.
- **La accesibilidad se construye, no se agrega.** Diseñar los formularios con errores asociados desde el inicio evitó retrabajo.
- **Las pruebas protegen la integración.** Aislar la base de pruebas en SQLite permitió ejecutar 83 pruebas sin tocar los datos de desarrollo.
- **La documentación debe reflejar hechos verificados.** Cada cifra de este documento se obtuvo de una ejecución real del sistema.

---

## 13. Anexos

### A. Inventario de rutas

#### Rutas públicas

| Método | URI | Nombre | Función |
|---|---|---|---|
| GET | `/` | — | Página de bienvenida |
| GET | `/courses` | `courses.index` | Catálogo de cursos publicados |
| GET | `/courses/{course:slug}` | `courses.show` | Detalle del curso |
| GET | `/ranking` | `leaderboard.index` | Ranking semanal |
| GET | `/logros` | `achievements.index` | Catálogo de insignias |

#### Autenticación y recuperación

| Método | URI | Nombre |
|---|---|---|
| GET | `/login` | `login` |
| POST | `/login` | `login.store` |
| GET | `/registro` | `register` |
| POST | `/registro` | `register.store` |
| GET | `/recuperar-contrasena` | `password.request` |
| POST | `/recuperar-contrasena` | `password.email` |
| GET | `/restablecer-contrasena/{token}` | `password.reset` |
| POST | `/restablecer-contrasena` | `password.store` |
| POST | `/logout` | `logout` |

#### Verificación de correo

| Método | URI | Nombre |
|---|---|---|
| GET | `/verificar-correo` | `verification.notice` |
| GET | `/verificar-correo/{id}/{hash}` | `verification.verify` |
| POST | `/verificar-correo/reenviar` | `verification.send` |

#### Área autenticada y verificada

| Método | URI | Nombre |
|---|---|---|
| GET | `/perfil` | `profile.edit` |
| PUT | `/perfil` | `profile.update` |
| GET | `/mascota` | `pet.index` |
| POST | `/mascota/alimentar` | `pet.feed` |
| POST | `/ranking/preferences` | `leaderboard.preferences` |
| GET | `/media/upload` | `media.upload` |
| POST | `/media` | `media.store` |

#### Panel administrativo

| Método | URI | Nombre |
|---|---|---|
| GET | `/admin/courses` | `admin.courses.index` |
| GET | `/admin/courses/create` | `admin.courses.create` |
| POST | `/admin/courses` | `admin.courses.store` |
| GET | `/admin/courses/{course}/edit` | `admin.courses.edit` |
| PUT | `/admin/courses/{course}` | `admin.courses.update` |
| DELETE | `/admin/courses/{course}` | `admin.courses.destroy` |
| GET | `/admin/courses/{course}/lessons/create` | `admin.lessons.create` |
| POST | `/admin/courses/{course}/lessons` | `admin.lessons.store` |

### B. Documentos relacionados

- [`design/detailed_design.md`](../design/detailed_design.md)
- [`design/use_cases.md`](../design/use_cases.md)
- [`design/sequence_complete_lesson.md`](../design/sequence_complete_lesson.md)
- [`design/diagrams/`](../design/diagrams/)
- [`submission_guide.md`](../submission_guide.md)
- [`planning_plataforma_lenguaje_inclusivo.md`](../planning_plataforma_lenguaje_inclusivo.md)

### C. Glosario

| Término | Definición |
|---|---|
| **Action** | Clase que ejecuta una regla de negocio completa |
| **XP** | Puntos de experiencia que determinan el nivel |
| **Racha** | Días consecutivos con actividad |
| **Insignia** | Reconocimiento automático por un logro |
| **Instantánea** | Registro del puesto de un usuario en una semana |
| **Form Request** | Clase de Laravel que valida y autoriza una petición |
| **Listener** | Clase que reacciona a un evento de dominio |
| **Seeder idempotente** | Sembrador que puede ejecutarse varias veces sin duplicar datos |
| **WCAG 2.2 AA** | Estándar de accesibilidad web adoptado como referencia |

### D. Registro de verificación

| Campo | Valor |
|---|---|
| Fecha | 2026-12-06 |
| Rama | `richard-ayala` |
| Commit base | `e0b8532` |
| Laravel | 13.40.0 |
| PHP | 8.5.13 |
| MySQL | 9.7.4 |
| Pruebas | 83 aprobadas, 280 aserciones |
| Formato | Pint PASS, 113 archivos |
| Rutas | 32 |
| Tablas | 23 |
| Migraciones | 18 |
