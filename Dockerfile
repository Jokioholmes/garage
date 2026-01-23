FROM php:8.2-apache

# Installation des dépendances pour PostgreSQL (libpq-dev)
RUN apt-get update && apt-get install -y \
    libpng-dev libzip-dev zip unzip git libpq-dev \
    && docker-php-ext-install pdo_pgsql gd zip

RUN a2enmod rewrite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader

# Installation Node
RUN curl -sL https://deb.nodesource.com/setup_18.x | bash - && apt-get install -y nodejs \
    && npm install && npm run build

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Commande de démarrage avec migration
CMD php artisan migrate --force && apache2-foreground