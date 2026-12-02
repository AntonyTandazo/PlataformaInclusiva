# Guía de documentación y entrega — Conecta

| Campo | Valor |
|---|---|
| **Proyecto** | Conecta — plataforma de cursos de comunicación inclusiva |
| **Documento** | Guía y plantilla de la documentación académica |
| **Autor** | Richard Gabriel Ayala Navarrete — integrante 7 |
| **Versión** | 2.0 |
| **Fecha** | 2026-12-02 |
| **Estado** | Plantilla propia, para completar manualmente |

> **Punto de partida.** El docente no entrega plantilla: la estructura y el formato los definimos nosotros. Esta guía fija ese formato, ordena el documento consolidado por importancia y marca, sección por sección, qué ya existe en el repositorio y qué hay que escribir.

---

## 0. Cómo usar esta guía

### 0.1 Leyenda

| Símbolo | Significado |
|---|---|
| ✅ | Ya existe y está verificado; solo hay que integrarlo |
| ✍️ | Hay que redactarlo |
| ⬜ | Falta un dato, una medición o una decisión de otra persona |
| ⛔ | Fuera de tu alcance (otro integrante) |

### 0.2 Reglas

1. Se completa una sección a la vez, en el orden de la sección 8.
2. Lo que ya está en `docs/design` y `docs/quality` **no se reescribe**: se integra y se referencia.
3. Nada de datos inventados: cada cifra debe salir del repositorio o de una salida de comando.
4. Los huecos se dejan como `[POR COMPLETAR]` y se listan en la sección 7.
5. El documento se escribe para que lo entienda alguien que no vio el código.

---

## 1. Formato de entrega (lo definimos nosotros)

| Elemento | Decisión |
|---|---|
| Soporte | PDF único, más el repositorio y el script `.sql` |
| Tamaño | A4 vertical |
| Márgenes | 2,5 cm en los cuatro lados |
| Fuente | Calibri o Arial 11 pt; títulos en negrita y numerados |
| Interlineado | 1,15; párrafos justificados |
| Portada | Institucional: asignatura, docente, periodo, integrantes, título y fecha |
| Numeración | Páginas desde la introducción; portada e índice sin número visible |
| Figuras | `Figura N. Título` debajo, con fuente; referenciadas en el texto |
| Tablas | `Tabla N. Título` encima, con fuente |
| Código | Bloque monoespaciado; el código completo va al repositorio, no al PDF |
| Anexos | Diagramas a página completa y script SQL referenciado |
| Nombre del archivo | `Conecta_Documentacion_PrimerParcial_v1.pdf` |
| Entrega | Campus virtual + etiqueta del repositorio (`v0.1-parcial1`) |

**Extensión razonable:** 25 a 40 páginas sin anexos. Si se pasa de 50, hay contenido que pertenece al repositorio, no al documento.

---

## 2. Estructura del documento consolidado

Ordenada por lo que realmente se evalúa. `P1` es obligatorio; `P2` suma si hay tiempo.

| # | Sección | Prioridad | Págs. | De dónde sale |
|---|---|---|---|---|
| 1 | Portada y control de versiones | P1 | 2 | Nueva |
| 2 | Resumen, problema y alcance | P1 | 3 | Nueva + `use_cases.md` |
| 3 | Requisitos funcionales y no funcionales | P1 | 4 | Nueva, derivada de los 23 UC |
| 4 | Arquitectura y decisiones técnicas | P1 | 4 | `detailed_design.md` §3–6 |
| 5 | Modelo de datos | P1 | 4 | `detailed_design.md` §7 + diccionario |
| 6 | Gamificación por eventos | P1 | 3 | `detailed_design.md` §9 + diagramas |
| 7 | Seguridad | P2 | 2 | `detailed_design.md` §10 |
| 8 | Accesibilidad WCAG 2.2 AA | P1 | 3 | `detailed_design.md` §11 |
| 9 | Pruebas | P1 | 4 | `test_plan.md` |
| 10 | Conclusiones y experiencias aprendidas | P1 | 2 | Nueva |
| 11 | Anexos | P1 | Variable | Diagramas, dump, evidencias |

**Los tres puntos que diferencian este proyecto** y que conviene desarrollar bien: **accesibilidad**, **gamificación por eventos** y **trazabilidad de las pruebas**. El resto (CRUD, login) lo tiene cualquier equipo.

---

## 3. Mapa de requisitos del docente → secciones

| Requisito de la clase | Dónde queda | Estado | Qué falta |
|---|---|---|---|
| Documento de diseño detallado | Secciones 2 a 8 | ✅ base · ✍️ forma | Requisitos RF/RNF, diccionario de datos, redacción continua |
| Diagramas de clases | Anexo A | ✅ | Leyenda y diccionario de clases |
| Diagramas de secuencia y comportamiento | Anexos B y C | ✅ uno · ⬜ resto | Secuencias de UC-23 y diagrama de estados |
| Plan de pruebas | Sección 9 | ✅ plan · ⬜ ejecución | Resultados y evidencias |
| Manual de soporte | — | ⛔ | Otro integrante |
| Manual de usuario | — | ⬜ | Confirmar responsable |
| Conclusiones y experiencias | Sección 10 | ✍️ | Documento nuevo |
| Código fuente y script MySQL | Anexo D + repositorio | ✅ código · ⬜ script | Dump verificado |

---

## 4. Sección por sección

### 4.1 Portada y control de versiones

- [ ] ✍️ Portada institucional con los 8 integrantes y el periodo.
- [ ] ✍️ Tabla de control de versiones: versión, fecha, autor, cambio.

**Criterio:** la portada permite identificar el trabajo sin abrir el resto del documento.

### 4.2 Resumen, problema y alcance

- [ ] ✍️ Qué problema resuelve Conecta y para quién (personas con discapacidad visual o auditiva que aprenden comunicación inclusiva).
- [ ] ✍️ Qué se entrega en el primer parcial: solo el módulo de gamificación, con 4 casos de uso implementados de 23.
- [ ] ✍️ Qué queda fuera y por qué.
- [ ] ✍️ Un párrafo de "cómo leer este documento".

**Criterio:** alguien que no conoce el proyecto entiende qué está terminado y qué no, sin ambigüedad.

### 4.3 Requisitos funcionales y no funcionales

- [ ] ✍️ Tabla `RF-xx`: identificador, descripción, prioridad y caso de uso asociado.
- [ ] ✍️ Tabla `RNF-xx` con al menos: accesibilidad WCAG 2.2 AA, rendimiento (< 1 s por pantalla), seguridad (auth, CSRF, escape de salida), idioma (español), compatibilidad (navegadores actuales) y despliegue (Docker).

Base: los 23 casos de uso de [`use_cases.md`](design/use_cases.md) §5. Los implementados son UC-13, UC-15 y UC-23; UC-14 y UC-16 están bloqueados; el resto, planificado.

**Criterio:** cada requisito tiene identificador y aparece después en la matriz de trazabilidad.

### 4.4 Arquitectura y decisiones técnicas

- [ ] ✅ Integrar la visión general y el diagrama de componentes (`detailed_design.md` §3–4).
- [ ] ✍️ Explicar **por qué** monolito modular y no microservicios.
- [ ] ✍️ Explicar Docker con 6 servicios y por qué no hay Node ni Redis.
- [ ] ✍️ Explicar el patrón Action/Service y por qué la lógica no vive en controladores.
- [ ] ✅ Insertar `D1-components` y `D1-gamification-events`.

**Criterio:** cada decisión tiene una alternativa descartada y una razón.

### 4.5 Modelo de datos

- [ ] ✅ Integrar el modelo de 16 tablas (`detailed_design.md` §7).
- [ ] ✍️ Diccionario completo de las 6 tablas del núcleo: `users`, `user_stats`, `xp_events`, `user_badges`, `user_pets`, `leaderboard_snapshots`.
- [ ] ✍️ Para el resto, una línea por tabla con su propósito.
- [ ] ✍️ Explicar la decisión de `xp_events` como libro de solo inserción.

**Criterio:** se puede reconstruir el esquema desde el documento sin abrir el código.

### 4.6 Gamificación por eventos

- [ ] ✅ Integrar el diseño de `LessonCompleted` con sus 4 listeners (`detailed_design.md` §9).
- [ ] ✍️ Narrar el flujo: completar lección → evento → 4 jobs → XP, racha, insignias, mascota.
- [ ] ✍️ Explicar por qué es asíncrono y qué implica para el usuario (riesgo R-04).
- [ ] ✅ Insertar `D2b` y `D2c`.

**Criterio:** se entiende por qué la gamificación no está dentro del controlador de la lección.

### 4.7 Seguridad

- [ ] ✅ Integrar `detailed_design.md` §10.
- [ ] ✍️ Mencionar los defectos abiertos que afectan la seguridad (F-01, falta de rutas de autenticación) y cómo se mitigan en el parcial.

**Criterio:** no se afirma que el sistema es seguro; se describe qué está protegido y qué no.

### 4.8 Accesibilidad WCAG 2.2 AA

- [ ] ✅ Integrar los criterios de `detailed_design.md` §11.
- [ ] ✍️ Explicar las decisiones concretas: `lang="es"`, jerarquía de encabezados, texto alternativo, `aria-live`, foco visible, contraste, uso sin ratón.
- [ ] ⬜ Incluir el resultado de la revisión con lector de pantalla cuando se haga.

**Criterio:** hay al menos una decisión de accesibilidad explicada por criterio, no una lista de buenas intenciones.

### 4.9 Pruebas

- [ ] ✅ Integrar el plan completo de [`test_plan.md`](quality/test_plan.md).
- [ ] ⬜ Tabla de resultados: caso, fecha, ejecutor, resultado y evidencia.
- [ ] ✍️ Resumen ejecutivo: cuántos casos P1 pasan, cuáles fallan y por qué.
- [ ] ✍️ Defectos aceptados para el parcial, con responsable.

**Criterio:** el lector puede reproducir la corrida y llegar al mismo resultado.

### 4.10 Conclusiones y experiencias aprendidas

- [ ] ✍️ Alcance logrado frente al planificado.
- [ ] ✍️ Qué funcionó y qué no.
- [ ] ✍️ Decisiones técnicas y su justificación.
- [ ] ✍️ Métricas verificables: casos de uso implementados, pruebas, defectos.
- [ ] ✍️ Una entrada por integrante.
- [ ] ✍️ Recomendaciones para el segundo parcial.

**Criterio:** cada conclusión se apoya en un dato que está en el repositorio.

### 4.11 Anexos

- [ ] ✅ **Anexo A** — Diagrama de clases (`D1-class-domain.svg`) con leyenda.
- [ ] ✅ **Anexo B** — Secuencia de completar lección (`D2a`, `D2b`, `D2c`).
- [ ] ✅ **Anexo C** — Casos de uso, general y UC-09 (`D3-use-cases`, `D3-use-case-uc09`).
- [ ] ⬜ **Anexo D** — Script MySQL verificado.
- [ ] ⬜ **Anexo E** — Evidencias de ejecución (tests, Pint, capturas).

---

## 5. Lo que no entra en este documento

| Documento | Motivo |
|---|---|
| **Manual de soporte** | ⛔ Lo lleva otro integrante. Solo hay que verificar que exista y que otro grupo logre levantar el sistema con él. |
| **Manual de usuario** | ⬜ Responsable por confirmar. Si te toca, tiene su propia estructura (requisitos, primeros pasos, recorrido por pantalla, uso con teclado y lector de pantalla, preguntas frecuentes). |
| Código completo | Va en el repositorio; en el PDF solo fragmentos explicativos. |
| Capturas de archivos o de terminal sin propósito | Ruido; se sustituyen por la salida relevante. |

---

## 6. Checklist final de entrega

### Contenido

- [ ] Las 11 secciones están completas, sin `[POR COMPLETAR]`.
- [ ] Cada requisito tiene identificador y trazabilidad.
- [ ] Todas las figuras están numeradas y referenciadas en el texto.
- [ ] Las conclusiones usan datos verificables.
- [ ] No se afirma nada que no se haya ejecutado.

### Formato

- [ ] Portada institucional con todos los integrantes.
- [ ] Índice con números de página correctos.
- [ ] Paginación y encabezado.
- [ ] Fuente, márgenes e interlineado de la sección 1.
- [ ] PDF sin enlaces locales rotos ni figuras cortadas.

### Evidencia

- [ ] Salida de `php artisan test` y de Pint.
- [ ] Registro de la última corrida del plan de pruebas.
- [ ] Script `.sql` importado en una base vacía sin errores.
- [ ] Repositorio etiquetado con la versión entregada.

---

## 7. Pendientes que bloquean la entrega

| Pendiente | Por qué bloquea | De quién depende |
|---|---|---|
| Ejecutar los 44 casos del plan | Sin resultados no hay sección 9 | Richard + equipo |
| Ruta `login` (F-01) | Impide probar y documentar ranking con sesión y mascota | Maik Bermeo (T-10) |
| Bootstrap local con SRI válido (F-06) | Las pantallas se ven sin estilos; invalida capturas | Equipo (T-05) |
| Causa raíz del worker caído (F-05) | Afecta la evidencia de gamificación asíncrona | Equipo |
| README raíz con contraseña real y URL de ejemplo | Expone credenciales y rompe el manual de soporte ajeno | Equipo |
| Sesión con lector de pantalla | Requisito de accesibilidad del planning | Richard / persona usuaria |
| Script `.sql` versionado | Requisito explícito de la clase | Richard |
| Responsable del manual de usuario | No está asignado | Equipo |

---

## 8. Orden de trabajo sugerido

1. **Portada, resumen y alcance** (4.1 y 4.2): fija el marco y obliga a decidir qué se entrega.
2. **Requisitos** (4.3): sin RF/RNF no hay trazabilidad posible.
3. **Arquitectura, modelo de datos y gamificación** (4.4 a 4.6): el corazón técnico, ya casi escrito.
4. **Accesibilidad** (4.8): el punto que más diferencia al proyecto.
5. **Ejecutar y cerrar pruebas** (4.9): requiere tiempo real; conviene no dejarlo al final.
6. **Conclusiones** (4.10): se escriben cuando todo lo anterior está cerrado.
7. **Anexos y formato** (4.11 y sección 6): lo último, cuando el contenido no cambia.
8. **Manual de usuario y verificación del manual de soporte**: fuera de este documento.

---

## 9. Fuentes internas

| Recurso | Ruta |
|---|---|
| Documento consolidado | [`deliverable/conecta_document.md`](deliverable/conecta_document.md) |
| Diseño detallado | [`design/detailed_design.md`](design/detailed_design.md) |
| Secuencia de completar lección | [`design/sequence_complete_lesson.md`](design/sequence_complete_lesson.md) |
| Casos de uso | [`design/use_cases.md`](design/use_cases.md) |
| Plan de pruebas | [`quality/test_plan.md`](quality/test_plan.md) |
| Diagramas | [`design/diagrams/`](design/diagrams/) |
| Planning del proyecto | [`planning_plataforma_lenguaje_inclusivo.md`](planning_plataforma_lenguaje_inclusivo.md) |
