# Conecta · Recorrido de estudiante

> **Registro histórico.** Este recorrido identifica los hallazgos anteriores a la corrección del registro, las prácticas de LSEC y el ajuste de XP. Consulta la [guía de entrega](ENTREGA.md) para la versión actual.

Prueba manual en navegador local con Docker, Mailpit y la cuenta ficticia Luna QA. Se retomó la misma cuenta tras caducar la sesión. La recuperación por correo funcionó. Al finalizar se retiró la participación pública y se cerró sesión.

## Evidencia del recorrido

| Paso | Resultado observado |
| --- | --- |
| Perfil | Se guardaron el apodo y la letra grande. El botón para continuar abrió los cursos. |
| Mascota inicial | Conectín dormido con 0 XP. Alimentarlo subió la felicidad de 50 a 65 sin añadir experiencia. |
| Braille | Error y reintento en la celda, emparejamiento A–J y números. Se acreditaron 10, 15 y 10 XP. Repasar la primera lección mantuvo el saldo. |
| Comunicación Inclusiva | Las tres respuestas correctas aportaron 10, 10 y 8 XP. Aparecieron la celebración, el enlace a la siguiente lección y el cierre de curso. |
| Evolución | Dormido con 35 XP. Tras dos lecciones, la imagen mostró al lobezno despierto con 55 XP y faltaban 95 para la etapa joven. |
| Clasificación semanal | Primer puesto con 63 XP como única participante. Al desactivar la participación desapareció la fila. No se probaron empates. |
| Insignias | Dos de cuatro obtenidas, Primera Lección y Paso a paso. |
| Videos | Iniciaron los nueve reproductores. A–F y G–Ñ comparten el mismo video. Se comprobó el inicio, sin revisión integral de contenidos ni de subtítulos. |
| Cursos al salir | Braille 3/3, Lengua de Señas Ecuatoriana 0/3 y Comunicación Inclusiva 3/3. |

## Pendientes para la siguiente entrega

1. **Alta prioridad. Verificación de correo.** Al abrir el enlace de registro en un navegador que había usado otra cuenta, el destino final correspondía a otra verificación y mostró 403. La cuenta de prueba sí quedó verificada. Reproducir con dos cuentas de prueba en el mismo navegador y revisar el destino guardado en sesión. La verificación válida debe llevar al perfil propio y un enlace ajeno debe seguir rechazándose.
2. **Alta prioridad. Evaluaciones de señas.** Las tres lecciones muestran 8, 8 y 12 XP, pero la práctica está en preparación. Ver los videos no permite completar el curso. Validar los ejercicios con el equipo y señalar qué recompensas están disponibles.
3. **Progresión.** Las seis lecciones evaluables suman 63 XP. Incluso al sumar los 28 anunciados en señas se llegaría a 91. Para alcanzar 150 y 300 hay que ampliar las actividades o ajustar los umbrales. Revisar también si son alcanzables el nivel 5 y la racha de siete días.
4. **Claridad y accesibilidad.** Corregir «Racha de 1 días» a «Racha de 1 día». Diferenciar XP ya obtenidos de una recompensa nueva al repasar. En Saludos el reproductor mostró los subtítulos desactivados al inicio. Revisar subtítulos y alternativas textuales con el equipo.

## Pruebas automáticas

En Docker, 110 pruebas superadas con 459 aserciones. La prueba del límite confirma que el lobezno sigue dormido con 49 XP y despierta con 50 XP. Laravel Pint aprobó los tres archivos PHP revisados.
