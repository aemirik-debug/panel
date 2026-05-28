#!/bin/sh
set -e

echo "🚀 Uygulama kurulumu başlıyor..."

# Eğer Railway'de kalıcı Volume kullanılıyorsa, izinleri garantiye alalım
if [ -d "/var/www/html/database" ]; then
    echo "Veritabanı dizini izinleri ayarlanıyor..."
    chown -R www-data:www-data /var/www/html/database || true
    touch /var/www/html/database/database.sqlite || true
    chown www-data:www-data /var/www/html/database/database.sqlite || true
    chmod 775 /var/www/html/database || true
    chmod 664 /var/www/html/database/database.sqlite || true
fi

echo "Veritabanı göçleri (migrations) başlatılıyor..."
php /var/www/html/artisan app:fix-missing-tables || true
php /var/www/html/artisan migrate --force

echo "Varsayılan veriler (seeder) ekleniyor..."
php /var/www/html/artisan db:seed --force || true

echo "Depolama bağlantısı (storage:link) oluşturuluyor..."
php /var/www/html/artisan storage:link || true

echo "Görünüm önbelleği oluşturuluyor..."
php /var/www/html/artisan view:cache || true

echo "Dosya izinleri ayarlanıyor..."
chown -R www-data:www-data /var/www/html/database || true
chown -R www-data:www-data /var/www/html/storage || true
chown -R www-data:www-data /var/www/html/bootstrap/cache || true

echo "✅ Uygulama kurulumu başarıyla tamamlandı!"
