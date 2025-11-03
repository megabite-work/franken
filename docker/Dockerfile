FROM ghcr.io/abdullayevbahrom/mulkim-php:8.3-fpm-alpine3.22 AS backend

WORKDIR /var/www/html

COPY ./composer.json ./composer.lock ./

COPY ./ ./

RUN composer install --no-progress --no-scripts --no-interaction --optimize-autoloader && \
  php bin/console lexik:jwt:generate-keypair --skip-if-exists && \
  chown -R www-data:www-data /var/www/html

FROM node:22-alpine AS frontend

WORKDIR /app

COPY ./package*.json ./

RUN npm ci

COPY ./ ./

COPY --from=backend /var/www/html/vendor ./vendor

RUN npm run build

FROM backend AS prod

COPY --from=frontend /app/public/build ./public/build

FROM backend AS dev

COPY ./docker/php/xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini

RUN apk add --no-cache --virtual .build-deps \
  build-base \
  autoconf \
  linux-headers && \
  pecl install xdebug && \
  docker-php-ext-enable xdebug && \
  apk del .build-deps && \
  rm -rf /tmp/pear /var/cache/apk/*