# syntax=docker/dockerfile:1.7
FROM php:8.4-fpm-bookworm

ARG USER_ID=1000
ARG GROUP_ID=1000
ARG INSTALL_XDEBUG=false

# System deps
RUN apt-get update && apt-get install -y --no-install-recommends \
    git curl unzip libpq-dev libicu-dev libonig-dev libzip-dev \
    libjpeg-dev libpng-dev libwebp-dev libfreetype6-dev \
    libxml2-dev libxslt1-dev libmagickwand-dev \
    && rm -rf /var/lib/apt/lists/*

# PHP extensions
RUN docker-php-ext-configure intl \
 && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
 && docker-php-ext-install -j$(nproc) \
    pdo pdo_pgsql intl gd exif zip bcmath opcache pcntl

# PECL extensions (redis, apcu, imagick, optional xdebug)
RUN pecl install redis apcu imagick \
 && docker-php-ext-enable redis apcu imagick

# Optional Xdebug for dev
RUN if [ "$INSTALL_XDEBUG" = "true" ]; then \
      pecl install xdebug && docker-php-ext-enable xdebug ; \
    fi

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Create non-root user to match host UID/GID
RUN groupadd -g ${GROUP_ID} app || true \
 && useradd -m -u ${USER_ID} -g ${GROUP_ID} -s /bin/bash app \
 && mkdir -p /app \
 && chown -R app:app /app

WORKDIR /app
USER app

# Opcache defaults optimized for dev (realpath cache helps Symfony)
# Additional PHP INI in mounted conf.d/app.ini