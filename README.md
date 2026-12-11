# TaskLinker

TaskLinker est une plateforme permettant de gérer les projets de l'entreprise BeWise.

## Stack

- [Symfony](https://symfony.com) 7.4 LTS
- [Doctrine ORM](https://www.doctrine-project.org/projects/orm.html) 3

L'environnement Docker est basé sur [symfony-docker](https://github.com/dunglas/symfony-docker) :

- **php** : [FrankenPHP](https://frankenphp.dev) (PHP 8.5, Caddy, HTTPS automatique)
- **database** : MariaDB 12.3 (LTS)

## Prérequis

- [Docker Compose](https://docs.docker.com/compose/install/) v2.10 ou supérieur

## Installation

1. Cloner le projet
2. Construire les images :
   ```bash
   docker compose build --pull --no-cache
   ```
3. Démarrer les conteneurs :
   ```bash
   docker compose up --wait
   ```
   Au premier démarrage, les dépendances Composer sont installées et les migrations appliquées automatiquement.
4. Insérer les fixtures :
   ```bash
   docker compose exec php bin/console doctrine:fixtures:load
   ```
5. Ouvrir https://localhost et [accepter le certificat TLS auto-généré](https://stackoverflow.com/a/15076602/1352334)

Pour arrêter les conteneurs : `docker compose down --remove-orphans`.

## Commandes utiles

| Action | Commande |
| --- | --- |
| Console Symfony | `docker compose exec php bin/console <commande>` |
| Composer | `docker compose exec php composer <commande>` |
| Tests | `docker compose exec php bin/phpunit` |
| Logs | `docker compose logs -f` |

## Qualité

`composer qa` lance PHPCS puis PHPStan ; les deux doivent passer avant de terminer une fonctionnalité.

| Action | Commande |
| --- | --- |
| Qualité complète : PHPCS puis PHPStan | `docker compose exec php composer qa` |
| Vérifier le style (PHPCS) | `docker compose exec php composer cs` |
| Corriger automatiquement le style (PHPCBF) | `docker compose exec php composer cs:fix` |
| Analyse statique (PHPStan) | `docker compose exec php composer stan` |

- **PHPStan** : niveau 10, sans baseline, avec les extensions Symfony et Doctrine, sur `src/`.
- **PHPCS** : standard Symfony (`escapestudios/symfony2-coding-standard`), sur `src/`. Exclusions : bloc de licence (projet privé), docblocks obligatoires sur les classes et les méthodes (les types natifs et PHPStan suffisent ; un docblock n'est écrit que s'il apporte une information, comme les types génériques), et arguments sur une seule ligne (pour permettre une propriété promue par ligne dans les constructeurs).

## Configuration

Les valeurs par défaut sont définies dans `.env` (et `.env.dev` / `.env.test` par environnement). Pour les surcharger en local, créer un fichier `.env.local` (non versionné).

En production, `APP_SECRET` doit être fourni par une variable d'environnement.

Les identifiants de la base peuvent être modifiés via les variables d'environnement `MARIADB_USER`, `MARIADB_PASSWORD`, `MARIADB_DATABASE` et `MARIADB_VERSION` au lancement de `docker compose`.
