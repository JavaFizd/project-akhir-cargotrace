#!/usr/bin/env bash

PORT="${PORT:-8080}"
echo "[FizdTrack] Booting container on PORT=${PORT} (plus 8080 & 10000)..."

# Bind Apache to Railway/Render $PORT as well as 8080 and 10000 simultaneously
{
    echo "Listen 8080"
    echo "Listen 10000"
    if [ "${PORT}" != "8080" ] && [ "${PORT}" != "10000" ]; then
        echo "Listen ${PORT}"
    fi
} > /etc/apache2/ports.conf

VHOST_PORTS="*:8080 *:10000"
if [ "${PORT}" != "8080" ] && [ "${PORT}" != "10000" ]; then
    VHOST_PORTS="${VHOST_PORTS} *:${PORT}"
fi
sed -ri "s/<VirtualHost [^>]+>/<VirtualHost ${VHOST_PORTS}>/g" /etc/apache2/sites-available/000-default.conf

# Sensible production defaults so minimal env setup is required
export APP_NAME="${APP_NAME:-FizdTrack}"
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export SESSION_DRIVER="${SESSION_DRIVER:-cookie}"
export CACHE_STORE="${CACHE_STORE:-file}"
export QUEUE_CONNECTION="${QUEUE_CONNECTION:-sync}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"

# Auto-generate APP_KEY if not provided in hosting dashboard
if [ -z "${APP_KEY}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

# Auto-detect Railway MySQL / PostgreSQL variables if DB_HOST is not explicitly set
if [ -n "${MYSQL_URL}" ] && [ -z "${DB_HOST}" ]; then
    export DB_CONNECTION="mysql"
    export DB_URL="${MYSQL_URL}"
elif [ -n "${MYSQLHOST}" ] && [ -z "${DB_HOST}" ]; then
    export DB_CONNECTION="mysql"
    export DB_HOST="${MYSQLHOST}"
    export DB_PORT="${MYSQLPORT:-3306}"
    export DB_DATABASE="${MYSQLDATABASE:-railway}"
    export DB_USERNAME="${MYSQLUSER:-root}"
    export DB_PASSWORD="${MYSQLPASSWORD:-}"
elif [ -n "${DATABASE_URL}" ] && [ -z "${DB_HOST}" ]; then
    export DB_CONNECTION="${DB_CONNECTION:-pgsql}"
    export DB_URL="${DATABASE_URL}"
fi

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

echo "[FizdTrack] Clearing old caches..."
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

echo "[FizdTrack] Running migrations..."
php artisan migrate --force || echo "[FizdTrack] Migration warning (continuing)"

echo "[FizdTrack] Checking database seed..."
USER_COUNT=$(php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo \App\Models\User::count();
" 2>/dev/null || echo "0")

if [ "${USER_COUNT}" = "0" ]; then
    echo "[FizdTrack] Seeding initial demo data..."
    php artisan db:seed --force || echo "[FizdTrack] Seed warning (continuing)"
else
    echo "[FizdTrack] Database already has ${USER_COUNT} users, skipping seed."
fi

echo "[FizdTrack] Caching config and views..."
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

chown -R www-data:www-data storage bootstrap/cache

echo "[FizdTrack] Starting Apache on port ${PORT}..."
exec apache2-foreground
