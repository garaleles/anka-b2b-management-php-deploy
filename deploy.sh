#!/bin/bash

# Anka B2B Management - Production Deployment Script
# Bu script hosting üzerinde çalıştırılmalıdır

echo "=== Anka B2B Management Production Deployment ==="
echo "Domain: https://ankamusluk.com"
echo "Starting deployment..."

# 1. Composer dependencies (production)
echo "📦 Installing composer dependencies..."
composer install --no-dev --optimize-autoloader

# 2. Clear all caches
echo "🧹 Clearing application caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# 3. Run database migrations
echo "🗄️ Running database migrations..."
php artisan migrate --force

# 4. Seed admin user if needed
echo "👤 Creating admin user..."
php artisan db:seed --class=AdminSeeder --force

# 5. Create application key if needed
echo "🔐 Checking application key..."
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# 6. Create symbolic link for storage
echo "🔗 Creating storage link..."
php artisan storage:link

# 7. Cache configurations for production
echo "⚡ Caching configurations..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 8. Set proper permissions
echo "🔒 Setting file permissions..."
chmod -R 775 storage bootstrap/cache
chmod -R 755 public

# 9. Clear and cache again to make sure everything works
echo "🔄 Final cache optimization..."
php artisan optimize

echo "✅ Deployment completed successfully!"
echo ""
echo "=== POST-DEPLOYMENT CHECKLIST ==="
echo "□ 1. Verify .env settings"
echo "□ 2. Test database connection"
echo "□ 3. Configure mail settings via admin panel"
echo "□ 4. Upload company logo and configure company info"
echo "□ 5. Test authentication flow"
echo "□ 6. Test checkout process"
echo "□ 7. Configure SSL certificate"
echo "□ 8. Setup automated backups"
echo ""
echo "🚀 Application should be ready at: https://ankamusluk.com"
