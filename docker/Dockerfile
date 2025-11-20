FROM dunglas/frankenphp:latest-php8.3 AS base

ARG PUID=1000
ARG PGID=1000

RUN apt-get update && apt-get install -y --no-install-recommends \
    curl \
    supervisor && \
    rm -rf /var/lib/apt/lists/* && \
    apt-get clean && \
    install-php-extensions \
    pdo_pgsql \
    intl \
    zip \
    gd \
    apcu \
    redis \
    mbstring \
    pcntl && \
    mkdir -p /var/log/php && \
    chmod 755 /var/log/php && \
    chmod 1777 /tmp && \
    groupmod -o -g ${PGID} www-data && \
    usermod -o -u ${PUID} -g ${PGID} www-data && \
    mkdir -p /app /var/www/.cache/composer && \
    chown -R ${PUID}:${PGID} /app /var/www/.cache/composer && \
    chmod -R 775 /app /var/www/.cache/composer

WORKDIR /app

FROM base AS dependencies

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN apt-get install -y --no-install-recommends \
    git \
    unzip \
    && rm -rf /var/lib/apt/lists/* \
    && apt-get clean

COPY --chown=www-data:www-data composer.json composer.lock symfony.lock* ./

RUN --mount=type=cache,target=/root/.composer/cache,uid=${PUID} \
    composer install \
    --no-dev \
    --prefer-dist \
    --no-scripts \
    --no-autoloader \
    --no-interaction \
    --optimize-autoloader

COPY --chown=www-data:www-data ./ ./

RUN composer dump-autoload \
    --optimize \
    --classmap-authoritative \
    --apcu \
    --no-dev

FROM base AS prod

COPY docker/php/php.ini $PHP_INI_DIR/conf.d/php.ini
COPY docker/php/opcache.ini $PHP_INI_DIR/conf.d/opcache.ini
COPY docker/caddy/Caddyfile /etc/caddy/Caddyfile

COPY --from=dependencies --chown=www-data:www-data /app/vendor ./vendor

COPY --chown=www-data:www-data ./ ./

ENV APP_ENV=prod \
    APP_DEBUG=0

RUN set -eux; \
    mkdir -p var/cache var/log; \
    php bin/console cache:clear --env=prod --no-debug --no-warmup; \
    php bin/console cache:warmup --env=prod --no-debug; \
    chmod -R 755 var/; \
    install-php-extensions opcache

HEALTHCHECK --interval=30s --timeout=3s --start-period=40s --retries=3 \
    CMD curl -f http://localhost/health || exit 1

EXPOSE 80 443 443/udp

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]

FROM base AS dev

RUN install-php-extensions xdebug

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY docker/php/php.dev.ini $PHP_INI_DIR/conf.d/app.ini
COPY docker/php/xdebug.ini $PHP_INI_DIR/conf.d/docker-php-ext-xdebug.ini
COPY docker/caddy/dev.Caddyfile /etc/caddy/Caddyfile

ENV APP_ENV=dev \
    APP_DEBUG=1 \
    XDEBUG_MODE=debug

WORKDIR /app

EXPOSE 80 443 443/udp

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]

USER www-data