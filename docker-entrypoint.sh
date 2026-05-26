#!/bin/bash
set -e

# Veritabanı dosyasını oluştur
mkdir -p /var/www/html/database
touch /var/www/html/database/database.sqlite
chmod 777 /var/www/html/database/database.sqlite

# Migration çalıştır
php artisan migrate --force

# Original entrypoint'i çalıştır
exec /init "$@"

