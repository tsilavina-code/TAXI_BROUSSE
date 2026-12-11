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

Flight::route('GET /profile', ['ProfileController', 'show']);
Flight::route('POST /profile', ['ProfileController', 'update']);
Flight::route('POST /profile/password', ['ProfileController', 'changePassword']);

Flight::route('GET /dashboard', ['DashboardController', 'index']);

Flight::route('GET /admin/users', ['AdminController', 'users']);
Flight::route('GET /admin/users/@id', ['AdminController', 'showUser']);
Flight::route('POST /admin/users/create', ['AdminController', 'createUser']);
Flight::route('POST /admin/users/deactivate', ['AdminController', 'deactivateUser']);

Flight::route('GET /trips', ['TripController', 'index']);
Flight::route('GET /trips/@id', ['TripController', 'show']);
Flight::route('POST /trips/create', ['TripController', 'create']);
Flight::route('POST /trips/arrival', ['TripController', 'saveArrival']);
Flight::route('GET /drivers', ['DriverController', 'index']);
Flight::route('POST /drivers/create', ['DriverController', 'create']);
Flight::route('GET /drivers/@id', ['DriverController', 'show']);
Flight::route('POST /drivers/update', ['DriverController', 'update']);
Flight::route('GET /vehicles', ['VehicleController', 'index']);
Flight::route('POST /vehicles/create', ['VehicleController', 'create']);
Flight::route('GET /vehicles/@id', ['VehicleController', 'show']);
Flight::route('POST /vehicles/update', ['VehicleController', 'update']);
Flight::route('GET /assignments', ['TripAssignmentController', 'index']);
Flight::route('POST /assignments/create', ['TripAssignmentController', 'create']);
Flight::route('POST /assignments/status', ['TripAssignmentController', 'updateStatus']);
Flight::route('GET /bookings', ['BookingController', 'index']);
Flight::route('GET /bookings/@id', ['BookingController', 'show']);
Flight::route('POST /bookings/create', ['BookingController', 'create']);
Flight::route('POST /bookings/status', ['BookingController', 'updateStatus']);

Flight::route('GET /bookings/@id/edit', ['BookingController', 'edit']);
Flight::route('POST /bookings/update', ['BookingController', 'update']);
Flight::route('POST /bookings/delete', ['BookingController', 'delete']);
