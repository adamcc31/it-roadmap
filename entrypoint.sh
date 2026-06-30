#!/bin/bash
set -e

echo "🚀 Starting Exata Roadmap..."

# Ensure storage and bootstrap/cache directories exist (named volumes start empty)
mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Dependencies are already installed at build time (vendor/ and node_modules/ via Dockerfile)
# No need for composer install or npm install at runtime

# Generate app key if not set
if [ -z "$APP_KEY" ]; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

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
php artisan migrate --force

# Ensure admin user exists
php artisan tinker --execute="
if (!\App\Models\User::where('email','admin@exata.com')->exists()) {
    \$u = \App\Models\User::create(['name'=>'Admin','email'=>'admin@exata.com','password'=>bcrypt('123exata@'),'role'=>'admin','email_verified_at'=>now()]);
    echo 'Admin user created: ' . \$u->email;
} else {
    echo 'Admin user already exists';
}
" 2>/dev/null || true

# Create storage link
php artisan storage:link 2>/dev/null || true

# Cache config, routes, and views for production performance
echo "⚡ Caching for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

echo "🎉 Exata Roadmap is ready at http://localhost:1337"

# Start the Laravel development server
exec php artisan serve --host=0.0.0.0 --port=8000