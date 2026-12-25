#!/bin/sh
set -e

cd /var/www/html

if [ -z "${APP_KEY:-}" ] || [ "${APP_KEY}" = "base64:buildplaceholder" ]; then
    echo "ERROR: APP_KEY is not configured." >&2
    echo "Run ./deploy.sh on the host to generate .env (with APP_KEY), then start the stack." >&2
    exit 1
fi

mkdir -p \
    storage/app/public \
    storage/app/private \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

echo "Waiting for the database to be ready..."
i=0
until php -r 'try { new PDO("pgsql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT").";dbname=".getenv("DB_DATABASE"), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); } catch (Throwable $e) { exit(1); }' 2>/dev/null; do
    i=$((i + 1))
    if [ "$i" -ge 30 ]; then
        echo "Database did not become ready within 60 seconds." >&2
        exit 1
    fi
    sleep 2
done

php artisan package:discover --ansi || true
php artisan storage:link || true

# Only the main app container runs migrations and seeders. The scheduler
# container sets RUN_MIGRATIONS=false so it does not race the app on boot.
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
    php artisan db:seed --force

    if [ "${SEED_DEMO:-false}" = "true" ]; then
        php artisan db:seed --class='Database\Seeders\DemoDataSeeder' --force || true
    fi
fi

exec "$@"
