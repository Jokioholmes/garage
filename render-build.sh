#!/usr/bin/env bash
# Arrête le script si une erreur survient
set -o errexit

# 1. Installer les dépendances PHP (le backend)
composer install --no-dev --optimize-autoloader

# 2. Installer les dépendances JS et compiler le CSS/JS (le front)
# C'est ici que Vite va créer le fameux dossier que Vercel ne trouvait pas
npm install
npm run build

# 3. Nettoyer et optimiser Laravel pour la production
php artisan config:cache
php artisan route:cache
php artisan view:cache