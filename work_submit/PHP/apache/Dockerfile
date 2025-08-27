# image
FROM php:7.4-apache

RUN apt-get update && apt-get install -y \
    libonig-dev \
    libzip-dev \
    unzip \
    zip \
    && docker-php-ext-install pdo_mysql mysqli \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY apache/php.ini /usr/local/etc/php/