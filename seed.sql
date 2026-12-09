PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

INSERT OR IGNORE INTO users (name, phone, email, password, role) VALUES
    ('Administrateur', '0340000001', 'admin@gmail.com',
     '$2y$12$RvkFVzWTzCUzw07W7fXP0ucxMcfNEsCLgFBVznfYDhXLKsC3MuH/y', 'admin'),
    ('Responsable agence', '0340000002', 'gerant@gmail.com',
     '$2y$12$HHvewYc4PFme0K2ZVMfYgu/5UbbFDpY0XurY6J9RqsqMVJ3cPwK0e', 'gerant'),
    ('Agent agence', '0340000003', 'agent@gmail.com',
     '$2y$12$dcILk6qvSQyrtqlu6JLf9uV1q7saqtr8fHiWSpP/6ay2KGNgedova', 'agent'),
    ('Client test', '0340000004', 'client@gmail.com',
     '$2y$12$aKJQ8iDbDOnlYUKFe0U3AeljDK.xrnDrKpgMD9Rffv6NNyOziR/mS', 'client');

INSERT OR IGNORE INTO trip_categories (name, description) VALUES
    ('Classique', 'Transport standard'),
    ('Confort', 'Transport avec confort amélioré'),
    ('VIP', 'Transport haut de gamme');

INSERT INTO trips (
    category_id,
    departure_city,
    arrival_city,
    departure_datetime,
    price,
    total_seats
)
SELECT id, 'Antananarivo', 'Antsohihy', '2026-12-10 06:00:00', 60000, 18
FROM trip_categories WHERE name = 'Classique';

INSERT INTO trips (
    category_id,
    departure_city,
    arrival_city,
    departure_datetime,
    price,
    total_seats
)
SELECT id, 'Antananarivo', 'Antsohihy', '2026-12-11 06:00:00', 75000, 15
FROM trip_categories WHERE name = 'Confort';

INSERT INTO trips (
    category_id,
    departure_city,
    arrival_city,
    departure_datetime,
    price,
    total_seats
)
SELECT id, 'Antsohihy', 'Antananarivo', '2026-12-12 06:00:00', 60000, 18
FROM trip_categories WHERE name = 'Classique';

INSERT INTO trips (
    category_id,
    departure_city,
    arrival_city,
    departure_datetime,
    price,
    total_seats
)
SELECT id, 'Antananarivo', 'Antsohihy', '2026-12-13 06:00:00', 90000, 12
FROM trip_categories WHERE name = 'VIP';

INSERT INTO bookings (user_id, agent_id, travel_date, status, total)
VALUES (
    (SELECT id FROM users WHERE role = 'client' ORDER BY id LIMIT 1),
    (SELECT id FROM users WHERE role = 'agent' ORDER BY id LIMIT 1),
    '2026-12-10',
    'confirmed',
    120000
);

INSERT INTO booking_lines (booking_id, trip_id, seats, unit_price)
VALUES (
    (SELECT id FROM bookings
     WHERE user_id = (SELECT id FROM users WHERE role = 'client' ORDER BY id LIMIT 1)
       AND travel_date = '2026-12-10' AND status = 'confirmed'
     ORDER BY id DESC LIMIT 1),
    (SELECT id FROM trips ORDER BY id LIMIT 1),
    2,
    60000
);

INSERT INTO bookings (user_id, agent_id, travel_date, status, total)
VALUES (
    (SELECT id FROM users WHERE role = 'client' ORDER BY id LIMIT 1),
    (SELECT id FROM users WHERE role = 'agent' ORDER BY id LIMIT 1),
    '2026-12-11',
    'pending',
    75000
);

INSERT INTO booking_lines (booking_id, trip_id, seats, unit_price)
VALUES (
    (SELECT id FROM bookings
     WHERE user_id = (SELECT id FROM users WHERE role = 'client' ORDER BY id LIMIT 1)
       AND travel_date = '2026-12-11' AND status = 'pending'
     ORDER BY id DESC LIMIT 1),
    (SELECT id FROM trips ORDER BY id LIMIT 1 OFFSET 1),
    1,
    75000
);

COMMIT;
