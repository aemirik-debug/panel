FROM node:22-bookworm-slim AS node
FROM serversideup/php:8.4-fpm-nginx

USER root
COPY docker/moonpik-favicon.conf /etc/nginx/server-opts.d/moonpik-favicon.conf
COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/lib/node_modules/npm /usr/local/lib/node_modules/npm
RUN ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && install-php-extensions intl gd zip pdo_sqlite

USER www-data
COPY --chown=www-data:www-data . /var/www/html
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts \
    && npm ci \
    && npm run build \
    && php artisan filament:assets

USER root
RUN mv /var/www/html/docker-entrypoint.sh /etc/entrypoint.d/99-app-setup.sh \
    && chmod +x /etc/entrypoint.d/99-app-setup.sh

EXPOSE 8080
ENV APP_ENV=production APP_DEBUG=false DB_CONNECTION=sqlite \
    DB_DATABASE=/data/database.sqlite TENANT_DATABASE_PATH=/data/tenants \
    LARAVEL_STORAGE_PATH=/data/storage CACHE_STORE=file \
    SESSION_DRIVER=file SESSION_SECURE_COOKIE=true
