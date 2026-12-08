<?php
return function (PDO $pdo) {
    $agentId    = (int)$pdo->query("SELECT id FROM users WHERE role = 'agent' LIMIT 1")->fetchColumn();
    $passengers = $pdo->query("SELECT id FROM passengers ORDER BY id")->fetchAll(PDO::FETCH_COLUMN);
    $prices     = $pdo->query("SELECT id, price FROM trips ORDER BY id")->fetchAll(PDO::FETCH_KEY_PAIR);
    $tid        = array_keys($prices);

    // [index passager, date, statut, [[index trajet, places], ...]]
    $bookings = [
        [0, '2026-12-10', 'confirmed', [[2, 2]]],
        [1, '2026-12-11', 'pending',   [[4, 1], [0, 1]]],
        [2, '2026-12-12', 'confirmed', [[6, 3]]],
        [3, '2026-12-12', 'cancelled', [[5, 1]]],
        [4, '2026-12-15', 'pending',   [[7, 2]]],
        [0, '2026-12-20', 'confirmed', [[1, 4]]],
    ];

    $insBooking = $pdo->prepare(
        "INSERT INTO bookings (passenger_id, agent_id, travel_date, status, total) VALUES (?, ?, ?, ?, ?)"
    );
    $insLine = $pdo->prepare(
        "INSERT INTO booking_lines (booking_id, trip_id, seats, unit_price) VALUES (?, ?, ?, ?)"
    );

    foreach ($bookings as $b) {
        $total = 0;
        foreach ($b[3] as $l) { $total += $prices[$tid[$l[0]]] * $l[1]; }
        $insBooking->execute([$passengers[$b[0]], $agentId, $b[1], $b[2], $total]);
        $bookingId = (int)$pdo->lastInsertId();
        foreach ($b[3] as $l) {
            $insLine->execute([$bookingId, $tid[$l[0]], $l[1], $tid[$l[0]] ? $prices[$tid[$l[0]]] : 0]);
        }
    }
};