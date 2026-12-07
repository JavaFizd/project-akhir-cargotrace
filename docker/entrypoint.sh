#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Bind Apache dynamically to Render's $PORT
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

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
