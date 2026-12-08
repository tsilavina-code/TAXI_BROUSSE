<?php

return [
    'up' => function (PDO $pdo) {
        $pdo->exec("
            CREATE TABLE bookings (
                id INTEGER PRIMARY KEY AUTOINCREMENT,

                user_id INTEGER NOT NULL,
                agent_id INTEGER NULL,

                travel_date TEXT NOT NULL,

                status TEXT NOT NULL DEFAULT 'pending'
                    CHECK (status IN ('pending', 'confirmed', 'cancelled')),

                total INTEGER NOT NULL DEFAULT 0
                    CHECK (total >= 0),

                deleted_at DATETIME NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,

                FOREIGN KEY (user_id)
                    REFERENCES users(id)
                    ON DELETE RESTRICT,

                FOREIGN KEY (agent_id)
                    REFERENCES users(id)
                    ON DELETE RESTRICT
            )
        ");

        $pdo->exec("
            CREATE INDEX idx_bookings_user
            ON bookings(user_id)
        ");

        $pdo->exec("
            CREATE INDEX idx_bookings_date
            ON bookings(travel_date)
        ");
    },

    'down' => function (PDO $pdo) {
        $pdo->exec("DROP TABLE IF EXISTS bookings");
    },
];
