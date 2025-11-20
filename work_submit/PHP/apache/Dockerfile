# image
FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libonig-dev \
    && docker-php-ext-install pdo_mysql mysqli \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf

COPY apache/php.ini /usr/local/etc/php/
CMD ["apache2-foreground"]