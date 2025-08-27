FROM php:8.2-fpm

RUN apt-get update && apt-get install --no-install-recommends -y \
    zlib1g-dev \
    libssl-dev \
    openssl \
    libmcrypt-dev \
    git \
    libicu-dev \
    libxml2-dev \
    libzip-dev

RUN pecl install apcu && docker-php-ext-enable apcu --ini-name 10-docker-php-ext-apcu.ini
RUN pecl install redis-6.0.2 && docker-php-ext-enable redis

RUN docker-php-ext-install \
       pdo_mysql \
       zip \
       iconv \
       opcache \
       bcmath \
       intl

RUN chmod 777 /var --recursive

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN curl -sS https://get.symfony.com/cli/installer | bash

RUN pecl install xdebug-3.2.0  && docker-php-ext-enable xdebug \
   && echo "xdebug.mode=debug" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
   && echo "xdebug.log=/dev/null" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
   && echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini
