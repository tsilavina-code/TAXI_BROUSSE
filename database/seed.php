<?php
// Usage : php database/seed.php
//         php database/seed.php additions
//         php database/seed.php fresh
require_once __DIR__ . '/../app/config.php';

$pdo = new PDO('sqlite:' . DB_PATH);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

if (($argv[1] ?? '') === 'fresh') {
    // Ordre : d'abord les tables enfants, ensuite les tables parentes
    foreach (['trip_assignments', 'booking_lines', 'bookings', 'trips', 'drivers', 'vehicles', 'trip_categories', 'users'] as $table) {
        $pdo->exec("DELETE FROM $table");
    }
    $pdo->exec("DELETE FROM sqlite_sequence");   // remet les id à 1
    echo "🧹 Données effacées\n";
} elseif (($argv[1] ?? '') !== 'additions' && (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() > 0) {
    echo "Des données existent déjà. Utilisez : php database/seed.php fresh\n";
    exit(0);
}

$files = ($argv[1] ?? '') === 'additions'
    ? array_merge(
        glob(__DIR__ . '/seeds/05_*.php'),
        glob(__DIR__ . '/seeds/06_*.php')
    )
    : glob(__DIR__ . '/seeds/*.php');
sort($files);

$pdo->beginTransaction();
try {
    foreach ($files as $file) {
        $seeder = require $file;
        $seeder($pdo);
        echo "🌱 " . basename($file) . "\n";
    }
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;
}
echo ($argv[1] ?? '') === 'additions'
    ? "Données complémentaires chargées sans effacer les données existantes.\n"
    : "Jeu de démonstration chargé.\n";