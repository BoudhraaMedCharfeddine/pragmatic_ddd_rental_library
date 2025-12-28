FROM php:8.4-fpm-alpine

# System deps
RUN apk add --no-cache \
    bash git unzip icu-dev oniguruma-dev postgresql-dev \
    $PHPIZE_DEPS

# PHP extensions
RUN docker-php-ext-install intl pdo pdo_pgsql opcache

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Create a non-root user
RUN addgroup -g 1000 app && adduser -G app -g app -s /bin/sh -D -u 1000 app
USER app

WORKDIR /app
