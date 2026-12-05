
# Stage 1: PHP runtime
FROM php:8.3-fpm AS php-base

RUN apt-get update && apt-get install -y --no-install-recommends \
    libicu-dev \
    libzip-dev \
    libonig-dev \
    && docker-php-ext-install \
        bcmath \
        intl \
        mbstring \
        opcache \
        pdo_mysql \
        zip \
    && rm -rf /var/lib/apt/lists/*

COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /var/www/html


# Stage 2: Install Laravel dependencies
FROM php-base AS vendor-build

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./

RUN COMPOSER_CURL_TIMEOUT=120 composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

COPY . .

RUN composer dump-autoload --no-dev --optimize

# Stage 3: Build frontend assets
FROM vendor-build AS frontend-build

COPY --from=node:22-bookworm-slim /usr/local/ /usr/local/

RUN npm ci && npm run build


# Stage 4: Final PHP application image
FROM php-base AS app

COPY . .

COPY --from=vendor-build \
    /var/www/html/vendor \
    /var/www/html/vendor

COPY --from=frontend-build \
    /var/www/html/public/build \
    /var/www/html/public/build

RUN chown -R www-data:www-data storage bootstrap/cache


# Stage 5: Final Nginx image
FROM nginx:alpine AS web

COPY --from=app /var/www/html/public /var/www/html/public

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

