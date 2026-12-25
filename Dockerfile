# syntax=docker/dockerfile:1

# ---------------------------------------------------------------------------
# Stage 1: install Composer dependencies
# ---------------------------------------------------------------------------
FROM composer:2 AS vendor
WORKDIR /var/www/html
COPY composer.json ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader \
    --ignore-platform-req=ext-intl

# ---------------------------------------------------------------------------
# Stage 2: PHP-FPM application runtime (also publishes Filament assets)
# ---------------------------------------------------------------------------
FROM php:8.3-fpm-alpine AS php

# Build-time placeholder key (overridden at runtime via docker-compose).
ENV APP_KEY=base64:buildplaceholder

RUN apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        postgresql-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        libzip-dev \
        icu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_pgsql pgsql intl gd zip bcmath exif opcache pcntl \
    && apk del .build-deps \
    && apk add --no-cache tzdata libpq libpng libjpeg-turbo freetype libzip icu-libs

WORKDIR /var/www/html

COPY . .
COPY --from=vendor /var/www/html/vendor vendor/

COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-meatlife.ini
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh

# Publish Filament's compiled assets into public/ (so nginx can serve them),
# and make runtime directories writable by php-fpm.
RUN mkdir -p storage/app/public storage/app/private \
        storage/framework/sessions storage/framework/views storage/framework/cache \
        storage/logs bootstrap/cache \
    && php artisan package:discover --ansi \
    && php artisan filament:assets --ansi \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

# ---------------------------------------------------------------------------
# Stage 3: nginx web server (serves public/ and proxies PHP to the app)
# ---------------------------------------------------------------------------
FROM nginx:1.27-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=php /var/www/html/public /var/www/html/public
EXPOSE 80
