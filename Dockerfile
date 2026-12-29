# 1. Librerías de PHP
FROM composer:2 AS librerias
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist --ignore-platform-reqs

# 2. Estilos y JavaScript. Tailwind lee las vistas de Filament, por eso necesita vendor
FROM node:24-alpine AS estilos
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci --ignore-scripts
COPY . .
COPY --from=librerias /app/vendor ./vendor
RUN npm run build

# 3. Servidor: FrankenPHP atiende la web y ejecuta PHP
FROM dunglas/frankenphp:1-php8.3
RUN install-php-extensions bcmath exif gd intl opcache pcntl pdo_pgsql zip
# Render no deja ejecutar programas con permisos especiales. No hace falta: usamos un puerto alto
RUN setcap -r /usr/local/bin/frankenphp
COPY docker/php.ini /usr/local/etc/php/conf.d/inventario.ini
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
COPY --from=librerias /app/vendor ./vendor
COPY --from=estilos /app/public/build ./public/build
RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && php artisan filament:optimize \
    && php artisan view:cache
CMD ["sh", "docker/iniciar.sh"]
