<?php

return function (PDO $pdo) {
    $stmt = $pdo->prepare("
        INSERT OR IGNORE INTO drivers
            (first_name, last_name, phone, address, license_number, status)
        VALUES (?, ?, ?, ?, ?, 'available')
    ");
    $stmt->execute(['Tahina', 'Rakoto', '0340000011', 'Antananarivo', 'PER-ANT-2026-001']);
    $stmt->execute(['Lova', 'Randria', '0340000012', 'Antsirabe', 'PER-ANT-2026-002']);
};
