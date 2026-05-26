#!/bin/bash
set -e

# Database dosyasını oluştur
mkdir -p /var/www/html/database
touch /var/www/html/database/database.sqlite
chmod 666 /var/www/html/database/database.sqlite

# Migration çalıştır
php artisan migrate --force

# Original init'i çalıştır
exec /init "$@"

