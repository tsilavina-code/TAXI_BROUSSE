<?php
// Mots de passe de DÉMONSTRATION uniquement
return function (PDO $pdo) {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Administrateur', 'admin@gmail.com',  password_hash('Admin123!',  PASSWORD_DEFAULT), 'admin']);
    $stmt->execute(['Gérant Rakoto',  'gerant@gmail.com', password_hash('Gerant123!', PASSWORD_DEFAULT), 'manager']);
    $stmt->execute(['Agent Soa',      'agent@gmail.com',  password_hash('Agent123!',  PASSWORD_DEFAULT), 'agent']);
};