<?php
// Usage : php database/seed.php          (charge la démo si la base est vide)
//         php database/seed.php fresh    (vide les données puis recharge la démo)
require_once __DIR__ . '/../app/config.php';

$pdo = new PDO('sqlite:' . DB_PATH);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

if (($argv[1] ?? '') === 'fresh') {
    // Ordre : d'abord les tables enfants, ensuite les tables parentes
    foreach (['booking_lines', 'bookings', 'trips', 'trip_categories', 'passengers', 'users'] as $table) {
        $pdo->exec("DELETE FROM $table");
    }
    $pdo->exec("DELETE FROM sqlite_sequence");   // remet les id à 1
    echo "🧹 Données effacées\n";
} elseif ((int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() > 0) {
    echo "Des données existent déjà. Utilisez : php database/seed.php fresh\n";
    exit(0);
}

$files = glob(__DIR__ . '/seeds/*.php');
sort($files);

$pdo->beginTransaction();
foreach ($files as $file) {
    $seeder = require $file;
    $seeder($pdo);
    echo "🌱 " . basename($file) . "\n";
}
$pdo->commit();
echo "Jeu de démonstration chargé.\n";