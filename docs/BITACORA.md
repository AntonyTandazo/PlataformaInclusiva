# Conecta · Registro de entrega

## Resultados observados en Docker local

| Corte | Resultado | Alcance |
|---|---|---|
| Permisos y aporte S6 | 97 pruebas, 325 aserciones | Control de acceso, reintentos, respaldo de medios y transacciones |
| Aprendizaje | 99 pruebas, 340 aserciones | Intento fallido, primer acierto, repaso, progreso y recompensa única |
| Editor y video | 100 pruebas, 346 aserciones en 43,37 s | Editor publica un archivo simulado y el curso despublicado deja de servirlo |

Se ejecutó docker compose exec -T app php artisan test --no-ansi con MySQL conecta_test. Pint corrigió estilo de los archivos PHP modificados. Se aplicó la migración de progreso en desarrollo. Se comprobaron 16 respuestas HTTP 200 en el corte de aprendizaje, incluida la portada, el catálogo, Braille, ranking, logros, acceso, registro y nueve lecciones. La portada volvió a responder 200 tras recrear los servicios. La configuración de compose.demo.yaml pasó config --quiet con valores ficticios. Falta verificar un despliegue real.

## Laboratorio y acceso a las lecciones

La suite pasó con 101 pruebas y 355 aserciones en 54,88 s. Se comprobó en el navegador la palabra «niñez» y el acceso desde el temario de Braille a la pantalla de ingreso. La prueba de integración verifica el retorno a la lección para cuentas verificadas. El temario y el laboratorio de portada son públicos.

## Guion para el docente

1. Abrir la portada y pulsar los puntos 1 y 2. Comprobar que se lee B. Escribir abeja en la hoja Braille y comprobar también niñez.
2. Registrar una cuenta y verificar el mensaje. En desarrollo usar Mailpit. Volver a mis cursos desde el perfil.
3. Abrir Braille y responder primero 3 y luego 6 en la primera lección. Comprobar que solo avanza tras el acierto.
4. Volver al inicio, comprobar el avance y repetir la lección. Mostrar el mensaje de repaso. Continuar al emparejamiento A–J.
5. Activar el alto contraste y el tamaño grande. Revisar el foco con Tab, activar controles con el teclado y examinar la vista móvil.
6. Con una cuenta editora entrar en Editar cursos, Prácticas y una lección de señas. Subir primero un video local autorizado y regresar al editor. Añadir descripción, crédito, licencia, pregunta y cuatro opciones. Confirmar revisión y guardar. El cambio será público si el curso está publicado.

## Límites y siguiente entrega

Las tres lecciones de LSEC carecen de grabaciones validadas. Las seis de Braille y comunicación cuentan con respuestas configuradas. El editor modifica el primer bloque y el primer ejercicio de selección. El emparejamiento se mantiene protegido. Los usuarios existentes conservan su elección de ranking. Las estadísticas nuevas se crean con visibilidad desactivada.

Pendientes de validación manual: NVDA, teclado y contraste en todas las vistas, subtítulos para videos con audio, pruebas pedagógicas con la comunidad, despliegue HTTPS y restauración de copia. No se certifica WCAG AA. La hoja interactiva cubre las 27 letras del alfabeto español y espacios en minúsculas. Quedan pendientes las tildes, números y signos. No hay inscripción formal ni informe de respuestas individuales.

## Registro y correo en Docker

La suite general pasó con 104 pruebas y 374 aserciones. Pint aprobó los 11 archivos PHP revisados. La prueba de integración independiente pasó con otras 10 aserciones.

Para comprobar SMTP local ejecutar desde la raíz del proyecto con los servicios de Docker activos y la base de pruebas aislada.

~~~sh
docker compose exec app php artisan test tests/Integration/MailpitTest.php
~~~

El caso registra una cuenta temporal en conecta_test, recibe el mensaje en Mailpit, verifica el enlace firmado, accede al perfil y retira el mensaje de prueba. La suite general cubre fallos simulados de transporte al registrar, reenviar y recuperar la contraseña.

En desarrollo, abrir http://localhost:8025 en el mismo navegador de la cuenta. Si el enlace caducó, entrar en http://localhost:8080/verificar-correo y solicitar un reenvío. El buzón local es compartido y debe seguir limitado al equipo de desarrollo. Para la publicación, configurar SMTP externo y comprobar la entrega en un destinatario autorizado.

## Entrega de aprendizaje y gamificación

En la rama feature/conecta-aprendizaje se retiró la preparación de Brevo y se conservó Mailpit. La migración de videos se aplicó en MySQL local. La suite completa pasó con 109 pruebas y 452 aserciones en 43,51 s. Pint aprobó los 12 archivos PHP de esta entrega. Los seis servicios locales estaban activos al cierre.

| Caso | Resultado observado |
|---|---|
| Completar tres lecciones, cruzar de unidad y repasar | Progreso y navegación correctos, tres eventos XP y dos insignias sin duplicación |
| Cola simulada sin procesar | Estado pendiente, consulta de XP aislada por usuario y confirmación tras registrar el evento |
| Edición de recursos | Se rechazó un dominio ajeno y se verificaron sustitución, ocultación y restauración del recurso |
| Participación en ranking | XP visibles en la semana actual y exclusión al retirar el consentimiento |
| Comprobación HTTP | Ranking y logros respondieron 200. Se corrigió un error de compilación de Blade en logros. Mascota y lecciones pidieron sesión. |
| YouTube | Ocho respuestas oEmbed correctas para nueve lecciones. Reproducción manual y subtítulos pendientes. |

Consulta el [guion actualizado](APRENDIZAJE.md) para repetir la demostración. La suite prueba respuestas del servidor. Queda pendiente comprobar en navegador la animación, la actualización automática de XP y las nuevas vistas con lectores de pantalla.

## Entrega para el equipo · Inicio en Windows

- Se ejecutó `.\iniciar.cmd` desde una exportación de Git en una carpeta con espacios y un proyecto de Compose aislado, sin archivos de entorno iniciales y con un volumen nuevo de MySQL. Se reutilizaron las imágenes y las dependencias PHP locales. La descarga inicial de imágenes y Composer quedó sin comprobar.
- Primer y segundo arranque con salida 0. Los seis servicios se mantuvieron activos. Conecta y Mailpit respondieron HTTP 200. Los dos archivos de entorno conservaron sus valores tras el segundo arranque.
- En esta copia se ejecutaron 116 pruebas con 524 comprobaciones en 89,73 segundos sobre la base aislada conecta_test. Todas pasaron. Se corrigieron el destino tras verificar la cuenta, las tres prácticas introductorias de LSEC, la protección de cambios del editor y los umbrales de progreso.

Consulta el [guion para presentar al docente](ENTREGA.md).
