#!/bin/sh
# Se ejecuta cada vez que Render enciende el sistema
set -e

# Render da la dirección pública y el puerto
export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"
export SERVER_NAME=":${PORT:-10000}"

# Aquí y no en el Dockerfile: dependen de los valores escritos en Render
php artisan config:cache
php artisan route:cache
# Crea o actualiza las tablas, los permisos y el primer administrador
php artisan migrate --force --seed --seeder=ProduccionSeeder

exec frankenphp run --config /etc/frankenphp/Caddyfile
