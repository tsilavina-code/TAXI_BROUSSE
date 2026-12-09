<?php
Flight::route('GET /', function () {
    $trips = (new TripRepository(Flight::db()))->allUpcoming();
    view('home', ['trips'=>array_slice($trips, 0, 3)], 'Accueil');
});

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('GET /login', ['AuthController', 'showLogin']);
Flight::route('POST /login', ['AuthController', 'postLogin']);
Flight::route('POST /logout', ['AuthController', 'logout']);

Flight::route('GET /dashboard', function () {
    require_login();
    $u = current_user();
    if ($u['role'] === 'admin') go('/admin/users');
    if (in_array($u['role'], ['agent','gerant'], true)) go('/bookings');
    view('dashboard', [], 'Espace client');
});

Flight::route('GET /admin/users', ['AdminController', 'users']);
Flight::route('POST /admin/users/create', ['AdminController', 'createUser']);
Flight::route('POST /admin/users/deactivate', ['AdminController', 'deactivateUser']);

Flight::route('GET /trips', ['TripController', 'index']);
Flight::route('POST /trips/create', ['TripController', 'create']);
Flight::route('GET /bookings', ['BookingController', 'index']);
Flight::route('POST /bookings/create', ['BookingController', 'create']);
Flight::route('POST /bookings/status', ['BookingController', 'updateStatus']);

Flight::route('GET /bookings/@id/edit', ['BookingController', 'edit']);
Flight::route('POST /bookings/update', ['BookingController', 'update']);
Flight::route('POST /bookings/delete', ['BookingController', 'delete']);
