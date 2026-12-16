#!/bin/sh
set -eu

cd /var/www/html

php artisan config:clear

DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
case "$DB_FILE" in
    /*) ;;
    *) DB_FILE="/var/www/html/$DB_FILE" ;;
esac
mkdir -p "$(dirname "$DB_FILE")"
if [ ! -f "$DB_FILE" ]; then
    touch "$DB_FILE"
fi

chown www-data:www-data "$(dirname "$DB_FILE")" "$DB_FILE"
chmod 775 "$(dirname "$DB_FILE")"
chmod 664 "$DB_FILE"
chown -R www-data:www-data /var/www/html/database /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/database /var/www/html/storage /var/www/html/bootstrap/cache

mkdir -p /data/campaigns
chown -R www-data:www-data /data/campaigns
campaign_images_dir="/var/www/html/storage/app/public/campaigns"
if [ ! -e "$campaign_images_dir" ] && [ ! -L "$campaign_images_dir" ]; then
    ln -s /data/campaigns "$campaign_images_dir"
fi

php artisan migrate --force
php artisan db:seed --class=ConfiguredAccountsSeeder --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

port="${PORT:-8080}"
case "$port" in
    ''|*[!0-9]*) echo 'PORT must be a numeric TCP port.' >&2; exit 1 ;;
esac
printf 'Listen %s\n' "$port" > /etc/apache2/ports.conf
sed -i "s/\*:8080/*:${port}/" /etc/apache2/sites-available/000-default.conf
find /etc/apache2/mods-enabled -maxdepth 1 -type l -name 'mpm_*.load' -delete
find /etc/apache2/mods-enabled -maxdepth 1 -type l -name 'mpm_*.conf' -delete
a2enmod mpm_prefork rewrite headers
apache2ctl -t
exec "$@"
