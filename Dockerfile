FROM php:8.2-apache

# 1. Installation des dépendances système
RUN apt-get update && apt-get install -y \
    libpng-dev \
    zlib1g-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install pdo_mysql gd zip

# 2. Activation du module rewrite d'Apache (Crucial pour les routes Laravel)
RUN a2enmod rewrite

# 3. Installation de Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Préparation du dossier de travail
WORKDIR /var/www/html
COPY . .

# 5. Installation des dépendances PHP
RUN composer install --no-dev --optimize-autoloader

# 6. Installation de Node.js et build du Front (Vite)
RUN curl -sL https://deb.nodesource.com/setup_18.x | bash - && apt-get install -y nodejs
RUN npm install && npm run build

# 7. Configuration des permissions pour Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# 8. Ajustement du port pour Render (qui utilise souvent le port 10000 ou 8080)
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Commande de démarrage
CMD ["apache2-foreground"]