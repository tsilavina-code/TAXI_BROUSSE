<?php

return [
    'up' => function (PDO $pdo) {
        $pdo->exec("ALTER TABLE trips ADD COLUMN arrival_datetime DATETIME NULL");
    },

    'down' => function (PDO $pdo) {
        $pdo->exec("ALTER TABLE trips DROP COLUMN arrival_datetime");
    },
];
