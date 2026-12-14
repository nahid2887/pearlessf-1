#!/bin/sh
set -e

cd /var/www/html

# Ensure writable Laravel directories
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/public/invoices storage/app/public/certificates storage/app/public/email_attachments bootstrap/cache
chmod -R 777 storage bootstrap/cache 2>/dev/null || true

# Install PHP dependencies if vendor is missing
if [ ! -f vendor/autoload.php ]; then
    echo "[Entrypoint] Installing Composer dependencies..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Create storage symlink if needed (remove Windows-style symlink first if broken)
if [ ! -e public/storage ]; then
    rm -f public/storage 2>/dev/null || true
    php artisan storage:link || true
fi

# Wait for Docker MySQL database to be ready
echo "[Entrypoint] Waiting for MySQL at ${DB_HOST:-db}:${DB_PORT:-3306}..."
until php -r "
try {
    new PDO('mysql:host=' . (getenv('DB_HOST') ?: 'db') . ';port=' . (getenv('DB_PORT') ?: '3306') . ';dbname=' . (getenv('DB_DATABASE') ?: 'pearless_docker'), getenv('DB_USERNAME') ?: 'pearless', getenv('DB_PASSWORD') ?: 'pearless_secret');
    exit(0);
} catch (Throwable \$e) {
    exit(1);
}
" 2>/dev/null; do
    sleep 2
done
echo "[Entrypoint] MySQL is ready!"

# Run migrations
echo "[Entrypoint] Running migrations..."
php artisan migrate --force

# Seed initial users & permissions once if database is fresh (no users yet)
USER_COUNT=$(php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo App\Models\User::count();
" 2>/dev/null || echo "0")

if [ "$USER_COUNT" = "0" ]; then
    echo "[Entrypoint] Fresh database detected. Running DatabaseSeeder..."
    php artisan db:seed --force || true
fi

php artisan optimize:clear || true

echo "[Entrypoint] Starting PHP-FPM..."
exec "$@"
