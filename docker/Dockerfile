FROM php:8.3-fpm-alpine3.20 AS base

ARG PUID=1000
ARG PGID=1000

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY ./docker/php/php.ini /usr/local/etc/php/php.ini

RUN apk add --no-cache \
  nodejs \
  npm \
  nginx \
  curl \
  git \
  supervisor \
  build-base \
  zlib-dev \
  oniguruma-dev \
  autoconf \
  bash \
  zip \
  libzip-dev \
  libpq-dev \
  icu-dev \
  shadow \
  openssl-dev \
  --update linux-headers && \
  pecl install -o -f redis && \
  docker-php-ext-enable redis && \
  docker-php-ext-configure intl && \
  docker-php-ext-install \
  intl \
  pdo_pgsql \
  mbstring \
  pcntl \
  zip && \
  groupmod -o -g ${PGID} www-data && \
  usermod -o -u ${PUID} -g www-data www-data && \
  rm -rf /tmp/pear && \
  rm -rf /var/cache/apk/*

WORKDIR /var/www/html

COPY ./docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY ./docker/nginx/default.conf /etc/nginx/conf.d/
COPY ./docker/supervisor/supervisord.conf /etc/supervisord.conf
COPY ./docker/cron/root /etc/crontabs/root
COPY ./composer.* ./package*.json ./

RUN composer install --no-progress --no-scripts --no-interaction --optimize-autoloader && \
  npm ci

COPY ./ ./

RUN php bin/console lexik:jwt:generate-keypair --skip-if-exists && \
  npm run build && \
  chown -R www-data:www-data /var/www/html && \
  rm -rf /var/www/html/node_modules && \
  apk del nodejs npm

ENTRYPOINT ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]

FROM base AS dev

COPY ./docker/php/xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini

RUN pecl install xdebug && docker-php-ext-enable xdebug


FROM base AS prod

COPY ./docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

RUN docker-php-ext-install opcache