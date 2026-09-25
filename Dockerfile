# Étape 1 : construire les assets front (Vite/Tailwind)
FROM node:20 AS assets
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# Étape 2 : l'application PHP
FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    libzip-dev libpng-dev libonig-dev \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl gd bcmath

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader

RUN php artisan config:clear

EXPOSE 10000

CMD php artisan migrate --force && php artisan db:seed --force 2>/dev/null || true && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}