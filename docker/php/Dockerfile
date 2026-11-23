# Start from the official PHP 8.3 image that runs PHP-FPM, on Alpine Linux (very small)
FROM php:8.3-fpm-alpine

# Build-time variables with defaults; docker-compose passes your real IDs in
ARG UID=1000
ARG GID=1000

# Install tools and PHP extensions in one layer (fewer layers = smaller image)
RUN apk add --no-cache git unzip libzip-dev oniguruma-dev shadow \
    && docker-php-ext-install pdo_mysql mbstring zip bcmath opcache

# Copy the composer binary out of the official composer image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Give the container's PHP user (www-data) the same ID as you
RUN usermod -u ${UID} www-data && groupmod -g ${GID} www-data

# Composer needs a writable home folder for its cache
ENV COMPOSER_HOME=/tmp/composer

# Default folder for all commands run in this container
WORKDIR /var/www/html

# Run as www-data instead of root (safer, and files you create stay owned by you)
USER www-data
