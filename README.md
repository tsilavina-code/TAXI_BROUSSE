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
sqlite3 database/taxi_brousse.sqlite < database/schema.sql
sqlite3 database/taxi_brousse.sqlite < database/seed.sql
```

`database/schema.sql` et `database/seed.sql` doivent être présents avant d’utiliser cette option. Ils ne sont pas encore fournis dans le dépôt.

**Ne pas mélanger les deux options sur la même base.** La base SQLite est créée à l’emplacement `database/taxi_brousse.sqlite`, défini dans `app/config.php`. Si le fichier existe déjà, les commandes le réutilisent et ne le réinitialisent pas automatiquement.
