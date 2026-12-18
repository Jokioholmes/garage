# GARAGE EXPERT

Application de gestion du parc automobile et de l’atelier. Le registre suit les véhicules, les techniciens, les interventions et l’état des véhicules en service ou en atelier.

## Stack

- Laravel 12 et PHP 8.2 ou supérieur
- Blade, Tailwind CSS 4 et Vite 7
- PostgreSQL pour une instance de production Docker ; SQLite en local
- Archivo Variable et IBM Plex Mono intégrées au bundle

## Démarrage local

```sh
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
composer install
npm ci
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Pour le rechargement à chaud, lancez `npm run dev` dans un second terminal. Le registre démarre vide ; le seeder n’ajoute aucun dossier fictif. Les factories ne sont utilisées que par les tests.

## Déploiement Docker avec stockage durable

Le dépôt inclut un `compose.yaml` avec PostgreSQL et des volumes nommés persistants pour la base et les photos. La production impose une authentification HTTP Basic et répond `503` si ses identifiants ne sont pas définis.

```sh
cp .env.production.example .env
```

Générez des secrets uniques, puis renseignez-les dans `.env` avant le premier démarrage :

```sh
openssl rand -base64 32
openssl rand -hex 32
```

Utilisez le premier résultat pour `APP_KEY` avec le préfixe `base64:`, le second pour `DB_PASSWORD` et générez un mot de passe distinct et robuste pour `GARAGE_ACCESS_PASSWORD`. Définissez également `GARAGE_ACCESS_USER`, `APP_URL` avec le domaine HTTPS réellement utilisé et `APP_PORT` selon le reverse proxy. Ne réutilisez pas les exemples ni une clé commise dans Git.

```sh
docker compose up --build -d
docker compose ps
docker compose logs -f app
```

Le conteneur attend la disponibilité de PostgreSQL, applique les migrations puis démarre Apache. Les dossiers de production doivent être sauvegardés avec `docker compose exec db pg_dump -U "$DB_USERNAME" "$DB_DATABASE"` ; les volumes ne remplacent pas une sauvegarde hors serveur. Placez l’application derrière un reverse proxy TLS. Pour retirer des photos, utilisez le volume persistant `garage-uploads`.

Les suppressions restent destructives : la suppression d’un véhicule cascade sur son historique. Sauvegardez PostgreSQL avant toute mise à niveau ou opération destructive.

## Vercel + Neon (offre gratuite, avec limites)

Le déploiement Vercel utilise le runtime conteneur documenté par Vercel (`Dockerfile.vercel`, FrankenPHP) et PostgreSQL externe. La connexion Laravel accepte `DB_URL` ou `DATABASE_URL` (variable fournie par l’intégration Neon). Vercel injecte les variables d’environnement au démarrage : ne mettez aucun secret dans le dépôt.

Dans le projet Vercel, configurez pour Production :

- `APP_KEY` : clé Laravel stable, générée avec `php artisan key:generate --show` ;
- `DATABASE_URL` : fournie par l’intégration Neon (préférez la connexion poolée) ;
- `GARAGE_ACCESS_USER` et `GARAGE_ACCESS_PASSWORD` : identifiants robustes, requis par la protection HTTP Basic.

Ne lancez pas les migrations automatiquement à chaque démarrage du conteneur. Exécutez `php artisan migrate --force` une fois via un processus de release capable de joindre Neon, avant de promouvoir la nouvelle version. Vérifiez aussi la portée des variables Production/Preview et définissez l’URL publique réelle avec `APP_URL`.

Le système de fichiers d’un conteneur Vercel n’est pas un stockage durable. Les photos téléversées ne doivent pas être considérées comme persistantes tant qu’un stockage objet compatible n’est pas raccordé. Neon gratuit et Vercel Hobby peuvent mettre en veille ou limiter des ressources ; cette option convient à un petit usage avec ces contraintes, sans garantie de disponibilité ni sauvegardes automatiques.

## Fonctionnement métier

- Une intervention ouverte associe un véhicule et un technicien, consigne sa date, la durée en minutes et le rapport technique.
- Un véhicule ne peut avoir qu’une intervention active ; son statut est actualisé à l’ouverture et au retour en service.
- L’historique passé n’immobilise pas un véhicule. Un technicien ayant un historique ne peut pas être supprimé.
- La recherche et la pagination sont disponibles dans les registres.

## Vérification

```sh
vendor/bin/pint --test
vendor/bin/phpunit
npm run build
npm audit
```

Les vues fournissent titres, descriptions, canonical, Open Graph, Twitter Cards, Schema.org, `/sitemap.xml` et `/robots.txt`. Les pages métier restent en `noindex` car le registre contient des informations opérationnelles.

L’accès de production passe par HTTP Basic, avec identifiants injectés par l’environnement, sur une connexion TLS. Le projet n’inclut pas de gestion multi-comptes ni d’inscription publique.

## Projet

Programme D-CLIC / OIF. Auteur indiqué dans le projet : Joel AGBAKPEM. Lomé, Togo · (+228) 99209529 · support@Garageexpertauto.tg.
