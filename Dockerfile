FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
  git curl unzip libpng-dev libjpeg-turbo-dev libwebp-dev \
  icu-dev oniguruma-dev libzip-dev linux-headers \
  $PHPIZE_DEPS

RUN docker-php-ext-configure gd --with-jpeg --with-webp \
  && docker-php-ext-install -j$(nproc) \
     pdo_mysql intl mbstring zip gd opcache pcntl

RUN pecl install redis && docker-php-ext-enable redis

COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN if [ -f composer.json ]; then \
  composer install --no-dev --optimize-autoloader --no-interaction; \
fi

RUN chown -R www-data:www-data var

EXPOSE 9000
CMD ["php-fpm"]
