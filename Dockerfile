# syntax=docker/dockerfile:1
FROM php:8.3-apache-bookworm AS base

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        gosu libicu-dev libonig-dev libsqlite3-dev libzip-dev unzip \
    && docker-php-ext-install -j"$(nproc)" bcmath intl mbstring pdo_sqlite zip opcache \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/mediasiku.ini

FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader
COPY . .
RUN mkdir -p bootstrap/cache storage/framework/cache/data \
        storage/framework/sessions storage/framework/views storage/logs \
    && composer dump-autoload --no-dev --optimize --no-scripts \
    && php artisan package:discover --ansi

FROM base AS app

ENV APP_NAME=Mediasiku \
    APP_ENV=local \
    APP_DEBUG=false \
    APP_URL=http://localhost:8080 \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/var/www/html/storage/app/database.sqlite \
    SESSION_DRIVER=file \
    SESSION_ENCRYPT=true \
    CACHE_STORE=file \
    QUEUE_CONNECTION=sync \
    MAIL_MAILER=log \
    LOG_CHANNEL=stderr

COPY --from=dependencies --chown=www-data:www-data /var/www/html /var/www/html
COPY docker/entrypoint.sh /usr/local/bin/mediasiku-entrypoint
RUN chmod 755 /usr/local/bin/mediasiku-entrypoint

EXPOSE 80
ENTRYPOINT ["mediasiku-entrypoint"]
CMD ["apache2-foreground"]
