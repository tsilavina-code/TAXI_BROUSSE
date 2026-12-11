<?php

return [
    'up' => function (PDO $pdo) {
        $pdo->exec("
            CREATE TABLE vehicles (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                registration TEXT NOT NULL UNIQUE COLLATE NOCASE,
                brand TEXT NOT NULL,
                model TEXT NOT NULL,
                seat_capacity INTEGER NOT NULL CHECK (seat_capacity > 0),
                vehicle_type TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'available'
                    CHECK (status IN ('available', 'maintenance', 'unavailable', 'inactive')),
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $pdo->exec("CREATE INDEX idx_vehicles_status ON vehicles(status)");
    },

    'down' => function (PDO $pdo) {
        $pdo->exec("DROP TABLE IF EXISTS vehicles");
    },
];
