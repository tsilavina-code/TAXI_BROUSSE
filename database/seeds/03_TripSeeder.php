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
            'arrival' => 'Antsirabe',
            'datetime' => '2027-01-15 06:00:00',
            'arrival_datetime' => '2027-01-15 10:30:00',
            'price' => 25000,
            'seats' => 20
        ],
        [
            'category' => 'Confort',
            'departure' => 'Antananarivo',
            'arrival' => 'Toamasina',
            'datetime' => '2027-01-16 05:30:00',
            'arrival_datetime' => '2027-01-16 14:30:00',
            'price' => 45000,
            'seats' => 18
        ],
        [
            'category' => 'Classique',
            'departure' => 'Antananarivo',
            'arrival' => 'Fianarantsoa',
            'datetime' => '2027-01-17 06:00:00',
            'arrival_datetime' => '2027-01-17 15:00:00',
            'price' => 50000,
            'seats' => 20
        ],
        [
            'category' => 'VIP',
            'departure' => 'Antananarivo',
            'arrival' => 'Mahajanga',
            'datetime' => '2027-01-18 04:00:00',
            'arrival_datetime' => '2027-01-18 17:00:00',
            'price' => 65000,
            'seats' => 18
        ],
    ];

    // Préparation de l'insertion
    $stmt = $pdo->prepare("
        INSERT INTO trips (
            category_id,
            departure_city,
            arrival_city,
            departure_datetime,
            arrival_datetime,
            price,
            total_seats
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)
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
            $trip['arrival_datetime'],
            $trip['price'],
            $trip['seats']
        ]);
    }
};