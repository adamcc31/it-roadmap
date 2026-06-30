#!/bin/bash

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
DB_READY=false
for i in $(seq 1 30); do
    if php artisan db:show > /dev/null 2>&1; then
        DB_READY=true
        break
    fi
    echo "  Attempt $i/30 - waiting 2s..."
    sleep 2
done

if [ "$DB_READY" = false ]; then
    echo "❌ Database connection failed after 30 attempts"
    exit 1
fi
echo "✅ Database is ready!"

# Run migrations
echo "🗄️  Running migrations..."
php artisan migrate --force || true

# Install NPM dependencies and build if node_modules doesn't exist
if [ ! -d "node_modules" ]; then
    echo "📦 Installing NPM dependencies..."
    npm install
    npm run build
fi

# Create storage link
php artisan storage:link 2>/dev/null || true

# Set permissions
chmod -R 777 storage bootstrap/cache 2>/dev/null || true

echo "🎉 Exata Roadmap is ready at http://localhost:1337"

# Start the Laravel development server
exec php artisan serve --host=0.0.0.0 --port=8000
