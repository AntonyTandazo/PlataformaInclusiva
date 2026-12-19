# Tolerancia a fallos y recuperación

## Alcance

La demostración usa un solo servidor. Los reintentos ayudan ante interrupciones transitorias. La pérdida del servidor requiere restaurar la base, los archivos y la clave de aplicación desde una copia externa. No se ha probado una conmutación entre servidores.

| Síntoma | Protección actual | Intervención y comprobación |
|---|---|---|
| Doble envío o recarga | Transacción, bloqueo por usuario y clave única de progreso | Comprobar un progreso y un evento XP por alumno y lección. Varios intentos son válidos. |
| Fallo durante XP | La escritura del evento y el cambio en estadísticas se revierten juntos | Recuperar MySQL y revisar la tarea. AwardXpAction comprueba la fuente antes de acreditar. |
| Progreso sin XP | Cola en MySQL, hasta cuatro intentos por listener. Esperas de 10, 60 y 300 segundos | Revisar worker y tareas fallidas. Reintentar solo el identificador afectado. Comparar estadísticas con xp_events. |
| Falla el almacenamiento remoto | Se intenta el disco local | Revisar el registro y respaldar el archivo local. Para prácticas usar carga local de MP4 o WebM. |
| Ambos discos fallan | Se vuelve al formulario sin crear el registro | Comprobar espacio, permisos y conectividad. Repetir con el archivo original y verificar su reproducción. |
| Video ausente | Un curso despublicado o archivo inexistente devuelve 404 | Despublicar contenido afectado, restaurar el archivo o asociar uno revisado. Probar como visitante. |
| Ranking desactualizado | La página consulta los XP semanales al abrirse | Recargar y comprobar participación, semana y cola de XP. El scheduler actualiza las instantáneas cada 15 minutos. |
| Correo no llega | Mailpit captura mensajes en desarrollo | Revisar el puerto 8025 local. En producción revisar SMTP, remitente, DNS y URL pública. |
| Error 502 | El proceso PHP puede seguir arrancando | Revisar salud y logs. Si cambia la dirección interna de app, reiniciar el servidor web. |
| Base no disponible | Sin confirmación no se acredita progreso parcial | Recuperar MySQL antes de reenviar. Nunca borrar volúmenes para corregir una conexión. |

## Comandos locales

~~~sh
docker compose ps
docker compose logs --tail=80 app queue scheduler
docker compose exec app php artisan queue:failed
docker compose exec app php artisan queue:retry ID_DE_LA_TAREA
docker compose exec app php artisan gamification:generate-leaderboard
~~~

Revisar primero la causa y sustituir el identificador. No reintentar en masa. Las acciones de mascota no tienen la misma deduplicación que XP. Evitar compartir logs sin ocultar datos personales.

## Recuperación ante pérdida de datos

1. Antes de actualizar, tomar una copia consistente de MySQL y del directorio src/storage/app. Guardar por separado APP_KEY, secretos y versión del código. Cifrar y conservar fuera de la máquina.
2. Detener escrituras y workers. Restaurar en una instancia aislada con la misma versión de MySQL. Conservar la instancia anterior.
3. Comprobar usuarios, número de lecciones completadas, eventos XP, archivos y acceso a contenidos despublicados. Ejecutar la suite solo contra conecta_test en desarrollo.
4. Reactivar el servicio, comprobar la cola y documentar hora, causa, pérdida observada y corrección. Ensayar este procedimiento antes de la presentación. No se midieron tiempos de recuperación.

Las pruebas automáticas usan discos simulados y fallos inducidos en la aplicación. No incluyen una caída física del servidor ni una restauración real.
