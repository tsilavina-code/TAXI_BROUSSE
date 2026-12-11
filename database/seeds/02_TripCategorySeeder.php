<?php

return function (PDO $pdo) {

    $categories = [
        [
            'name' => 'Classique',
            'description' => 'Minibus standard avec sièges classiques'
        ],
        [
            'name' => 'Confort',
            'description' => 'Véhicule confortable pour les trajets longue distance'
        ],
        [
            'name' => 'VIP',
            'description' => 'Service premium avec places limitées'
        ],
    ];

    $stmt = $pdo->prepare("
        INSERT OR IGNORE INTO trip_categories
        (name, description)
        VALUES (?, ?)
    ");

    foreach ($categories as $category) {
        $stmt->execute([
            $category['name'],
            $category['description']
        ]);
    }
};