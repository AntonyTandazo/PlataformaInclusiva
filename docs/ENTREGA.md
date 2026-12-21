# Conecta · Guía de entrega

**Construcción de Software** · Plataforma universitaria de aprendizaje inclusivo en Ecuador

[Inicio rápido](../README.md) · [Arquitectura y evidencias](README.md) · [Fuentes de los videos](APRENDIZAJE.md) · [Tolerancia a fallos](TOLERANCIA.md)

## Preparación del equipo

Con el proyecto descargado, abre Docker Desktop y ejecuta el siguiente comando en PowerShell desde la raíz del proyecto.

```powershell
.\iniciar.cmd
```

Cuando aparezcan los dos enlaces, abre [Conecta](http://localhost:8080/) y deja [Mailpit](http://localhost:8025/) en otra pestaña. Haz el primer arranque antes de la exposición para disponer de tiempo para las descargas. Cada computadora conserva su propia base de datos.

## Recorrido sugerido para la presentación

| Tiempo | Acción del estudiante | Qué comprobar |
| --- | --- | --- |
| 0–1 min | Abrir el temario y probar la palabra «niñez» en el laboratorio Braille | La consulta pública permite explorar antes de registrarse. |
| 1–2 min | Abrir una práctica, registrar una cuenta de prueba y verificarla en Mailpit | La verificación conserva la lección seleccionada. Desde el perfil se puede ajustar la lectura. |
| 2–3 min | Descargar la hoja A4 y resolver la celda de seis puntos | Se puede reintentar, ver la celebración y avanzar a la siguiente lección. |
| 3–4 min | Abrir el video de LSEC y resolver una pregunta de comprensión | La pista y las opciones de texto permiten practicar incluso sin cargar YouTube. |
| 4–5 min | Abrir Logros, Mascota y Ranking | Mostrar la experiencia acumulada, la siguiente evolución y la participación voluntaria con apodo. |

Para demostrar la última evolución, prepara antes una cuenta con las nueve lecciones completadas. Un repaso conserva el saldo. La cola puede tardar unos segundos en acreditar el primer acierto.

## Alcance académico

| Curso | Lecciones | XP disponibles |
| --- | ---: | ---: |
| Braille | 3 | 35 |
| Lengua de Señas Ecuatoriana | 3 | 28 |
| Comunicación inclusiva | 3 | 28 |
| **Total** | **9** | **91** |

Conectín despierta a los 50 XP, pasa a joven con 70 y a adulto con 91. Cada 20 XP se gana un nivel. Las prácticas de LSEC evalúan comprensión introductoria. La ejecución de señas específicas requiere validación con la comunidad sorda. La hoja impresa de Braille es una guía visual y no genera relieve táctil.

## Evidencias y límites

- [Pruebas y resultados](BITACORA.md) y [recorrido manual inicial](RECORRIDO_ESTUDIANTE.md). El último corte funcional de Laravel registró 116 pruebas y 524 comprobaciones en la base aislada.
- [Diagrama de componentes](design/diagrams/D1-components.svg) y [flujo actual de una respuesta](README.md#recorrido-de-una-respuesta).
- [Procedimiento de recuperación](TOLERANCIA.md) e [instalación en servidor](DESPLIEGUE.md).

La dirección `localhost` solo funciona en el equipo que ejecuta Docker. Para compartir un enlace público con el docente hace falta un despliegue independiente. El buzón local contiene mensajes de prueba y debe permanecer privado.
