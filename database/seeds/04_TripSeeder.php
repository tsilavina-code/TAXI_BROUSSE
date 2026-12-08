<?php
return function (PDO $pdo) {
    $cat = $pdo->query("SELECT name, id FROM trip_categories")->fetchAll(PDO::FETCH_KEY_PAIR);
    $stmt = $pdo->prepare(
        "INSERT INTO trips (category_id, name, departure, arrival, price) VALUES (?, ?, ?, ?, ?)"
    );
    $rows = [
        ['Courte distance',  'Tana - Ambatolampy',       'Antananarivo', 'Ambatolampy',   7000],
        ['Courte distance',  'Tana - Moramanga',         'Antananarivo', 'Moramanga',     8000],
        ['Moyenne distance', 'Tana - Antsirabe',         'Antananarivo', 'Antsirabe',    15000],
        ['Moyenne distance', 'Antsirabe - Fianarantsoa', 'Antsirabe',    'Fianarantsoa', 25000],
        ['Longue distance',  'Tana - Toamasina',         'Antananarivo', 'Toamasina',    35000],
        ['Longue distance',  'Tana - Fianarantsoa',      'Antananarivo', 'Fianarantsoa', 40000],
        ['Longue distance',  'Tana - Mahajanga',         'Antananarivo', 'Mahajanga',    50000],
        ['Longue distance',  'Tana - Morondava',         'Antananarivo', 'Morondava',    60000],
    ];
    foreach ($rows as $r) {
        $stmt->execute([$cat[$r[0]], $r[1], $r[2], $r[3], $r[4]]);
    }
};