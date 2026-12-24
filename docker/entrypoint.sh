#!/bin/sh
set -e

# Render injects the port the service must listen on.
PORT="${PORT:-8080}"
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan storage:link >/dev/null 2>&1 || true

php artisan config:clear >/dev/null 2>&1 || true
php artisan route:clear >/dev/null 2>&1 || true
php artisan view:clear >/dev/null 2>&1 || true

echo "[entrypoint] running migrations"
php artisan migrate --force

echo "[entrypoint] seeding catalogue"
php artisan db:seed --force

php artisan config:cache
php artisan route:cache || echo "[entrypoint] route cache skipped"
php artisan view:cache || echo "[entrypoint] view cache skipped"

echo "[entrypoint] serving on port ${PORT}"
exec apache2-foreground
