<?php
// Usage : php database/migrate.php            (applique les migrations)
//         php database/migrate.php rollback   (annule tout)
require_once __DIR__ . '/../app/config.php';

$pdo = new PDO('sqlite:' . DB_PATH);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

// Mémorise les migrations déjà exécutées
$pdo->exec("CREATE TABLE IF NOT EXISTS migrations (
    name   TEXT PRIMARY KEY,
    ran_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$files = glob(__DIR__ . '/migrations/*.php');
sort($files);
$done = $pdo->query("SELECT name FROM migrations")->fetchAll(PDO::FETCH_COLUMN);

if (($argv[1] ?? '') === 'rollback') {
    $pdo->exec('PRAGMA foreign_keys = OFF');   // on supprime les tables dans l'ordre inverse
    foreach (array_reverse($files) as $file) {
        $name = basename($file);
        if (!in_array($name, $done, true)) { continue; }
        $m = require $file;
        $m['down']($pdo);
        $pdo->prepare("DELETE FROM migrations WHERE name = ?")->execute([$name]);
        echo "↩  $name annulée\n";
    }
    exit(0);
}

foreach ($files as $file) {
    $name = basename($file);
    if (in_array($name, $done, true)) { continue; }
    $m = require $file;
    $m['up']($pdo);
    $pdo->prepare("INSERT INTO migrations (name) VALUES (?)")->execute([$name]);
    echo "✅ $name\n";
}
echo "Migrations à jour.\n";