<?php
class DashboardRepository {
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function bookingsByStatus(): array {
        $out = ['pending' => 0, 'confirmed' => 0, 'cancelled' => 0];
        $rows = $this->pdo->query("SELECT status, COUNT(*) AS n FROM bookings
            WHERE deleted_at IS NULL GROUP BY status")->fetchAll();
        foreach ($rows as $r) $out[$r['status']] = (int)$r['n'];
        return $out;
    }

    public function revenueConfirmed(): int {
        return (int)$this->pdo->query("SELECT COALESCE(SUM(total),0) FROM bookings
            WHERE status='confirmed' AND deleted_at IS NULL")->fetchColumn();
    }

    public function seatsOverview(): array {
        return $this->pdo->query("SELECT COUNT(*) AS trips,
            COALESCE(SUM(t.total_seats),0) AS capacity,
            COALESCE(SUM((SELECT COALESCE(SUM(bl.seats),0) FROM booking_lines bl
                JOIN bookings b ON b.id = bl.booking_id
                WHERE bl.trip_id = t.id AND b.status IN ('pending','confirmed')
                  AND b.deleted_at IS NULL)),0) AS booked
            FROM trips t WHERE t.status = 'scheduled'")->fetch();
    }

    public function clientsCount(): int {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM users
            WHERE role='client' AND deleted_at IS NULL")->fetchColumn();
    }

    public function byCategory(): array {
        return $this->pdo->query("SELECT c.name,
            COUNT(DISTINCT CASE WHEN b.status IN ('pending','confirmed') THEN b.id END) AS bookings,
            COALESCE(SUM(CASE WHEN b.status='confirmed' THEN bl.seats * bl.unit_price END),0) AS revenue
            FROM trip_categories c
            LEFT JOIN trips t ON t.category_id = c.id
            LEFT JOIN booking_lines bl ON bl.trip_id = t.id
            LEFT JOIN bookings b ON b.id = bl.booking_id AND b.deleted_at IS NULL
            GROUP BY c.id ORDER BY c.id")->fetchAll();
    }
}