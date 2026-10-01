# syntax=docker/dockerfile:1

# ---- base: PHP runtime shared by every PHP stage ----
FROM dunglas/frankenphp:1-php8.4 AS base

ARG UID=1000
ARG GID=1000

RUN install-php-extensions pdo_pgsql pgsql pdo_sqlite redis intl zip gd exif bcmath pcntl opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Non-root user that owns the app and Caddy's state dirs.
RUN groupadd -g ${GID} app && useradd -u ${UID} -g app -m -s /bin/bash app \
    && chown -R app:app /data /config

ENV COMPOSER_HOME=/home/app/.composer

COPY docker/Caddyfile /etc/frankenphp/Caddyfile
COPY docker/php-uploads.ini "$PHP_INI_DIR/conf.d/uploads.ini"

WORKDIR /app
EXPOSE 8000

# The image default probes Caddy's admin API, which is off.
HEALTHCHECK --interval=10s --timeout=3s --start-period=10s CMD curl -fsS http://localhost:8000/up || exit 1

# ---- dev: code is bind-mounted ----
FROM base AS dev

RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

USER app

# ---- vendor: production PHP dependencies (scripts run later, once the app code is there) ----
FROM base AS vendor

COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts --no-progress --prefer-dist

# ---- assets: client bundle (public/build) and SSR bundle (bootstrap/ssr) ----
# The Vite build imports nothing from vendor/, so no PHP is needed here.
FROM node:24-alpine AS assets

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# ---- prod: immutable app image (web, queue and scheduler roles) ----
FROM base AS prod

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php-prod.ini "$PHP_INI_DIR/conf.d/zz-prod.ini"
COPY docker/entrypoint.sh /usr/local/bin/entrypoint

# Code stays root-owned; only the writable dirs belong to `app`.
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

# dump-autoload runs the composer scripts: package:discover and filament:upgrade,
# which publishes Filament's assets to public/{css,js,fonts}/filament.
RUN composer dump-autoload --optimize --classmap-authoritative --no-dev --no-interaction \
    && php artisan storage:link \
    && chown -R app:app storage bootstrap/cache

USER app

# Setting ENTRYPOINT resets the inherited CMD, so restate it. queue/scheduler override the command.
ENTRYPOINT ["entrypoint"]
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile", "--adapter", "caddyfile"]

# ---- ssr: Inertia SSR server; the bundle is self-contained (ssr.noExternal) ----
FROM node:24-alpine AS ssr

WORKDIR /app
COPY --from=assets --chown=node:node /app/bootstrap/ssr ./bootstrap/ssr
USER node
EXPOSE 13714

# The Inertia server answers GET /health with {"status":"OK"}.
HEALTHCHECK --interval=10s --timeout=3s --start-period=5s CMD wget -qO- http://127.0.0.1:13714/health || exit 1

CMD ["node", "bootstrap/ssr/ssr.js"]
