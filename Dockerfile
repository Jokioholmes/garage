FROM php:8.2-apache

# 1. Installation des dépendances système
RUN apt-get update && apt-get install -y \
    libpng-dev zlib1g-dev libxml2-dev libzip-dev zip unzip git \
    && docker-php-ext-install pdo_mysql gd zip

# 2. Activation du module rewrite
RUN a2enmod rewrite

# 3. Installation de Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Configuration d'Apache pour pointer vers /public
# C'est cette ligne qui règle le "Forbidden"
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 5. Préparation du dossier de travail
WORKDIR /var/www/html
COPY . .

# 6. Installation des dépendances PHP et JS
RUN composer install --no-dev --optimize-autoloader
RUN curl -sL https://deb.nodesource.com/setup_18.x | bash - && apt-get install -y nodejs
RUN npm install && npm run build

# 7. Permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# 8. Ajustement du port
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# On crée un petit script qui lance les migrations AVANT de démarrer le serveur
CMD php artisan migrate --force && apache2-foreground