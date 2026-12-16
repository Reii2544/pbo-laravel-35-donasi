FROM php:8.5-apache-bookworm AS php-base

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libicu-dev libonig-dev libsqlite3-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libxml2-dev libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" bcmath gd intl mbstring pdo_sqlite xml zip \
    && rm -rf /var/lib/apt/lists/*
# mod_php requires prefork; remove every enabled MPM before selecting it explicitly.
RUN find /etc/apache2/mods-enabled -maxdepth 1 -type l -name 'mpm_*.load' -delete \
    && find /etc/apache2/mods-enabled -maxdepth 1 -type l -name 'mpm_*.conf' -delete \
    && a2enmod mpm_prefork rewrite headers \
    && test "$(apache2ctl -M 2>/dev/null | grep -c 'mpm_.*_module')" -eq 1 \
    && apache2ctl -t

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

FROM php-base AS build
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts
COPY . .
RUN composer dump-autoload --no-dev --optimize --no-scripts
RUN rm -f bootstrap/cache/packages.php bootstrap/cache/services.php \
    && php artisan package:discover --ansi

FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

FROM php-base AS production
ENV APP_ENV=production APP_DEBUG=false PORT=8080
COPY --from=build --chown=www-data:www-data /var/www/html /var/www/html
COPY --from=assets --chown=www-data:www-data /app/public/build /var/www/html/public/build
RUN rm -f /var/www/html/public/storage \
    && ln -s ../storage/app/public /var/www/html/public/storage
COPY --chown=root:root entrypoint.sh /usr/local/bin/entrypoint
COPY --chown=root:root docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
RUN chmod 0755 /usr/local/bin/entrypoint \
    && mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data database storage bootstrap/cache
EXPOSE 8080
ENTRYPOINT ["/usr/local/bin/entrypoint"]
CMD ["apache2-foreground"]
