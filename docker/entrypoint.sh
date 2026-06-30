#!/bin/bash
set -e

echo "🚀 Starting Exata Roadmap..."

# Install PHP dependencies if vendor doesn't exist
if [ ! -d "vendor" ]; then
    echo "📦 Installing Composer dependencies..."
    composer install --no-interaction --optimize-autoloader
fi

# Generate app key if not set
php artisan key:generate --force 2>/dev/null || true

# Wait for database to be ready
echo "⏳ Waiting for database..."
until php artisan migrate:status > /dev/null 2>&1; do
    sleep 2
done
echo "✅ Database is ready!"

# Run migrations
echo "🗄️  Running migrations..."
php artisan migrate --force

# Install NPM dependencies and build if node_modules doesn't exist
if [ ! -d "node_modules" ]; then
    echo "📦 Installing NPM dependencies..."
    npm install
    npm run build
fi

# Create storage link
php artisan storage:link 2>/dev/null || true

# Cache config and routes for performance
php artisan config:cache 2>/dev/null || true
php artisan route:cache 2>/dev/null || true
php artisan view:cache 2>/dev/null || true

# Set permissions
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

echo "🎉 Exata Roadmap is ready at http://localhost:1337"

# Start the Laravel development server
exec php artisan serve --host=0.0.0.0 --port=8000