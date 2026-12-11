<?php

class VehicleRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        return $this->pdo->query("
            SELECT * FROM vehicles ORDER BY registration
        ")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
        $stmt->execute([$id]);
        $vehicle = $stmt->fetch();
        return $vehicle ?: null;
    }

    public function registrationExists(string $registration, ?int $exceptId = null): bool
    {
        $sql = "SELECT 1 FROM vehicles WHERE registration = ?";
        $params = [$registration];
        if ($exceptId !== null) {
            $sql .= " AND id <> ?";
            $params[] = $exceptId;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $vehicle): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO vehicles (registration, brand, model, seat_capacity, vehicle_type, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $vehicle['registration'],
            $vehicle['brand'],
            $vehicle['model'],
            $vehicle['seat_capacity'],
            $vehicle['vehicle_type'],
            $vehicle['status'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $vehicle): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE vehicles
            SET registration = ?, brand = ?, model = ?, seat_capacity = ?,
                vehicle_type = ?, status = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");
        $stmt->execute([
            $vehicle['registration'],
            $vehicle['brand'],
            $vehicle['model'],
            $vehicle['seat_capacity'],
            $vehicle['vehicle_type'],
            $vehicle['status'],
            $id,
        ]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException("Véhicule introuvable.");
        }
    }

    public function hasActiveAssignment(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT 1 FROM trip_assignments
            WHERE vehicle_id = ? AND status IN ('pending', 'assigned')
        ");
        $stmt->execute([$id]);
        return (bool) $stmt->fetchColumn();
    }

    public function assignmentHistory(int $id): array
    {
        $stmt = $this->pdo->prepare("
            SELECT a.id, a.status, a.assigned_at, t.departure_city, t.arrival_city,
                t.departure_datetime, t.arrival_datetime, d.first_name, d.last_name
            FROM trip_assignments a
            JOIN trips t ON t.id = a.trip_id
            JOIN drivers d ON d.id = a.driver_id
            WHERE a.vehicle_id = ?
            ORDER BY a.assigned_at DESC
        ");
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    public function maximumActiveTripCapacity(int $id): int
    {
        $stmt = $this->pdo->prepare("
            SELECT COALESCE(MAX(t.total_seats), 0)
            FROM trip_assignments a
            JOIN trips t ON t.id = a.trip_id
            WHERE a.vehicle_id = ? AND a.status IN ('pending', 'assigned')
        ");
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }
}
