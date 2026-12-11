<?php

return function (PDO $pdo) {
    $stmt = $pdo->prepare("
        INSERT OR IGNORE INTO vehicles
            (registration, brand, model, seat_capacity, vehicle_type, status)
        VALUES (?, ?, ?, ?, ?, 'available')
    ");
    $stmt->execute(['1234 TAA', 'Toyota', 'Coaster', 20, 'Minibus classique']);
    $stmt->execute(['5678 TBB', 'Mercedes-Benz', 'Sprinter', 18, 'Minibus confort']);
};
