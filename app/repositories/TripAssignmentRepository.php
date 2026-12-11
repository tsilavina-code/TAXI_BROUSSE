<?php

class TripAssignmentRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        return $this->pdo->query("
            SELECT a.*, t.departure_city, t.arrival_city, t.departure_datetime,
                t.arrival_datetime, d.first_name, d.last_name,
                v.registration, v.brand, v.model, u.name AS assigned_by_name
            FROM trip_assignments a
            JOIN trips t ON t.id = a.trip_id
            JOIN drivers d ON d.id = a.driver_id
            JOIN vehicles v ON v.id = a.vehicle_id
            JOIN users u ON u.id = a.assigned_by
            ORDER BY a.assigned_at DESC, a.id DESC
        ")->fetchAll();
    }

    public function activeForTrip(int $tripId): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT a.id, a.status, d.first_name, d.last_name,
                v.registration, v.brand, v.model
            FROM trip_assignments a
            JOIN drivers d ON d.id = a.driver_id
            JOIN vehicles v ON v.id = a.vehicle_id
            WHERE a.trip_id = ? AND a.status IN ('pending', 'assigned')
            ORDER BY a.id DESC
            LIMIT 1
        ");
        $stmt->execute([$tripId]);
        $assignment = $stmt->fetch();
        return $assignment ?: null;
    }

    public function availableTrips(): array
    {
        return $this->pdo->query("
            SELECT t.id, t.departure_city, t.arrival_city, t.departure_datetime,
                t.arrival_datetime, t.total_seats
            FROM trips t
            WHERE t.status = 'scheduled'
              AND t.arrival_datetime IS NOT NULL
              AND NOT EXISTS (
                  SELECT 1 FROM trip_assignments a
                  WHERE a.trip_id = t.id AND a.status IN ('pending', 'assigned')
              )
            ORDER BY t.departure_datetime
        ")->fetchAll();
    }

    public function availableDrivers(): array
    {
        return $this->pdo->query("
            SELECT id, first_name, last_name, license_number
            FROM drivers WHERE status = 'available'
            ORDER BY last_name, first_name
        ")->fetchAll();
    }

    public function availableVehicles(): array
    {
        return $this->pdo->query("
            SELECT id, registration, brand, model, seat_capacity, vehicle_type
            FROM vehicles WHERE status = 'available'
            ORDER BY registration
        ")->fetchAll();
    }

    public function create(int $tripId, int $driverId, int $vehicleId, int $assignedBy): int
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("
                SELECT departure_datetime, arrival_datetime, total_seats
                FROM trips WHERE id = ? AND status = 'scheduled'
            ");
            $stmt->execute([$tripId]);
            $trip = $stmt->fetch();
            if (!$trip || !$trip['arrival_datetime']) {
                throw new RuntimeException("Renseignez l’arrivée prévue du départ avant de l’affecter.");
            }

            $driverStmt = $this->pdo->prepare("
                SELECT status FROM drivers WHERE id = ?
            ");
            $driverStmt->execute([$driverId]);
            if ($driverStmt->fetchColumn() !== 'available') {
                throw new RuntimeException("Sélectionnez un chauffeur disponible.");
            }

            $vehicleStmt = $this->pdo->prepare("
                SELECT status, seat_capacity FROM vehicles WHERE id = ?
            ");
            $vehicleStmt->execute([$vehicleId]);
            $vehicle = $vehicleStmt->fetch();
            if (!$vehicle || $vehicle['status'] !== 'available') {
                throw new RuntimeException("Sélectionnez un véhicule disponible.");
            }
            if ((int) $vehicle['seat_capacity'] < (int) $trip['total_seats']) {
                throw new RuntimeException("La capacité du véhicule est inférieure au nombre de places du départ.");
            }

            $this->assertNoScheduleConflict($tripId, $driverId, $vehicleId, $trip);

            $insert = $this->pdo->prepare("
                INSERT INTO trip_assignments (trip_id, driver_id, vehicle_id, assigned_by, status)
                VALUES (?, ?, ?, ?, 'assigned')
            ");
            $insert->execute([$tripId, $driverId, $vehicleId, $assignedBy]);
            $id = (int) $this->pdo->lastInsertId();
            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function updateStatus(int $id, string $status): void
    {
        if (!in_array($status, ['completed', 'cancelled'], true)) {
            throw new InvalidArgumentException("Statut d'affectation invalide.");
        }

        $stmt = $this->pdo->prepare("
            UPDATE trip_assignments
            SET status = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ? AND status IN ('pending', 'assigned')
        ");
        $stmt->execute([$status, $id]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException("Cette affectation n'existe pas ou a déjà été clôturée.");
        }
    }

    private function assertNoScheduleConflict(int $tripId, int $driverId, int $vehicleId, array $trip): void
    {
        $sql = "
            SELECT 1
            FROM trip_assignments a
            JOIN trips other_trip ON other_trip.id = a.trip_id
            WHERE a.status IN ('pending', 'assigned')
              AND a.trip_id <> ?
              AND (a.driver_id = ? OR a.vehicle_id = ?)
              AND other_trip.arrival_datetime IS NOT NULL
              AND datetime(other_trip.departure_datetime) < datetime(?, '+".ASSIGNMENT_BUFFER_MINUTES." minutes')
              AND datetime(other_trip.arrival_datetime, '+".ASSIGNMENT_BUFFER_MINUTES." minutes') > datetime(?)
            LIMIT 1
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $tripId,
            $driverId,
            $vehicleId,
            $trip['arrival_datetime'],
            $trip['departure_datetime'],
        ]);
        if ($stmt->fetchColumn()) {
            throw new RuntimeException(
                'Le chauffeur ou le véhicule est déjà affecté à un départ incompatible avec ce créneau (battement : '
                . ASSIGNMENT_BUFFER_MINUTES . ' minutes).'
            );
        }
    }
}
