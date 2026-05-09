ARG PHP_TAG=8.4-apache
ARG COMPOSER_TAG=2.8

FROM composer:${COMPOSER_TAG} AS composer
FROM php:${PHP_TAG}

RUN a2enmod rewrite && \
    apt-get update && \
    apt-get install -y --no-install-recommends unzip libicu-dev libzip-dev sudo git && \
    rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install intl pdo pdo_mysql zip && \
    pecl install xdebug && \
    docker-php-ext-enable xdebug

COPY ./000-default.conf /etc/apache2/sites-available/000-default.conf
COPY --from=composer /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/webroot
