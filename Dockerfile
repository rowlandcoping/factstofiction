FROM php:8.3-apache AS base

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Enable mysqli extension (you'll need this too)
RUN docker-php-ext-install mysqli

FROM base AS dev
COPY php.ini.dev /usr/local/etc/php/php.ini

FROM base AS prod
COPY . .
COPY php.ini /usr/local/etc/php/php.ini