PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- Données fictives de démonstration; remplacez-les avant toute utilisation réelle.
INSERT OR IGNORE INTO users (name, phone, email, password, role) VALUES
    ('Rolland', '0340000001', 'rolland@gmail.com',
     '$2y$12$ldE7kOktjFjpKhrDWUsEvudKvHQo.bW5K./MJIeaETla.5wiffTju', 'admin'),
    ('Rija Rakoto', '0340000002', 'rija@gmail.com',
     '$2y$12$P8hjDQeECivZfaT7GUddxeqoXTuCmsmcOKyba89WPPa9pB/p58QCG', 'gerant'),
    ('Fara Randria', '0340000003', 'fara@gmail.com',
     '$2y$12$2NUJ7AlJcmYZ6Ba6lHCJsu5mE2qF2bQ8NSBGs/pv1S.5wwZff5AnG', 'agent'),
    ('Mamy Andry', '0340000004', 'mamy@gmail.com',
     '$2y$12$GS8PttRO3POVfkyry/kVOe2aG9cU4DLOFVzQJHZUuBeMHq/A/JsBe', 'client');

INSERT OR IGNORE INTO trip_categories (name, description) VALUES
    ('Classique', 'Minibus standard avec sièges classiques'),
    ('Confort', 'Véhicule confortable pour les trajets longue distance'),
    ('VIP', 'Service premium avec places limitées');

INSERT INTO trips (
    category_id,
    departure_city,
    arrival_city,
    departure_datetime,
    arrival_datetime,
    price,
    total_seats
)
SELECT id, 'Antananarivo', 'Antsirabe', '2027-01-15 06:00:00', '2027-01-15 10:30:00', 25000, 20
FROM trip_categories WHERE name = 'Classique';

INSERT INTO trips (
    category_id,
    departure_city,
    arrival_city,
    departure_datetime,
    arrival_datetime,
    price,
    total_seats
)
SELECT id, 'Antananarivo', 'Toamasina', '2027-01-16 05:30:00', '2027-01-16 14:30:00', 45000, 18
FROM trip_categories WHERE name = 'Confort';

INSERT INTO trips (
    category_id,
    departure_city,
    arrival_city,
    departure_datetime,
    arrival_datetime,
    price,
    total_seats
)
SELECT id, 'Antananarivo', 'Fianarantsoa', '2027-01-17 06:00:00', '2027-01-17 15:00:00', 50000, 20
FROM trip_categories WHERE name = 'Classique';

INSERT INTO trips (
    category_id,
    departure_city,
    arrival_city,
    departure_datetime,
    arrival_datetime,
    price,
    total_seats
)
SELECT id, 'Antananarivo', 'Mahajanga', '2027-01-18 04:00:00', '2027-01-18 17:00:00', 65000, 18
FROM trip_categories WHERE name = 'VIP';

INSERT OR IGNORE INTO drivers
    (first_name, last_name, phone, address, license_number, status)
VALUES
    ('Tahina', 'Rakoto', '0340000011', 'Antananarivo', 'PER-ANT-2026-001', 'available'),
    ('Lova', 'Randria', '0340000012', 'Antsirabe', 'PER-ANT-2026-002', 'available');

INSERT OR IGNORE INTO vehicles
    (registration, brand, model, seat_capacity, vehicle_type, status)
VALUES
    ('1234 TAA', 'Toyota', 'Coaster', 20, 'Minibus classique', 'available'),
    ('5678 TBB', 'Mercedes-Benz', 'Sprinter', 18, 'Minibus confort', 'available');

INSERT INTO trip_assignments (trip_id, driver_id, vehicle_id, assigned_by, status)
SELECT
    t.id,
    d.id,
    v.id,
    u.id,
    'assigned'
FROM trips t
JOIN drivers d ON d.license_number = 'PER-ANT-2026-001'
JOIN vehicles v ON v.registration = '1234 TAA' AND v.seat_capacity >= t.total_seats
JOIN users u ON u.role = 'admin'
WHERE t.departure_datetime = '2027-01-15 06:00:00'
  AND t.status = 'scheduled'
  AND t.arrival_datetime IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM trip_assignments a
      WHERE a.trip_id = t.id AND a.status IN ('pending', 'assigned')
  )
LIMIT 1;

INSERT INTO trip_assignments (trip_id, driver_id, vehicle_id, assigned_by, status)
SELECT
    t.id,
    d.id,
    v.id,
    u.id,
    'assigned'
FROM trips t
JOIN drivers d ON d.license_number = 'PER-ANT-2026-002'
JOIN vehicles v ON v.registration = '5678 TBB' AND v.seat_capacity >= t.total_seats
JOIN users u ON u.role = 'admin'
WHERE t.departure_datetime = '2027-01-16 05:30:00'
  AND t.status = 'scheduled'
  AND t.arrival_datetime IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM trip_assignments a
      WHERE a.trip_id = t.id AND a.status IN ('pending', 'assigned')
  )
LIMIT 1;

INSERT INTO bookings (user_id, agent_id, travel_date, status, total)
VALUES (
    (SELECT id FROM users WHERE role = 'client' ORDER BY id LIMIT 1),
    (SELECT id FROM users WHERE role = 'agent' ORDER BY id LIMIT 1),
    '2027-01-15',
    'confirmed',
    50000
);

INSERT INTO booking_lines (booking_id, trip_id, seats, unit_price)
VALUES (
    (SELECT id FROM bookings
     WHERE user_id = (SELECT id FROM users WHERE role = 'client' ORDER BY id LIMIT 1)
       AND travel_date = '2027-01-15' AND status = 'confirmed'
     ORDER BY id DESC LIMIT 1),
    (SELECT id FROM trips WHERE departure_datetime = '2027-01-15 06:00:00' LIMIT 1),
    2,
    25000
);

INSERT INTO bookings (user_id, agent_id, travel_date, status, total)
VALUES (
    (SELECT id FROM users WHERE role = 'client' ORDER BY id LIMIT 1),
    (SELECT id FROM users WHERE role = 'agent' ORDER BY id LIMIT 1),
    '2027-01-16',
    'pending',
    45000
);

INSERT INTO booking_lines (booking_id, trip_id, seats, unit_price)
VALUES (
    (SELECT id FROM bookings
     WHERE user_id = (SELECT id FROM users WHERE role = 'client' ORDER BY id LIMIT 1)
       AND travel_date = '2027-01-16' AND status = 'pending'
     ORDER BY id DESC LIMIT 1),
    (SELECT id FROM trips WHERE departure_datetime = '2027-01-16 05:30:00' LIMIT 1),
    1,
    45000
);

COMMIT;
