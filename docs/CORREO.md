# Correo de Conecta con Brevo

## Antes de activar el envío

La instalación local mantiene [Mailpit](http://localhost:8025) de forma predeterminada. El modo Brevo entrega a direcciones reales, incluido Gmail. Envía pruebas solo a un buzón propio o autorizado. No necesitas proporcionar la contraseña de Gmail.

1. Crea la cuenta en Brevo y [verifica el remitente](https://help.brevo.com/hc/es/articles/208836149-Crear-un-remitente-nuevo-nombre-de-remitente-e-email-de-remitente). Comprueba que el servicio transaccional está activo. Si tienes dominio propio, autentícalo.
2. En SMTP y API, copia el identificador de acceso SMTP y [genera una clave SMTP](https://help.brevo.com/hc/es/articles/7959631848850-Crear-y-administrar-claves-SMTP). Usa una clave independiente por entorno.
3. Conserva las claves en los archivos privados de cada entorno. No las pegues en conversaciones, commits, capturas ni salidas de docker compose config. Para verificar sintaxis usa config --quiet.

## Desarrollo local

En la raíz copia brevo.env.example como brevo.env. El archivo privado está excluido de Git. Completa los siguientes campos.

| Archivo brevo.env | Archivo demo.env en AWS | Dato |
|---|---|---|
| BREVO_SMTP_LOGIN | MAIL_USERNAME | Identificador de acceso SMTP |
| BREVO_SMTP_KEY | MAIL_PASSWORD | Clave SMTP |
| BREVO_SENDER | MAIL_FROM_ADDRESS | Dirección verificada del remitente |

Ejecuta en la raíz del repositorio.

~~~sh
docker compose --env-file .env --env-file brevo.env -f docker-compose.yml -f compose.brevo.yaml config --quiet
docker compose --env-file .env --env-file brevo.env -f docker-compose.yml -f compose.brevo.yaml up -d
docker compose exec app php artisan config:clear
~~~

Usa ambos archivos al volver a levantar los servicios con Brevo. Para regresar a Mailpit ejecuta docker compose -f docker-compose.yml up -d. Si hay un error al cambiar de contenedor, revisa docker compose ps y reinicia nginx para renovar su conexión con PHP.

## Servidor de demostración

Usa un directorio limpio y el [procedimiento de despliegue](DESPLIEGUE.md). Copia demo.env.example a demo.env. Mantén MAIL_HOST=smtp-relay.brevo.com y MAIL_PORT=587. Completa las tres variables indicadas y el resto de parámetros del servidor. Ejecuta siempre Compose con --env-file demo.env para evitar que tome el puerto local 1025. Permite salida TCP 587, sin abrir ese puerto al público. El transporte exige STARTTLS.

## Prueba de aceptación pendiente

Registra una dirección propia de Gmail. Revisa la entrega en Brevo y el buzón de entrada, incluidas las carpetas de spam. Abre el enlace en el navegador con sesión iniciada. En desarrollo, localhost solo funciona en el equipo que ejecuta Conecta. Para el docente comprueba que el enlace utiliza el dominio HTTPS público. Prueba también la recuperación de contraseña. Si falla, revisa remitente, límites de la cuenta, fecha de caducidad de la clave y puerto. No compartas enlaces firmados.

El [plan gratuito](https://help.brevo.com/hc/en-us/articles/208580669-FAQs-What-are-the-limits-of-the-Free-plan) indica 300 envíos diarios compartidos. Verifica los límites vigentes antes de la presentación.
