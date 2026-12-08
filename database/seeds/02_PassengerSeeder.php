<?php
return function (PDO $pdo) {
    $stmt = $pdo->prepare("INSERT INTO passengers (name, phone, email) VALUES (?, ?, ?)");
    $rows = [
        ['Rakotondrabe Magy',  '0341200001', 'magy@gmail.com'],
        ['Rasoanaivo Fy',      '0341200002', 'fy@gmail.com'],
        ['Randrianarisoa Soa', '0321200003', 'soa@gmail.com'],
        ['Andrianina Miandra', '0331200004', 'miandra@gmail.com'],
        ['Razafy Hery',        '0341200005', 'hery@gmail.com'],
        ['Rabe Lalaina',       '0321200006', 'lalaina@gmail.com'],
    ];
    foreach ($rows as $r) { $stmt->execute($r); }
};