FROM serversideup/php:8.4-fpm-nginx

EXPOSE 8080

USER root
RUN apt-get update && apt-get install -y sqlite3 libsqlite3-dev nodejs npm \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN install-php-extensions intl gd

USER www-data
COPY --chown=www-data:www-data . /var/www/html

RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts
RUN npm install && npm run build

RUN mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache/data bootstrap/cache
RUN chmod -R 775 storage database bootstrap/cache

RUN php artisan storage:link 2>/dev/null || true
RUN php artisan view:cache 2>/dev/null || true

USER root
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

USER www-data

ENV DB_DATABASE=/var/www/html/database/database.sqlite
ENV DB_CONNECTION=sqlite

ENTRYPOINT ["/entrypoint.sh"]

