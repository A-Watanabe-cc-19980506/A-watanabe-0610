FROM --platform=$BUILDPLATFORM php:8.0-fpm

ENV TZ Asia/Tokyo

RUN apt-get update && \
	apt-get install -y git unzip libzip-dev libicu-dev libonig-dev curl && \
	docker-php-ext-install intl pdo_mysql zip bcmath && \
	apt-get clean && rm -rf /var/lib/apt/lists/*
		
COPY ./docker/app/php.ini /usr/local/etc/php/php.ini

COPY --from=composer:2.0 /usr/bin/composer /usr/bin/composer

# Node.jsをNodeSourceからインストール（より安定的）
RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash - && \
    apt-get install -y nodejs

WORKDIR /app