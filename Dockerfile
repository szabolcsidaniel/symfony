FROM php:8.4-apache

RUN apt-get update && apt-get install -y git libxml2-dev libicu-dev libzip-dev unzip && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install intl pdo_mysql opcache simplexml zip

RUN a2enmod rewrite

COPY --from=ghcr.io/symfony-cli/symfony-cli:latest /usr/local/bin/symfony /usr/bin/symfony
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
