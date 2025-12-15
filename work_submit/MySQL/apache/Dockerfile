# image
FROM php:7.4.8-apache

RUN sed -i 's|deb.debian.org|archive.debian.org|g' /etc/apt/sources.list \
 && sed -i 's|security.debian.org|archive.debian.org|g' /etc/apt/sources.list \
 && sed -i 's|buster/updates|buster|g' /etc/apt/sources.list \
 && sed -i '/debian-security/d' /etc/apt/sources.list

RUN apt-get update && apt-get install -y \
    libonig-dev \
    && docker-php-ext-install pdo_mysql mysqli

COPY apache/php.ini /usr/local/etc/php/