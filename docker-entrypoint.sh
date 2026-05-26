#!/bin/sh
set -e

echo "🚀 Uygulama kurulumu başlıyor..."

# Migration (AUTORUN_LARAVEL_MIGRATION zaten yapıyor ama garanti olsun)
php /var/www/html/artisan migrate --force 2>/dev/null || true

# Seed çalıştır (admin kullanıcı oluştur)
php /var/www/html/artisan db:seed --force 2>/dev/null || true

# Storage link oluştur
php /var/www/html/artisan storage:link 2>/dev/null || true

# View cache
php /var/www/html/artisan view:cache 2>/dev/null || true

# NOT: route:cache kullanılamaz (closure route'lar var)
# NOT: config:cache multi-tenant yapıda dikkatli kullanılmalı

echo "✅ Uygulama kurulumu tamamlandı!"
