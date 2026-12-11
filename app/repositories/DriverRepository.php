<?php

class DriverRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        return $this->pdo->query("
            SELECT * FROM drivers ORDER BY last_name, first_name
        ")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM drivers WHERE id = ?");
        $stmt->execute([$id]);
        $driver = $stmt->fetch();
        return $driver ?: null;
    }

    public function licenseExists(string $licenseNumber, ?int $exceptId = null): bool
    {
        $sql = "SELECT 1 FROM drivers WHERE license_number = ?";
        $params = [$licenseNumber];
        if ($exceptId !== null) {
            $sql .= " AND id <> ?";
            $params[] = $exceptId;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $driver): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO drivers (first_name, last_name, phone, address, license_number, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $driver['first_name'],
            $driver['last_name'],
            $driver['phone'],
            $driver['address'],
            $driver['license_number'],
            $driver['status'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $driver): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE drivers
            SET first_name = ?, last_name = ?, phone = ?, address = ?,
                license_number = ?, status = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");
        $stmt->execute([
            $driver['first_name'],
            $driver['last_name'],
            $driver['phone'],
            $driver['address'],
            $driver['license_number'],
            $driver['status'],
            $id,
        ]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException("Chauffeur introuvable.");
        }
    }

    public function hasActiveAssignment(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT 1 FROM trip_assignments
            WHERE driver_id = ? AND status IN ('pending', 'assigned')
        ");
        $stmt->execute([$id]);
        return (bool) $stmt->fetchColumn();
    }

    public function assignmentHistory(int $id): array
    {
        $stmt = $this->pdo->prepare("
            SELECT a.id, a.status, a.assigned_at, t.departure_city, t.arrival_city,
                t.departure_datetime, t.arrival_datetime, v.registration
            FROM trip_assignments a
            JOIN trips t ON t.id = a.trip_id
            JOIN vehicles v ON v.id = a.vehicle_id
            WHERE a.driver_id = ?
            ORDER BY a.assigned_at DESC
        ");
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }
}
