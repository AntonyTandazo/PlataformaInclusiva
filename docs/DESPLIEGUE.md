# Instalación de Conecta

## Desarrollo local con Docker Desktop

En Windows, inicia Docker Desktop y ejecuta `.\iniciar.cmd` desde la raíz. El [inicio rápido](../README.md) incluye los enlaces y el diagnóstico de errores.

### Instalación manual en Linux, macOS o Windows

Sobre una copia limpia del paquete, duplicar .env.example como .env en la raíz y sustituir ambas contraseñas por valores nuevos. Mantener el nombre de base distinto de conecta_test. Si el proyecto ya está instalado, conservar sus archivos de entorno y datos.

~~~sh
docker compose build app
docker compose up --wait --wait-timeout 600
docker compose ps
docker compose exec app php artisan test
~~~

Abrir http://localhost:8080 y el buzón local http://localhost:8025. Los tres puertos de desarrollo se limitan al propio equipo. El primer arranque descarga dependencias, migra y prepara contenido si no hay cursos. Evitar reinicializar volúmenes. La base de pruebas es exclusiva para PHPUnit.

## Demostración pública en un servidor Linux con Docker Compose

Usar el paquete de código en un directorio nuevo. Mantener documentos, .env locales, cuentas de ejemplo, bases y medios de desarrollo fuera del servidor. El archivo compose.demo.yaml define un proyecto separado con MySQL privado, PHP-FPM, cola, planificador y Caddy. Se necesita un dominio o subdominio, acceso a SMTP y un servidor con almacenamiento persistente.

1. En AWS revisar [Free Tier](https://aws.amazon.com/free/) y la elegibilidad de la cuenta y del tipo de instancia en la región. El plan gratuito para nuevos clientes ofrece hasta seis meses y hasta 200 USD en créditos, de los que 100 son iniciales. Comprobar saldo y vencimiento. No se garantiza coste cero. Evitar contratar recursos de pago sin calcular cómputo, disco, IPv4, tráfico y dominio. Si la universidad ofrece una VM con DNS, es la opción más sencilla.
2. Apuntar el DNS al servidor. Abrir TCP 80 y 443. Restringir SSH a la IP del administrador. No abrir MySQL, PHP-FPM ni Mailpit. Instalar Docker y el complemento Compose.
3. Copiar demo.env.example a demo.env con permisos 600. Definir DOMAIN sin protocolo, SMTP y remitente verificado. Generar dos contraseñas distintas con openssl rand -hex 32. Para APP_KEY escribir el prefijo base64: seguido del resultado de openssl rand -base64 32. Guardar una copia privada de la clave.
4. Ejecutar desde la raíz en el servidor, conservando el mismo archivo de entorno.

~~~sh
docker compose --env-file demo.env -f compose.demo.yaml config --quiet
docker compose --env-file demo.env -f compose.demo.yaml up -d --build
docker compose --env-file demo.env -f compose.demo.yaml ps
docker compose --env-file demo.env -f compose.demo.yaml exec app php artisan db:seed --force
~~~

El último paso inicializa el catálogo en una instalación vacía. En producción el seeder omite la cuenta de prueba. Caddy gestiona HTTPS. Comprobar /up, /, registro, correo y una lección en una ventana privada antes de enviar https://DOMINIO al docente.

## Primer editor

Registrar y verificar una cuenta propia. Desde la consola privada del servidor abrir Tinker con docker compose --env-file demo.env -f compose.demo.yaml exec app php artisan tinker. En desarrollo usar docker compose exec app php artisan tinker. Sustituir el correo por la cuenta verificada del responsable.

~~~php
$user = App\Models\User::where('email', 'editor@example.org')->whereNotNull('email_verified_at')->sole();
$user->role = App\Modules\Identity\Enums\Role::Editor;
$user->save();
~~~

Cerrar la consola y volver a entrar en la aplicación. No distribuir cuentas con permisos de edición.

## Operación

Respaldar MySQL, src/storage/app y las claves antes de actualizar. No ejecutar pruebas en producción. Revisar la guía de tolerancia a fallos. Al finalizar la exposición exportar datos necesarios y retirar los recursos de nube y discos que ya no se usen después de comprobar las copias. Detener contenedores por sí solo no cancela servicios de nube.
