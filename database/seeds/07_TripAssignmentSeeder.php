<?php

return function (PDO $pdo) {
    $assignments = [
        ['2027-01-15 06:00:00', 'PER-ANT-2026-001', '1234 TAA'],
        ['2027-01-16 05:30:00', 'PER-ANT-2026-002', '5678 TBB'],
    ];

    $findAssignmentData = $pdo->prepare("
        SELECT t.id AS trip_id, d.id AS driver_id, v.id AS vehicle_id, u.id AS assigned_by
        FROM trips t
        JOIN drivers d ON d.license_number = ?
        JOIN vehicles v ON v.registration = ? AND v.seat_capacity >= t.total_seats
        JOIN users u ON u.role = 'admin'
        WHERE t.departure_datetime = ?
          AND t.status = 'scheduled'
          AND t.arrival_datetime IS NOT NULL
        LIMIT 1
    ");
    $insert = $pdo->prepare("
        INSERT INTO trip_assignments (trip_id, driver_id, vehicle_id, assigned_by, status)
        SELECT ?, ?, ?, ?, 'assigned'
        WHERE NOT EXISTS (
            SELECT 1 FROM trip_assignments
            WHERE trip_id = ? AND status IN ('pending', 'assigned')
        )
    ");

    foreach ($assignments as [$departure, $licenseNumber, $registration]) {
        $findAssignmentData->execute([$licenseNumber, $registration, $departure]);
        $assignment = $findAssignmentData->fetch();
        if (!$assignment) {
            throw new RuntimeException("Données de démonstration introuvables pour l’affectation du départ " . $departure . ".");
        }

        $insert->execute([
            (int) $assignment['trip_id'],
            (int) $assignment['driver_id'],
            (int) $assignment['vehicle_id'],
            (int) $assignment['assigned_by'],
            (int) $assignment['trip_id'],
        ]);
    }
};
