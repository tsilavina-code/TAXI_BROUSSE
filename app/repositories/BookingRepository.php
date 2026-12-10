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

    public function find(int $id) {
        $stmt = $this->pdo->prepare("SELECT b.*, bl.id AS line_id, bl.trip_id, bl.seats, bl.unit_price,
            t.departure_city, t.arrival_city, t.departure_datetime, t.total_seats,
            u.name AS client_name, u.email AS client_email, a.name AS agent_name
            FROM bookings b
            JOIN booking_lines bl ON bl.booking_id=b.id
            JOIN trips t ON t.id=bl.trip_id
            JOIN users u ON u.id=b.user_id
            LEFT JOIN users a ON a.id=b.agent_id
            WHERE b.id=? AND b.deleted_at IS NULL");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Départs proposés : même ligne que la réservation, à venir, avec places libres
    // (la réservation en cours est exclue du calcul des places prises)
    public function alternativeTrips(int $bookingId): array {
        $stmt = $this->pdo->prepare("SELECT t2.*,
            (t2.total_seats - COALESCE((SELECT SUM(bl.seats) FROM booking_lines bl
                JOIN bookings b ON b.id=bl.booking_id
                WHERE bl.trip_id=t2.id AND b.id<>? AND b.status IN ('pending','confirmed')
                  AND b.deleted_at IS NULL), 0)) AS available_seats
            FROM bookings bk
            JOIN booking_lines l ON l.booking_id=bk.id
            JOIN trips t1 ON t1.id=l.trip_id
            JOIN trips t2 ON t2.departure_city=t1.departure_city AND t2.arrival_city=t1.arrival_city
            WHERE bk.id=? AND t2.status='scheduled'
              AND (t2.id=t1.id OR t2.departure_datetime >= datetime('now','localtime'))
            ORDER BY t2.departure_datetime");
        $stmt->execute([$bookingId, $bookingId]);
        return $stmt->fetchAll();
    }
    
    public function update(int $id, int $tripId, int $seats, bool $resetToPending): void {
        $this->pdo->beginTransaction();
        try {
            $b = $this->find($id);
            if (!$b) throw new RuntimeException("Réservation introuvable.");
            if ($b['status'] === 'cancelled') throw new RuntimeException("Une réservation annulée ne peut plus être modifiée.");
    
            // On ne fait pas confiance au formulaire : on revérifie le départ choisi
            $t = $this->pdo->prepare("SELECT price, total_seats, departure_city, arrival_city
                FROM trips WHERE id=? AND status='scheduled'");
            $t->execute([$tripId]);
            $trip = $t->fetch();
            if (!$trip || $trip['departure_city'] !== $b['departure_city'] || $trip['arrival_city'] !== $b['arrival_city']) {
                throw new RuntimeException("Ce départ n'est pas disponible pour ce trajet.");
            }
    
            $check = $this->pdo->prepare("SELECT COALESCE(SUM(bl.seats),0) FROM booking_lines bl
                JOIN bookings x ON x.id=bl.booking_id
                WHERE bl.trip_id=? AND x.id<>? AND x.status IN ('pending','confirmed') AND x.deleted_at IS NULL");
            $check->execute([$tripId, $id]);
            $available = (int)$trip['total_seats'] - (int)$check->fetchColumn();
            if ($seats < 1 || $seats > $available) {
                throw new RuntimeException("Nombre de places indisponible. Places restantes : " . max(0, $available));
            }
    
            $price = (int)$trip['price'];
            $this->pdo->prepare("UPDATE booking_lines SET trip_id=?, seats=?, unit_price=? WHERE id=?")
                ->execute([$tripId, $seats, $price, (int)$b['line_id']]);
            $status = $resetToPending ? 'pending' : $b['status'];
            $this->pdo->prepare("UPDATE bookings SET travel_date=date((SELECT departure_datetime FROM trips WHERE id=?)),
                total=?, status=?, updated_at=CURRENT_TIMESTAMP WHERE id=?")
                ->execute([$tripId, $price * $seats, $status, $id]);
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }
    
    public function softDelete(int $id): void {
        $stmt = $this->pdo->prepare("UPDATE bookings SET deleted_at=CURRENT_TIMESTAMP, updated_at=CURRENT_TIMESTAMP
            WHERE id=? AND deleted_at IS NULL");
        $stmt->execute([$id]);
    }
}
