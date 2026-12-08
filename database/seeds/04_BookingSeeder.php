<?php

return function (PDO $pdo) {

    // Récupération du client
    $clientId = $pdo->query("
        SELECT id
        FROM users
        WHERE role = 'client'
        ORDER BY id
        LIMIT 1
    ")->fetchColumn();

    // Récupération de l'agent
    $agentId = $pdo->query("
        SELECT id
        FROM users
        WHERE role = 'agent'
        ORDER BY id
        LIMIT 1
    ")->fetchColumn();

    // Récupération des trajets
    $trips = $pdo->query("
        SELECT id, price
        FROM trips
        ORDER BY id
    ")->fetchAll(PDO::FETCH_ASSOC);

    if (!$clientId || count($trips) < 2) {
        throw new RuntimeException(
            "Il faut au moins un client et deux trajets pour créer les réservations."
        );
    }

    // Réservations de démonstration
    $bookings = [
        [
            'date' => '2026-12-10',
            'status' => 'confirmed',
            'trip_index' => 0,
            'seats' => 2
        ],
        [
            'date' => '2026-12-11',
            'status' => 'pending',
            'trip_index' => 1,
            'seats' => 1
        ],
    ];

    // Préparation des requêtes
    $insertBooking = $pdo->prepare("
        INSERT INTO bookings (
            user_id,
            agent_id,
            travel_date,
            status,
            total
        )
        VALUES (?, ?, ?, ?, ?)
    ");

    $insertLine = $pdo->prepare("
        INSERT INTO booking_lines (
            booking_id,
            trip_id,
            seats,
            unit_price
        )
        VALUES (?, ?, ?, ?)
    ");

    foreach ($bookings as $booking) {

        $trip = $trips[$booking['trip_index']];

        // Calcul du montant total
        $total = (int) $trip['price'] * $booking['seats'];

        // Création de la réservation
        $insertBooking->execute([
            (int) $clientId,
            $agentId ? (int) $agentId : null,
            $booking['date'],
            $booking['status'],
            $total
        ]);

        $bookingId = (int) $pdo->lastInsertId();

        // Ajout du détail de réservation
        $insertLine->execute([
            $bookingId,
            (int) $trip['id'],
            $booking['seats'],
            (int) $trip['price']
        ]);
    }
};