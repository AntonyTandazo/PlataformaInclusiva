# Conecta · Aprendizaje y recompensas

## Demostración en cinco minutos

1. Abre [Conecta local](http://localhost:8080). Si creas una cuenta, activa el enlace en [Mailpit](http://localhost:8025) desde el mismo navegador. El entorno local no entrega a Gmail. Si antes del registro abriste el enlace de otra cuenta, al confirmar tu correo llegarás a tu perfil. Si habías elegido una lección, volverás a ella. Un enlace ajeno sigue rechazándose con 403.
2. Entra en Braille y prueba el laboratorio con «niñez». En la primera lección se ofrece la plantilla imprimible de 48 celdas. Elige «Cargar video» solo si quieres conectarte a YouTube.
3. Responde 3 para ver el mensaje de reintento y después 6 para completar la primera lección. Comprueba la medalla, la barra de avance y los XP. Repite la respuesta correcta y verifica que el repaso conserva el saldo.
4. Sigue a la primera serie del alfabeto. El botón busca la siguiente lección pendiente por orden de unidad y posición. Si empezaste por el final, retoma la primera pendiente. Tras completar todo el curso ofrece otros cursos.
5. Abre Logros. Las insignias muestran el objetivo y el avance. Tras tres lecciones distintas aparece «Paso a paso». En Ranking puedes elegir un apodo y activar o retirar tu participación. Comprueba la clasificación al recargar.
6. En Mascota observa a Conectín, el lobezno dormido. Cada lección nueva alimenta a la mascota y aumenta su felicidad hasta 100. Alimentarla manualmente no otorga XP. Conectín despierta a los 50 XP, llega a joven con 70 y a adulto con 91. Al entrar en Mascota se comprueba la experiencia acumulada sin reducir la etapa ni aumentar la felicidad. El catálogo aporta 35 XP de Braille, 28 de señas y 28 de comunicación. Cada 20 XP se sube un nivel, desde el nivel 1. La siguiente recompensa recalcula el nivel con el saldo completo. Los repasos conservan el saldo. Para actualizar los umbrales en instalaciones existentes, ejecuta `docker compose exec -T app php artisan db:seed --class=PetSpeciesSeeder` y reinicia el trabajador de la cola.

## Cómo se acredita el avance

~~~mermaid
flowchart TD
    A[Respuesta enviada] --> B{¿Es correcta?}
    B -->|No| C[Mostrar pistas y permitir reintento]
    B -->|Sí| D{¿Ya se completó?}
    D -->|Sí| E[Repaso sin recompensa adicional]
    D -->|No| F[Registrar progreso y emitir LessonCompleted]
    F --> G[Mostrar celebración y avance]
    F --> H[Procesar la cola de recompensas]
    G --> I{¿Existe el evento de XP del estudiante?}
    I -->|No| J[Mostrar XP pendientes y volver a consultar]
    I -->|Sí| K[Mostrar cantidad acreditada]
    H --> K
    K --> L[Siguiente pendiente o fin del curso]
~~~

El progreso se guarda en MySQL. La pantalla consulta el saldo de la lección hasta cuatro veces en unos 17 segundos si los XP siguen pendientes. Se puede continuar en cualquier momento. Si persiste el aviso, revisa el [procedimiento de recuperación](TOLERANCIA.md). El repaso no genera otro evento. La animación se desactiva si el navegador o el perfil solicitan menos movimiento.

El ranking público suma los eventos de la semana al abrir la página. Solo incluye estadísticas con participación activa. La tarea periódica guarda instantáneas por separado. Los empates se ordenan por identificador interno. El apodo es opcional y el correo permanece oculto.

## Material audiovisual de apoyo

| Lección | Recurso original | Canal |
|---|---|---|
| Celda y numeración de puntos | [El signo generador y las primeras letras](https://www.youtube.com/watch?v=ls1e0zQYWe4) | Edwin Valdés Tiflologo |
| Alfabeto Braille: letras A-J | [Primera serie del alfabeto Braille](https://www.youtube.com/watch?v=MWOrWU4U30k) | Maestra Paty Ruiz |
| Números en Braille | [Los números en Braille](https://www.youtube.com/watch?v=2-GN5Z2c4Hg) | Centro Nacional de Educación Helen Keller |
| A - F | [Abecedario en Lengua de Señas Ecuatoriana](https://www.youtube.com/watch?v=qMxNSNJF3Oc) | TanNerd |
| G - Ñ | [Abecedario en Lengua de Señas Ecuatoriana](https://www.youtube.com/watch?v=qMxNSNJF3Oc) | TanNerd |
| Saludos | [Saludos en Lengua de Señas Ecuatoriana](https://www.youtube.com/watch?v=hMdReGv2Zbs) | GioSeñasRompiendoParadigmas |
| Cómo dirigirse a una persona con discapacidad visual | [Cómo guiar a una persona ciega](https://www.youtube.com/watch?v=4szv0gcRCLg) | UTalcaTV |
| Cómo dirigirse a una persona con discapacidad auditiva | [Consejos para comunicarse con personas sordas](https://www.youtube.com/watch?v=mekIzOA33Hc) | Hands-On LESCO |
| Lectura Fácil | [Una herramienta para comprender el mundo](https://www.youtube.com/watch?v=uTgqCpTNeL4) | Plena Inclusión Madrid |

Se comprobaron los metadatos de los ocho videos mediante oEmbed. El abecedario ecuatoriano se usa en dos lecciones. La selección se basa en las fichas de los videos. El equipo debe revisar la reproducción, exactitud lingüística, subtítulos, claridad visual y adecuación pedagógica antes de la presentación. El ejemplo de LESCO se ofrece solo como orientación de comunicación y no como modelo de LSEC. Las tres prácticas introductorias de LSEC evalúan deletreo, distinción entre N y Ñ y atención visual al saludar. Funcionan sin YouTube. No certifican la ejecución de señas. El reconocimiento de señas específicas requiere material validado por la comunidad. Para actualizar los ejemplos originales en instalaciones existentes, ejecuta `docker compose exec -T app php artisan db:seed --class=SignPracticeSeeder`. Las preguntas publicadas por el editor se conservan.

## Edición de recursos

En Administración → Prácticas → Video de apoyo de YouTube, elige la selección predeterminada, un enlace propio o la opción de ocultar. Para un enlace nuevo completa título, canal y guía de estudio. Se admiten enlaces HTTPS de YouTube y youtu.be. Se guarda el identificador y se descartan los parámetros de seguimiento. El video complementario y la evaluación son independientes. Los enlaces predeterminados se asocian al identificador del curso y al título de la lección en src/config/lesson_videos.php. Si cambias el título, revisa esa asociación.

El reproductor se crea bajo demanda en youtube-nocookie.com. Se solicitan subtítulos en español cuando estén disponibles. El estudiante puede cerrar el reproductor o usar el enlace externo. La guía textual es un apoyo breve y no sustituye una transcripción completa.

## Actualización de una copia existente

Conserva las variables privadas y respalda los datos. Desde la raíz con Docker activo ejecuta los comandos siguientes.

~~~sh
docker compose up -d
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed --class=BadgeSeeder
docker compose restart queue
docker compose exec app php artisan test
~~~

El seeder reconoce también a quienes ya completaron tres lecciones. Las pruebas usan conecta_test. Para una instalación nueva consulta [Despliegue](DESPLIEGUE.md). La configuración local conserva Mailpit y el envío externo queda para decisión del equipo.
