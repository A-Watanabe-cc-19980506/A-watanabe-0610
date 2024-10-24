FROM php:8.0-fpm

ENV TZ Asia/Tokyo

RUN apt-get update && \
    apt-get install -y git unzip libzip-dev libicu-dev libonig-dev && \
    docker-php-ext-install intl pdo_mysql zip bcmath

# php.ini をコピー
COPY ./docker/app/php.ini /usr/local/etc/php/php.ini

# Composer のインストール
COPY --from=composer:2.0 /usr/bin/composer /usr/bin/composer

# Node.js のインストール
RUN apt-get install -y nodejs npm && npm install n -g && n 14.15.3

WORKDIR /app

