#!/bin/bash
set -e

# Database dosyasını oluştur
mkdir -p /var/www/html/database
touch /var/www/html/database/database.sqlite
chmod 666 /var/www/html/database/database.sqlite

# Migration çalıştır
php artisan migrate --force

# PHP-FPM ve Nginx'i başlat
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf

