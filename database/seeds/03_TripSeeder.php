<?php

return function (PDO $pdo) {

    // Récupération des catégories
    $categories = $pdo->query("
        SELECT name, id
        FROM trip_categories
    ")->fetchAll(PDO::FETCH_KEY_PAIR);

    // Données des trajets
    $trips = [
        [
            'category' => 'Classique',
            'departure' => 'Antananarivo',
            'arrival' => 'Antsohihy',
            'datetime' => '2026-12-10 06:00:00',
            'price' => 60000,
            'seats' => 18
        ],
        [
            'category' => 'Confort',
            'departure' => 'Antananarivo',
            'arrival' => 'Antsohihy',
            'datetime' => '2026-12-11 06:00:00',
            'price' => 75000,
            'seats' => 15
        ],
        [
            'category' => 'Classique',
            'departure' => 'Antsohihy',
            'arrival' => 'Antananarivo',
            'datetime' => '2026-12-12 06:00:00',
            'price' => 60000,
            'seats' => 18
        ],
        [
            'category' => 'VIP',
            'departure' => 'Antananarivo',
            'arrival' => 'Antsohihy',
            'datetime' => '2026-12-13 06:00:00',
            'price' => 90000,
            'seats' => 12
        ],
    ];

    // Préparation de l'insertion
    $stmt = $pdo->prepare("
        INSERT INTO trips (
            category_id,
            departure_city,
            arrival_city,
            departure_datetime,
            price,
            total_seats
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($trips as $trip) {

        // Vérification de la catégorie
        if (!isset($categories[$trip['category']])) {
            throw new RuntimeException(
                'Catégorie introuvable : ' . $trip['category']
            );
        }

        $stmt->execute([
            $categories[$trip['category']],
            $trip['departure'],
            $trip['arrival'],
            $trip['datetime'],
            $trip['price'],
            $trip['seats']
        ]);
    }
};