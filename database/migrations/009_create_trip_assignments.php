<?php

return [
    'up' => function (PDO $pdo) {
        $pdo->exec("
            CREATE TABLE trip_assignments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                trip_id INTEGER NOT NULL,
                driver_id INTEGER NOT NULL,
                vehicle_id INTEGER NOT NULL,
                assigned_by INTEGER NOT NULL,
                status TEXT NOT NULL DEFAULT 'assigned'
                    CHECK (status IN ('pending', 'assigned', 'completed', 'cancelled')),
                assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE RESTRICT,
                FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE RESTRICT,
                FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE RESTRICT,
                FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE RESTRICT
            )
        ");

        $pdo->exec("
            CREATE UNIQUE INDEX idx_trip_assignments_active_trip
            ON trip_assignments(trip_id)
            WHERE status IN ('pending', 'assigned')
        ");
        $pdo->exec("CREATE INDEX idx_trip_assignments_driver ON trip_assignments(driver_id, status)");
        $pdo->exec("CREATE INDEX idx_trip_assignments_vehicle ON trip_assignments(vehicle_id, status)");
    },

    'down' => function (PDO $pdo) {
        $pdo->exec("DROP TABLE IF EXISTS trip_assignments");
    },
];
