#!/usr/bin/env bash
set -e

export PATH=$PATH:/usr/local/bin:/usr/bin:/bin:/usr/local/sbin:/usr/sbin
export NODE_OPTIONS="--max-old-space-size=1536"

# Load NVM jika ada
if [ -d "$HOME/.nvm" ]; then
    export NVM_DIR="$HOME/.nvm"
    [ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"
fi

APP_DIR="/var/www/waris.in"
cd "$APP_DIR"

echo "🚀 [1/6] Mengambil kode terbaru dari Git main..."
git config --global --add safe.directory "$APP_DIR" 2>/dev/null || true
git fetch origin main
git reset --hard origin/main

echo "📦 [2/6] Memperbarui Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-req=php+

echo "🗄️  [3/6] Menjalankan migrasi database..."
php artisan migrate --force

echo "⚙️  [4/6] Membangun aset Vite frontend..."
if [ -f package.json ]; then
    npm install --prefer-offline --no-audit
    npm run build
fi

echo "⚡ [5/6] Mengoptimalkan cache Laravel..."
php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "🔒 [6/6] Menyelaraskan permission storage & reload services..."
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R $USER:www-data storage bootstrap/cache 2>/dev/null || sudo chown -R $USER:nginx storage bootstrap/cache
sudo systemctl reload php8.3-fpm 2>/dev/null || sudo systemctl reload php-fpm 2>/dev/null || sudo systemctl restart php8.3-fpm 2>/dev/null || sudo systemctl restart php-fpm
sudo systemctl reload nginx 2>/dev/null || sudo systemctl restart nginx
sudo systemctl restart waris-worker 2>/dev/null || true

echo "🎉 [DONE] Deployment Sukses! https://waris.in"
