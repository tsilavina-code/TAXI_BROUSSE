<?php

return function (PDO $pdo) {

    $users = [
        [
            'name' => 'Administrateur',
            'phone' => '0340000001',
            'email' => 'admin@malakilaki.mg',
            'password' => 'Admin123!',
            'role' => 'admin'
        ],
        [
            'name' => 'Responsable agence',
            'phone' => '0340000002',
            'email' => 'gerant@malakilaki.mg',
            'password' => 'Gerant123!',
            'role' => 'gerant'
        ],
        [
            'name' => 'Agent agence',
            'phone' => '0340000003',
            'email' => 'agent@malakilaki.mg',
            'password' => 'Agent123!',
            'role' => 'agent'
        ],
        [
            'name' => 'Client test',
            'phone' => '0340000004',
            'email' => 'client@malakilaki.mg',
            'password' => 'Client123!',
            'role' => 'client'
        ],
    ];

    $stmt = $pdo->prepare("
        INSERT OR IGNORE INTO users
        (name, phone, email, password, role)
        VALUES (?, ?, ?, ?, ?)
    ");

    foreach ($users as $user) {
        $stmt->execute([
            $user['name'],
            $user['phone'],
            $user['email'],
            password_hash($user['password'], PASSWORD_DEFAULT),
            $user['role']
        ]);
    }
};