# MALAKILAKI

Application web de gestion et de réservation de taxi-brousse avec PHP, FlightPHP et SQLite.

## Prérequis

- PHP 7.4 ou supérieur avec les extensions PDO et `pdo_sqlite`
- Composer
- SQLite

Depuis la racine du projet, installer les dépendances :

```bash
composer install
```

## Initialiser la base de données

Choisir **une seule** des deux méthodes ci-dessous pour une même base. Dans les deux cas, les commandes doivent être lancées depuis la racine du projet.

### Option 1 — Migrations et seeders PHP

Les migrations créent les tables et les seeders ajoutent les données de démonstration :

```bash
php database/migrate.php
php database/seed.php
```

### Option 2 — Scripts SQL

Exécuter le schéma puis les données de démonstration :

```bash
sqlite3 database/taxi_brousse.sqlite < schema.sql
sqlite3 database/taxi_brousse.sqlite < seed.sql
```

Ces scripts SQL à la racine reprennent le schéma des migrations et les données des seeders PHP.

**Ne pas mélanger les deux options sur la même base.** La base SQLite est créée à l’emplacement `database/taxi_brousse.sqlite`, défini dans `app/config.php`. Si le fichier existe déjà, les commandes le réutilisent et ne le réinitialisent pas automatiquement.

NB :pour les insert avec mdo deja hashe on a executer ceci pour les avoir :
php -r 'echo password_hash("Admin123!", PASSWORD_DEFAULT), PHP_EOL;'
on choisi le mot de passe en claire puis on hash ,cela a été fait ainsi car si on insert directement le mot de passe en claire la base ne hash pas automtiquement donc il faut utiliser cette commande et insérer le mot de passe hasher obtenu