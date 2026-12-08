<?php
return [
    'up' => function (PDO $pdo) {
        $pdo->exec("
            CREATE TABLE trip_categories (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                name        TEXT NOT NULL UNIQUE,
                description TEXT NULL,
                created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
    },
    'down' => function (PDO $pdo) {
        $pdo->exec("DROP TABLE IF EXISTS trip_categories");
    },
];