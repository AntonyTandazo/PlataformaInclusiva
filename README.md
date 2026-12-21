# Conecta

Plataforma universitaria para practicar **Braille, Lengua de Señas Ecuatoriana (LSEC) y comunicación inclusiva**. El temario es público. Cada estudiante verifica su correo para resolver ejercicios, guardar su avance y obtener recompensas.

[Guía de entrega](docs/ENTREGA.md) · [Ejercicios y recompensas](docs/APRENDIZAJE.md) · [Diagramas y archivos del equipo](docs/README.md) · [Recuperación ante fallos](docs/TOLERANCIA.md)

## Inicio rápido en Windows

Abre Docker Desktop con contenedores Linux y espera a que el motor esté activo. Usa una terminal PowerShell en la carpeta que contiene `docker-compose.yml`. Necesitas Docker Compose con soporte para `up --wait`, Windows PowerShell y `curl.exe`. PHP, Composer y MySQL se ejecutan dentro de Docker.

**Si ya tienes el código actualizado**, ejecuta un solo comando.

```powershell
.\iniciar.cmd
```

**Si aún no tienes el proyecto**, instala Git y descarga la rama de la entrega una sola vez. Usa una carpeta nueva.

```powershell
git clone --branch feature/conecta-aprendizaje https://github.com/AntonyTandazo/PlataformaInclusiva.git
cd PlataformaInclusiva
.\iniciar.cmd
```

Cuando se integre la entrega en `develop`, también puedes clonar esa rama. Si descargaste un ZIP, extráelo antes de abrir la terminal.

El primer inicio necesita conexión a Internet para obtener las imágenes y las dependencias. Puede tardar varios minutos. El comando genera dos contraseñas distintas en `.env` si falta el archivo, reutiliza la imagen local o la construye si falta, levanta seis servicios y comprueba ambas páginas antes de mostrar sus direcciones. Conserva los archivos de entorno existentes.

| Servicio | Enlace local | Para qué sirve |
| --- | --- | --- |
| Conecta | [Abrir la plataforma](http://localhost:8080/) | Consultar cursos, crear la cuenta y practicar |
| Mailpit | [Abrir el buzón de prueba](http://localhost:8025/) | Buscar el mensaje de verificación del correo que registraste |

Cada integrante accede a su propia instalación. Los datos de una computadora no aparecen en las demás. Mailpit captura el correo localmente. Usa una dirección de prueba, por ejemplo `estudiante@example.test`, y abre su enlace de verificación en el mismo navegador.

Para detener los servicios y conservar el progreso, ejecuta `docker compose down`. Para volver a entrar, usa `.\iniciar.cmd`. Evita `down -v` porque elimina el volumen de datos.

## Diagnóstico rápido

| Síntoma | Qué hacer |
| --- | --- |
| Docker no responde | Abre Docker Desktop. Comprueba que `docker info` termina correctamente. |
| Puerto ocupado | Revisa `docker ps` y comprueba los puertos 8080, 8025 y 3306. Usa una sola copia del proyecto a la vez. |
| El inicio se interrumpe | Consulta `docker compose ps -a` y `docker compose logs --tail 50 app db`. Revisa la conexión a Internet y vuelve a ejecutar el comando. |
| MySQL rechaza la contraseña | Recupera el archivo `.env` con el que se creó el volumen. Cambiar el archivo no cambia la contraseña almacenada en MySQL. |

No compartas archivos `.env`, contraseñas, claves, enlaces de verificación ni registros que los contengan. Para Linux, macOS, la instalación manual o un servidor público, consulta [Instalación y despliegue](docs/DESPLIEGUE.md).

## Desarrollo

| Comando | Uso |
| --- | --- |
| `docker compose ps` | Consultar el estado de los seis servicios |
| `docker compose logs -f app queue` | Seguir el inicio y las recompensas pendientes |
| `docker compose exec -T app php artisan test` | Ejecutar pruebas sobre la base aislada `conecta_test` |
| `docker compose exec -T app ./vendor/bin/pint --test` | Comprobar el formato de PHP |
| `docker compose build app` | Reconstruir la imagen si cambió el Dockerfile |

En un volumen antiguo sin base de pruebas, ejecuta una vez `docker compose exec -T db sh /docker-entrypoint-initdb.d/01-test-database.sh`.

### Estructura

| Ruta | Contenido |
| --- | --- |
| [src/app/Modules](src/app/Modules) | Identidad, aprendizaje y recompensas |
| [src/resources/views](src/resources/views) | Vistas Blade del campus, perfil y ejercicios |
| [src/tests](src/tests) | Pruebas automatizadas |
| [docker](docker) | PHP, Nginx e inicialización de MySQL |
| [docs](docs/README.md) | Evidencias académicas, diagramas y operación |

## Versiones mínimas obligatorias

| Tecnología | Versión mínima | ¿Dónde se verifica? |
|---|---|---|
| PHP | **8.5.12** o posterior de la serie 8.5 | Dockerfile + `php -v` |
| MySQL | **9.7** (>= 9.7.4) | `docker-compose.yml` + `mysql --version` |
| Laravel | **13.x** | `composer.json` |

> Antes de cada sprint, el equipo ejecuta `make check-versions` (o los comandos equivalente de Docker Compose) para confirmar que las versiones cumplen el mínimo de seguridad.

---

## Reglas del equipo

1. **Nunca subir `.env` ni contraseñas a Git.**
2. Todo cambio en `docker/` o `docker-compose.yml` pasa por revisión del equipo porque afecta a todos.
3. Los seeders deben ser idempotentes.
4. Commits pequeños con mensajes tipo *Conventional Commits* (`feat:`, `fix:`, `docs:`, etc.).
5. No agregar dependencias de Composer ni npm sin aprobación del equipo.
6. Cada funcionalidad crítica lleva pruebas. Ejecutar `php artisan test` antes de dar una tarea por terminada.
