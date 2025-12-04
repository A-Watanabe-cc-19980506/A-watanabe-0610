# image
FROM php:8.2.29-apache

RUN apt-get update && apt-get install -y \
    libonig-dev \
    && docker-php-ext-install pdo_mysql mysqli

COPY apache/php.ini /usr/local/etc/php/