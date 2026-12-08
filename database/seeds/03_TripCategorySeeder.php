<?php
return function (PDO $pdo) {
    $stmt = $pdo->prepare("INSERT INTO trip_categories (name, description) VALUES (?, ?)");
    $stmt->execute(['Courte distance',  'Trajets de quelques heures autour de la capitale']);
    $stmt->execute(['Moyenne distance', 'Trajets d\'une demi-journée']);
    $stmt->execute(['Longue distance',  'Trajets de plus de six heures']);
};