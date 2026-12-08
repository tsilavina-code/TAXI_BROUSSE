<?php
Flight::route('GET /', function () {
    go(current_user() ? '/dashboard' : '/login');
});


Flight::route('GET /register',  ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('GET /login',     ['AuthController', 'showLogin']);
Flight::route('POST /login',    ['AuthController', 'postLogin']);
Flight::route('POST /logout',   ['AuthController', 'logout']);


Flight::route('GET /dashboard', function () {
    require_login();
    view('dashboard', [], 'Tableau de bord');
});