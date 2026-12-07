#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Bind Apache dynamically to Railway / Render $PORT
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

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

# Clear stale cached config/views and optimize routes/views for production
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# Run database migrations safely
php artisan migrate --force

# Auto-seed demo users, shipments, ports, and countries if database is empty
php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (\App\Models\User::count() === 0) {
    exit(10);
}
" || php artisan db:seed --force

php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec apache2-foreground
