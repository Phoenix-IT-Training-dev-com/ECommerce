# Ecommerce

Application web e-commerce développée avec **Symfony 8.1** et **PHP 8.4+**.

## Stack technique

- **Backend** : PHP >= 8.4, Symfony 8.1
- **Base de données & ORM** : PostgreSQL 16, Doctrine ORM 3, Doctrine Migrations 4
- **Frontend** : Twig, Symfony AssetMapper, Importmap, Symfony UX (Stimulus & Turbo)
- **Sécurité & Formulaires** : Symfony Security, Form, Validator, Serializer
- **Asynchrone & Notifications** : Symfony Messenger (transport Doctrine), Symfony Mailer (Mailpit en développement), Symfony Notifier
- **Tests & Outillage dev** : PHPUnit 13, Web Profiler, MakerBundle, Monolog

## Prérequis

- [PHP >= 8.4](https://www.php.net/) (avec extensions `ctype`, `iconv`, `pdo_pgsql`)
- [Composer](https://getcomposer.org/)
- [Docker & Docker Compose](https://docs.docker.com/compose/) *(pour PostgreSQL et Mailpit)*
- [Symfony CLI](https://symfony.com/download) *(recommandé)*

## Installation

1. **Cloner le dépôt**

   ```bash
   git clone <url-du-depot>
   cd Ecommerce
   ```

2. **Installer les dépendances PHP et les assets Importmap**

   ```bash
   composer install
   ```

3. **Configurer les variables d'environnement**

   Créez un fichier `.env.local` à la racine du projet pour vos surcharges locales (ce fichier est ignoré par Git et ne doit jamais être commité) :

   ```dotenv
   APP_ENV=dev
   APP_SECRET=votre_secret_aleatoire
   DATABASE_URL="postgresql://app:!ChangeMe!@127.0.0.1:5432/app?serverVersion=16&charset=utf8"
   MAILER_DSN=smtp://127.0.0.1:1025
   ```

4. **Démarrer les services Docker (PostgreSQL & Mailpit)**

   ```bash
   docker compose up -d
   ```

5. **Créer la base de données et exécuter les migrations**

   ```bash
   php bin/console doctrine:database:create --if-not-exists
   php bin/console doctrine:migrations:migrate
   ```

## Lancer l'application

Avec la CLI Symfony :

```bash
symfony serve -d
```

Ou avec le serveur interne PHP :

```bash
php -S 127.0.0.1:8000 -t public
```

- **Web Profiler** (en environnement `dev`) : `/_profiler`
- **Mailpit** (capture des e-mails en local) : consultez le port exposé via `docker compose port mailer 8025`

## Commandes utiles

### Base de données & Migrations

```bash
# Générer une nouvelle migration après modification d'une entité
php bin/console make:migration

# Appliquer les migrations
php bin/console doctrine:migrations:migrate
```

### Messenger (traitement asynchrone)

```bash
php bin/console messenger:consume async -vv
```

### Assets (AssetMapper / Importmap)

```bash
# Ajouter un package JavaScript/CSS
php bin/console importmap:require <package>

# Vérifier le mapping des assets
php bin/console debug:asset-map
```

### Validation & Diagnostic

```bash
php bin/console lint:container
php bin/console lint:twig templates/
php bin/console lint:yaml config/
php bin/console debug:router
```

## Tests

Lancer la suite de tests PHPUnit :

```bash
vendor/bin/phpunit
```

## Structure du projet

```text
.
├── assets/          # CSS, JS, contrôleurs Stimulus et dépendances Importmap
├── bin/             # Exécutable console Symfony (bin/console)
├── config/          # Configuration des bundles, routes et services
├── migrations/      # Migrations Doctrine
├── public/          # Point d'entrée web (index.php) et fichiers publics
├── src/
│   ├── Controller/  # Contrôleurs HTTP
│   ├── Entity/      # Entités Doctrine
│   └── Repository/  # Repositories Doctrine
├── templates/       # Templates Twig
├── tests/           # Tests unitaires et fonctionnels (PHPUnit)
├── translations/    # Fichiers de traduction
├── compose.yaml     # Services Docker (PostgreSQL)
└── compose.override.yaml # Surcharges Docker dev (ports & Mailpit)
```

## Licence

Projet propriétaire (`"license": "proprietary"` dans `composer.json`).
