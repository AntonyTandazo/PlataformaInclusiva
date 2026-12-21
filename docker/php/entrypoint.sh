#!/bin/sh
set -e
cd /var/www/html

if [ "$RUN_SETUP" = "true" ]; then
  rm -f /tmp/ready
  if [ -f artisan ]; then
    [ -f vendor/autoload.php ] || composer install --no-interaction --prefer-dist
    [ -f .env ] || cp .env.example .env
    grep -q '^APP_KEY=base64' .env || php artisan key:generate --force
    php artisan migrate --force
    if [ "$APP_ENV" = local ]; then php artisan db:seed --force; fi
    [ -L public/storage ] || php artisan storage:link
    chmod -R ug+rwX storage bootstrap/cache  # solo desarrollo
  else
    echo "No existe el proyecto Laravel en src/" >&2
    exit 1
  fi
  touch /tmp/ready
fi

exec "$@"
