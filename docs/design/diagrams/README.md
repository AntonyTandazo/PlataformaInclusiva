# Diagramas interactivos — D1, D2 y D3

Exportación con **Archify** de los diagramas Mermaid de los entregables D1, D2 y D3. Cada diagrama existe en tres formatos:

| Formato | Uso |
|---|---|
| `.html` | Diagrama interactivo autónomo (abre sin internet, con tema claro/oscuro, zoom y exportación) |
| `.svg` | Imagen vectorial en tema claro para pegar en el informe o la presentación |
| `.json` | Fuente Archify, para regenerar el diagrama con los mismos datos |

> Los archivos Markdown originales (`detailed_design.md`, `sequence_complete_lesson.md`, `use_cases.md`) **no se modificaron**: sus bloques Mermaid siguen siendo la fuente de verdad.

## 1. Correspondencia con los entregables

| Archivo | Entregable | Diagrama Mermaid de origen | Tipo Archify | Calidad |
|---|---|---|---|---|
| `D1-components.html` | D1 — sección 4.2 | `flowchart TB` de componentes | `architecture` | showcase |
| `D1-class-domain.html` | D1 — sección 8 | `classDiagram` del dominio | `class` | standard |
| `D1-gamification-events.html` | D1 — sección 9 | `flowchart LR` de gamificación por eventos | `architecture` | showcase |
| `D2a-sequence-load-and-evaluate.html` | D2 — sección 4 (parte 1/3) | `sequenceDiagram` | `sequence` | showcase |
| `D2b-sequence-complete-and-enqueue.html` | D2 — sección 4 (parte 2/3) | `sequenceDiagram` | `sequence` | showcase |
| `D2c-sequence-gamification-jobs.html` | D2 — sección 4 (parte 3/3) | `sequenceDiagram` | `sequence` | showcase |
| `D3-use-cases.html` | D3 — sección 4 | `flowchart LR` general de casos de uso | `architecture` | showcase |
| `D3-use-case-uc09.html` | D3 — sección 6 | `flowchart LR` de UC-09 (include/extend) | `architecture` | showcase |

## 2. Decisiones de traducción

Se conservaron **todos los nombres** de participantes, clases, actores y casos de uso del Mermaid. Los cambios son de forma, no de contenido:

1. **D2 se dividió en 3 vistas** (`D2a`, `D2b`, `D2c`) porque Archify rechaza publicar un lienzo de 14 participantes: a 1440 × 900 el texto se proyecta por debajo de 6 px. Las tres vistas conservan los 14 participantes y los 40 mensajes, en el mismo orden.
2. **Multiplicidades UML** (`1`, `0..1`, `0..*`) van dentro de la etiqueta de cada relación del diagrama de clases, porque el esquema de Archify no tiene un campo de multiplicidad.
3. **Estereotipos** `<<implemented>>` / `<<planned>>` se muestran como subtítulo de cada clase.
4. **Estados de los casos de uso** se codifican con el tipo de componente y la leyenda: implementado, bloqueado y planificado.
5. **`«include»` / `«extend»` / generalización** solo aparecen en `D3-use-case-uc09`, que es el diagrama de detalle, igual que en el Mermaid.
6. `D1-components` conecta `Laravel 13 · PHP-FPM 8.5` con la capa de rutas, porque Archify conecta nodos y no subgrafos.
7. `D1-gamification-events` usa `architecture` en lugar de un flujo con subgrafos para mostrar el abanico de listeners sin ambigüedad.

## 3. Cómo regenerar

Requiere Archify instalado y Chrome/Chromium para la exportación a SVG.

```powershell
# Vista interactiva (HTML)
node "$env:USERPROFILE\.agents\skills\archify\bin\archify.mjs" finalize class D1-class-domain.json D1-class-domain.html --quality standard

# Imagen vectorial (SVG, tema claro)
node "$env:USERPROFILE\.agents\skills\archify\bin\export-svg.mjs" D1-class-domain.html D1-class-domain.svg light
```

Los ocho candidatos pasaron las puertas `validate`, `deliver`, `check` y `browser-check` de Archify. La calidad `standard` del diagrama de clases es deliberada: es el diagrama más denso (19 clases y 20 relaciones) y `showcase` exige cero cruces entre relaciones, lo que obligaría a inventar un acomodo distinto al del Mermaid.

## 4. Verificación realizada

- Los 8 HTML y los 8 SVG se generaron con `finalize`/`export-svg` (exit 0 en las puertas de Archify).
- Los 8 SVG son XML UTF-8 con `<title>` y `aria-labelledby`, y se revisaron visualmente mediante capturas de Chrome.
- No se modificó ningún `.md` existente ni ningún bloque Mermaid.
