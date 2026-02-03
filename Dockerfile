FROM php:8.2-fpm

# Installation des dépendances système et de l'extension Postgres
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

WORKDIR /var/www/html

COPY . .

# On lance le serveur interne de Laravel
CMD php artisan serve --host=0.0.0.0 --port=8000