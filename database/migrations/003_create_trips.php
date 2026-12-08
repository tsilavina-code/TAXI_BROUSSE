<?php

return [
    'up' => function (PDO $pdo) {
        $pdo->exec("
            CREATE TABLE trips (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                category_id INTEGER NOT NULL,

                departure_city TEXT NOT NULL,
                arrival_city TEXT NOT NULL,
                departure_datetime DATETIME NOT NULL,

                price INTEGER NOT NULL CHECK (price >= 0),
                total_seats INTEGER NOT NULL CHECK (total_seats > 0),

                status TEXT NOT NULL DEFAULT 'scheduled'
                    CHECK (status IN ('scheduled', 'completed', 'cancelled')),

                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,

                FOREIGN KEY (category_id)
                    REFERENCES trip_categories(id)
                    ON DELETE RESTRICT
            )
        ");

        $pdo->exec("
            CREATE INDEX idx_trips_departure
            ON trips(departure_datetime)
        ");
    },

    'down' => function (PDO $pdo) {
        $pdo->exec("DROP TABLE IF EXISTS trips");
    },
];
