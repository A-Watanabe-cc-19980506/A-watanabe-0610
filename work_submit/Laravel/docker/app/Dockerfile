FROM php:8.1-fpm

ENV TZ Asia/Tokyo
ENV COMPOSER_ALLOW_SUPERUSER=1
ENV COMPOSER_MEMORY_LIMIT=-1

RUN apt-get update && \
    apt-get install -y \
      git unzip libzip-dev libicu-dev libonig-dev build-essential curl && \
    docker-php-ext-install intl pdo_mysql zip bcmath && \
    rm -rf /var/lib/apt/lists/*
		
COPY --from=composer:2.5 /usr/bin/composer /usr/bin/composer

COPY ./docker/app/php.ini /usr/local/etc/php/php.ini


WORKDIR /app

COPY src/composer.json src/composer.lock ./

RUN php -d error_reporting=E_ALL^E_DEPRECATED \
      $(which composer) install --no-dev --optimize-autoloader --no-scripts

COPY . .

COPY src/ ./

RUN php artisan package:discover --ansi

RUN curl -L https://raw.githubusercontent.com/tj/n/master/bin/n -o n.sh && \
    bash n.sh 14.15.3 && \
    rm n.sh && \
    ln -sf /usr/local/n/versions/node/14.15.3/bin/node  /usr/local/bin/node && \
    ln -sf /usr/local/n/versions/node/14.15.3/bin/npm   /usr/local/bin/npm

CMD ["php-fpm"]