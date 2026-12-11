<?php

return function (PDO $pdo) {

    $users = [
        [
            'name' => 'Rolland',
            'phone' => '0340000001',
            'email' => 'rolland@gmail.com',
            'password' => 'Rolland123!',
            'role' => 'admin'
        ],
        [
            'name' => 'Rija Rakoto',
            'phone' => '0340000002',
            'email' => 'rija@gmail.com',
            'password' => 'Rija123!',
            'role' => 'gerant'
        ],
        [
            'name' => 'Fara Randria',
            'phone' => '0340000003',
            'email' => 'fara@gmail.com',
            'password' => 'Fara123!',
            'role' => 'agent'
        ],
        [
            'name' => 'Mamy Andry',
            'phone' => '0340000004',
            'email' => 'mamy@gmail.com',
            'password' => 'Mamy123!',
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