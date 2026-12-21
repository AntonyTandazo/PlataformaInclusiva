# Conecta · Documentación del equipo

| Para | Documento |
| --- | --- |
| Iniciar el entorno | [Arranque en Windows](../README.md) · [Instalación manual y servidor](DESPLIEGUE.md) |
| Presentar al docente | [Guía de entrega y demostración](ENTREGA.md) |
| Revisar el aprendizaje | [Prácticas, recompensas y videos](APRENDIZAJE.md) |
| Consultar pruebas | [Bitácora](BITACORA.md) · [Recorrido inicial](RECORRIDO_ESTUDIANTE.md) |
| Resolver incidentes | [Tolerancia a fallos](TOLERANCIA.md) |

La aplicación se ejecuta desde la raíz. El código activo está en [src](../src).

## Material del equipo

- [Primer parcial](deliverable/Conecta_Documentacion_PrimerParcial.pdf) y [editable](deliverable/Conecta_Documentacion_PrimerParcial.docx)
- [S3 · Avance y código comentado](S3%20Proyecto_Conecta_Entrega_Avance.pdf)
- [S5 · Plan de pruebas y registro histórico](S5%20Proyecto_Conecta_Plan_de_Pruebas.pdf)
- S6 · El ZIP original permanece en docs del repositorio local. Sus 164 archivos de src coincidían por SHA-256 con la extracción. Se retiró esa copia y se integraron los reintentos, transacciones de XP, respaldo de medios y pruebas en el proyecto principal.
- [Planificación](planning_plataforma_lenguaje_inclusivo.md) y [diseño](design/detailed_design.md)
- [Dominio](design/diagrams/D1-class-domain.svg), [componentes](design/diagrams/D1-components.svg), [casos de uso](design/diagrams/D3-use-cases.svg) y [eventos](design/diagrams/D1-gamification-events.svg)

Los PDF y diagramas anteriores describen sus entregas originales. Para el flujo implementado en esta versión usa el siguiente diagrama.

## Recorrido de una respuesta

~~~mermaid
sequenceDiagram
    actor E as Estudiante verificado
    participant L as Laravel y Study
    participant D as MySQL
    participant Q as Worker de cola
    E->>L: Enviar respuestas
    L->>L: Validar curso publicado y comparar opciones
    L->>D: Iniciar transacción y bloquear usuario
    L->>D: Registrar intento
    alt Error o repaso
        L->>D: Confirmar sin nueva recompensa
    else Primer acierto
        L->>D: Guardar progreso y encolar LessonCompleted
        L->>D: Confirmar transacción
        Q->>D: Procesar XP, racha, insignias y mascota
    end
    L-->>E: Mostrar resultado y acceso al inicio
~~~

El progreso se calcula por lecciones únicas completadas. El historial guarda el veredicto por intento de lección, sin almacenar las respuestas individuales. El repaso no vuelve a emitir el evento. Las recompensas pueden tardar unos segundos.
