FROM serversideup/php:8.4-fpm-nginx

# Trafiğin bağlanacağı portu 8080 (ServerSideUp varsayılanı) olarak ayarlıyoruz
EXPOSE 8080

# Gerekli kurulumlar (Node.js dahil)
USER root
RUN apt-get update && apt-get install -y sqlite3 libsqlite3-dev nodejs npm \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Eksik PHP uzantılarını kur (intl = Filament, gd = Excel/Görsel)
RUN install-php-extensions intl gd

# Dosyaları aktarıyoruz
USER www-data
COPY --chown=www-data:www-data . /var/www/html

# Composer ve NPM (Vite) kurulumları
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts
RUN npm install && npm run build

# Klasör ve veritabanı ayarları
RUN mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache/data bootstrap/cache
RUN touch database/database.sqlite
RUN chmod -R 775 storage database bootstrap/cache


# Storage link
RUN php artisan storage:link 2>/dev/null || true

# View cache
RUN php artisan view:cache 2>/dev/null || true

# Entrypoint script (container her başladığında migration kontrolü için)
USER root
RUN mv /var/www/html/docker-entrypoint.sh /etc/entrypoint.d/99-app-setup.sh
RUN chmod +x /etc/entrypoint.d/99-app-setup.sh

ENV AUTORUN_LARAVEL_MIGRATION=true
ENV AUTORUN_LARAVEL_STORAGE_LINK=true
ENV DB_CONNECTION=sqlite
ENV DB_DATABASE=/var/www/html/database/database.sqlite
