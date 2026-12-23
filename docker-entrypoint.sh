#!/bin/sh
set -eu

if [ "${RAILWAY_VOLUME_MOUNT_PATH:-}" != /data ]; then
    echo 'This service requires a volume mounted at /data.' >&2
    exit 1
fi

install -d -o www-data -g www-data -m 0750 /data /data/tenants \
    /data/storage /data/storage/app /data/storage/app/private /data/storage/app/public \
    /data/storage/framework /data/storage/framework/cache /data/storage/framework/cache/data \
    /data/storage/framework/sessions /data/storage/framework/views /data/storage/logs

touch "$DB_DATABASE"
chown www-data:www-data "$DB_DATABASE"
chmod 0640 "$DB_DATABASE"

cd /var/www/html
# Compiled views live on the persistent volume and can outlast a release.
runuser -u www-data -- php artisan view:clear
runuser -u www-data -- php artisan migrate --force
runuser -u www-data -- php artisan tenants:migrate --force
runuser -u www-data -- php artisan storage:link --force

if [ -n "${ADMIN_EMAIL:-}" ] || [ -n "${ADMIN_PASSWORD:-}" ]; then
    runuser -u www-data -- php artisan app:ensure-admin
fi
