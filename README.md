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

### Mettre à niveau une base existante

Pour ajouter les chauffeurs, véhicules et affectations sans recréer les tables ni effacer les données, depuis la racine :

```bash
php database/migrate.php
php database/seed.php additions
```

Le runner applique uniquement les migrations non enregistrées. `additions` insère uniquement des chauffeurs et véhicules de démonstration; il ne relance pas les anciens seeders et ne modifie pas les trajets existants. N’utilisez pas `php database/seed.php fresh` sur une base à conserver et ne rejouez pas `schema.sql`/`seed.sql` sur une base déjà peuplée.

Les arrivées prévues des trajets existants restent volontairement vides après la migration. Un gérant ou administrateur doit les renseigner sur la fiche du trajet avant de créer une affectation. Les affectations actives contrôlent la capacité du véhicule et les conflits de planning en conservant 60 minutes entre deux trajets.
