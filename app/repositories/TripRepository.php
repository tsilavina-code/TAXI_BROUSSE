<?php
class TripRepository {
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function allUpcoming(): array {
        $sql = "SELECT t.*, c.name AS category_name,
                (t.total_seats - COALESCE((
                    SELECT SUM(bl.seats)
                    FROM booking_lines bl
                    JOIN bookings b ON b.id = bl.booking_id
                    WHERE bl.trip_id = t.id AND b.status IN ('pending','confirmed')
                      AND b.deleted_at IS NULL
                ), 0)) AS available_seats
                FROM trips t
                JOIN trip_categories c ON c.id = t.category_id
                WHERE t.status = 'scheduled'
                ORDER BY t.departure_datetime";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function categories(): array {
        return $this->pdo->query("SELECT id, name FROM trip_categories ORDER BY name")->fetchAll();
    }

    public function create(
        int $categoryId,
        string $departureCity,
        string $arrivalCity,
        string $departureDatetime,
        int $price,
        int $totalSeats
    ): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO trips (
                category_id, departure_city, arrival_city, departure_datetime, price, total_seats
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $categoryId,
            $departureCity,
            $arrivalCity,
            $departureDatetime,
            $price,
            $totalSeats,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function find(int $id) {
        $stmt = $this->pdo->prepare("SELECT t.*, c.name AS category_name,
            (t.total_seats - COALESCE((
                SELECT SUM(bl.seats) FROM booking_lines bl
                JOIN bookings b ON b.id = bl.booking_id
                WHERE bl.trip_id = t.id AND b.status IN ('pending','confirmed')
                  AND b.deleted_at IS NULL
            ),0)) AS available_seats
            FROM trips t JOIN trip_categories c ON c.id=t.category_id
            WHERE t.id=? AND t.status='scheduled'");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
