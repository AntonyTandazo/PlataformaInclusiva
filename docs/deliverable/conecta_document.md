# Conecta — Documentación del primer parcial

> Documento en construcción. Las secciones 1 a 3 ya tienen texto base; las secciones 4 a 11 se añaden según [`submission_guide.md`](../submission_guide.md).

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
| | | | |

### Índice

1. [Portada y control de versiones](#1-portada-y-control-de-versiones)
2. [Resumen, problema y alcance](#2-resumen-problema-y-alcance)
3. [Requisitos funcionales y no funcionales](#3-requisitos-funcionales-y-no-funcionales)
4. Arquitectura y decisiones técnicas
5. Modelo de datos
6. Gamificación por eventos
7. Seguridad
8. Accesibilidad WCAG 2.2 AA
9. Pruebas
10. Conclusiones y experiencias aprendidas
11. Anexos

---

## 2. Resumen, problema y alcance

### 2.1 Resumen

Conecta es una plataforma web académica para aprender **comunicación inclusiva** —Braille, lengua de señas y pautas de comunicación accesible— construida con Laravel 13 sobre Docker.

El primer parcial entrega el **módulo de gamificación**: experiencia (XP), niveles, rachas, insignias, ranking semanal y mascota virtual. La gamificación no está dentro del controlador de la lección: se dispara con un evento de dominio, `LessonCompleted`, y cuatro listeners en cola actualizan cada sistema por separado. Esa decisión es el aporte técnico central de esta entrega.

El resto de la plataforma —cursos, lecciones, evaluación de ejercicios, traductor Braille e identidad— está diseñado, modelado y trazado hasta el nivel de caso de uso y de tabla, pero todavía no tiene código.

### 2.2 Problema

Aprender Braille o lengua de señas exige práctica constante y retroalimentación inmediata, y las plataformas de cursos habituales tratan la accesibilidad como una capa final: texto alternativo añadido al final, formularios que solo funcionan con ratón y contenido que un lector de pantalla no puede recorrer.

El proyecto parte de tres restricciones reales:

1. **Las personas usuarias tienen discapacidad visual o auditiva.** La accesibilidad no es una mejora: es el requisito principal.
2. **El presupuesto es cero.** No hay servicios gestionados, ni CDN de pago, ni infraestructura en la nube.
3. **El equipo son ocho estudiantes en dieciséis semanas.** El alcance debe caber en el tiempo y en la capacidad real del grupo.

De ahí salen las tres decisiones que atraviesan todo el diseño: un **monolito modular** en lugar de microservicios, **MySQL para todo** —datos, sesiones, caché y colas— en lugar de añadir Redis, y **WCAG 2.2 AA desde el diseño** en lugar de como auditoría final.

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

Las secciones 3 a 9 describen el sistema; la 10 recoge lo aprendido; los anexos contienen los diagramas y el script de base de datos. Cada requisito tiene un identificador (`RF-xx`, `RNF-xx`) que se reutiliza en la matriz de trazabilidad del plan de pruebas.

El estado de cada requisito refleja lo verificado, no lo deseado: un requisito planificado se marca como tal aunque esté diseñado.

---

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

**Criterios de aceptación de los requisitos implementados:**

| ID | Criterio |
|---|---|
| RF-16 | Completar una lección encola cuatro listeners; cada uno actualiza su tabla; repetir el evento no duplica XP (pendiente, riesgo R-01) |
| RF-17 | `GET /ranking` responde 200 y lista solo los snapshots de la semana en curso |
| RF-19 | `GET /logros` responde 200 y distingue insignias obtenidas de pendientes con texto, no solo con color |
| RF-21 | El comando `gamification:generate-leaderboard` genera snapshots y está programado semanalmente |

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

> El estado se apoya en la evidencia del plan de pruebas ([`test_plan.md`](../quality/test_plan.md) §8 y §14). Un requisito sin medición se marca "sin verificar"; no se asume que cumple.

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

> **Siguiente paso:** secciones 4 (arquitectura) y 5 (modelo de datos), que se apoyan en [`detailed_design.md`](../design/detailed_design.md).
