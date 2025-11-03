FROM node:22-alpine AS frontend

WORKDIR /app

COPY ./package*.json ./

RUN npm ci

COPY ./ ./

RUN npm run build

FROM ghcr.io/abdullayevbahrom/mulkim-php:8.3-fpm-alpine3.22 AS prod

COPY ./composer.* ./

RUN composer install --no-progress --no-scripts --no-interaction --optimize-autoloader

COPY ./ ./

COPY --from=frontend /app/public/build ./public/build

RUN php bin/console lexik:jwt:generate-keypair --skip-if-exists && \
  chown -R www-data:www-data /var/www/html

FROM prod AS dev

COPY ./docker/php/xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini

RUN apk add --no-cache --virtual .build-deps \
  build-base \
  autoconf \
  linux-headers && \
  pecl install xdebug && \
  docker-php-ext-enable xdebug && \
  apk del .build-deps && \
  rm -rf /tmp/pear /var/cache/apk/*