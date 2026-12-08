<?php
class BookingRepository {
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function forUser(int $userId): array {
        $stmt = $this->pdo->prepare("SELECT b.*, GROUP_CONCAT(t.departure_city || ' → ' || t.arrival_city, ', ') AS routes,
            GROUP_CONCAT(bl.seats, ', ') AS seats_list
            FROM bookings b
            LEFT JOIN booking_lines bl ON bl.booking_id=b.id
            LEFT JOIN trips t ON t.id=bl.trip_id
            WHERE b.user_id=? AND b.deleted_at IS NULL
            GROUP BY b.id ORDER BY b.created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function all(): array {
        return $this->pdo->query("SELECT b.*, u.name AS client_name, u.email AS client_email,
            a.name AS agent_name,
            GROUP_CONCAT(t.departure_city || ' → ' || t.arrival_city, ', ') AS routes
            FROM bookings b JOIN users u ON u.id=b.user_id
            LEFT JOIN users a ON a.id=b.agent_id
            LEFT JOIN booking_lines bl ON bl.booking_id=b.id
            LEFT JOIN trips t ON t.id=bl.trip_id
            WHERE b.deleted_at IS NULL
            GROUP BY b.id ORDER BY b.created_at DESC")->fetchAll();
    }
    public function create(int $clientId, ?int $agentId, int $tripId, int $seats): int {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("SELECT price, total_seats FROM trips WHERE id=? AND status='scheduled'");
            $stmt->execute([$tripId]);
            $trip = $stmt->fetch();
            if (!$trip) throw new RuntimeException("Ce trajet n'est plus disponible.");
            $check = $this->pdo->prepare("SELECT COALESCE(SUM(bl.seats),0) FROM booking_lines bl JOIN bookings b ON b.id=bl.booking_id WHERE bl.trip_id=? AND b.status IN ('pending','confirmed') AND b.deleted_at IS NULL");
            $check->execute([$tripId]);
            $available = (int)$trip['total_seats'] - (int)$check->fetchColumn();
            if ($seats < 1 || $seats > $available) throw new RuntimeException("Nombre de places indisponible. Places restantes : " . max(0,$available));
            $total = (int)$trip['price'] * $seats;
            $ins = $this->pdo->prepare("INSERT INTO bookings (user_id, agent_id, travel_date, status, total) VALUES (?, ?, date((SELECT departure_datetime FROM trips WHERE id=?)), 'pending', ?)");
            $ins->execute([$clientId, $agentId, $tripId, $total]);
            $bookingId = (int)$this->pdo->lastInsertId();
            $line = $this->pdo->prepare("INSERT INTO booking_lines (booking_id, trip_id, seats, unit_price) VALUES (?, ?, ?, ?)");
            $line->execute([$bookingId, $tripId, $seats, (int)$trip['price']]);
            $this->pdo->commit();
            return $bookingId;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }
    public function updateStatus(int $id, string $status): void {
        if (!in_array($status, ['pending','confirmed','cancelled'], true)) throw new InvalidArgumentException("Statut invalide.");
        $stmt = $this->pdo->prepare("UPDATE bookings SET status=?, updated_at=CURRENT_TIMESTAMP WHERE id=? AND deleted_at IS NULL");
        $stmt->execute([$status, $id]);
    }
}
