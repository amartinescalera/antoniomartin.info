9. WP-CLI
   He añadido WP-CLI porque nos permitirá automatizar muchas tareas sin acceder al panel de administración.

Por ejemplo, una vez instalado WordPress:
docker compose run --rm wp-cli core version


Listar las plantillas:
docker compose run --rm wp-cli theme list


Listar los plugins:
docker compose run --rm wp-cli plugin list

Exportar la base de datos:
docker compose run --rm wp-cli \
db export /backups/wordpress.sql

11. Comandos útiles
    Operación	Comando
    Arrancar	docker compose up -d
    Detener	docker compose stop
    Reiniciar	docker compose restart
    Ver servicios	docker compose ps
    Ver logs	docker compose logs -f
    Logs de WordPress	docker compose logs -f wordpress
    Acceder al contenedor	docker compose exec wordpress bash
    Eliminar contenedores	docker compose down
    Eliminar todo, incluidos los datos	docker compose down -v
    docker compose run --rm wp-cli theme activate antoniomartin