<?php

return function (PDO $pdo) {

    $categories = [
        [
            'name' => 'Classique',
            'description' => 'Transport standard'
        ],
        [
            'name' => 'Confort',
            'description' => 'Transport avec confort amélioré'
        ],
        [
            'name' => 'VIP',
            'description' => 'Transport haut de gamme'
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