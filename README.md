# TP4 + TP5 Symfony (Doctrine CRUD + Formulaires/Validation)

## Prerequis

- PHP 8.4+
- Composer
- MySQL local
- Extension `pdo_mysql` active dans PHP

## Installation

```bash
composer install
```

## Configuration base de donnees

La variable est deja preparee dans `.env`:

```env
DATABASE_URL="mysql://root:password@127.0.0.1:3306/symfony_db?serverVersion=8.0&charset=utf8mb4"
```

Adaptez `root` / `password` selon votre machine.

## Commandes Doctrine

```bash
php bin/console doctrine:database:create
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

## Lancer le serveur

```bash
symfony server:start
```

ou

```bash
php -S 127.0.0.1:8000 -t public
```

## Routes

- `/` : liste des articles
- `/article/save` : ajout d'un article test
- `/article/new` : creation d'article (formulaire + validation)
- `/article/{id}` : affichage d'un article
- `/article/edit/{id}` : modification d'un article
- `/article/delete/{id}` : suppression d'un article
