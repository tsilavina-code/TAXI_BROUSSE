<?php
// Un trajet = une liaison entre deux villes avec son tarif par place
return [
    'up' => function (PDO $pdo) {
        $pdo->exec("
            CREATE TABLE trips (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                category_id INTEGER NOT NULL,
                name        TEXT NOT NULL,
                departure   TEXT NOT NULL,
                arrival     TEXT NOT NULL,
                price       INTEGER NOT NULL CHECK (price >= 0),   -- Ariary, par place
                deleted_at  DATETIME NULL,
                created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (category_id) REFERENCES trip_categories(id) ON DELETE RESTRICT
            )
        ");
        $pdo->exec("CREATE INDEX idx_trips_category ON trips(category_id)");
    },
    'down' => function (PDO $pdo) {
        $pdo->exec("DROP TABLE IF EXISTS trips");
    },
];