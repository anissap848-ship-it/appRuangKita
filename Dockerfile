# Stage 1: Base PHP
FROM serversideup/php:8.3-fpm-alpine AS base
WORKDIR /var/www/html
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Stage 2: Test (untuk Jenkins)
FROM base AS test
COPY composer.json composer.lock ./
RUN composer install --prefer-dist --no-scripts
COPY . .
# Ganti perintah chown menjadi chmod
RUN chmod -R 777 storage bootstrap/cache
CMD ["php", "artisan", "test"]

# Stage 3: Final (Production)
FROM base AS final
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --prefer-dist
COPY . .
RUN composer dump-autoload --optimize \
    && chmod -R 777 storage bootstrap/cache
EXPOSE 9000
CMD ["php-fpm"]
