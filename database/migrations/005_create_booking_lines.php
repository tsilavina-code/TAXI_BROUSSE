<?php

return [
    'up' => function (PDO $pdo) {
        $pdo->exec("
            CREATE TABLE booking_lines (
                id INTEGER PRIMARY KEY AUTOINCREMENT,

                booking_id INTEGER NOT NULL,
                trip_id INTEGER NOT NULL,

                seats INTEGER NOT NULL CHECK (seats > 0),
                unit_price INTEGER NOT NULL CHECK (unit_price >= 0),

                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

                FOREIGN KEY (booking_id)
                    REFERENCES bookings(id)
                    ON DELETE CASCADE,

                FOREIGN KEY (trip_id)
                    REFERENCES trips(id)
                    ON DELETE RESTRICT
            )
        ");

        $pdo->exec("
            CREATE INDEX idx_booking_lines_booking
            ON booking_lines(booking_id)
        ");
    },

    'down' => function (PDO $pdo) {
        $pdo->exec("DROP TABLE IF EXISTS booking_lines");
    },
];
