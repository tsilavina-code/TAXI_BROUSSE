<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/middleware.php';
require_once __DIR__ . '/Validator.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/TripRepository.php';
require_once __DIR__ . '/repositories/DriverRepository.php';
require_once __DIR__ . '/repositories/VehicleRepository.php';
require_once __DIR__ . '/repositories/TripAssignmentRepository.php';
require_once __DIR__ . '/repositories/BookingRepository.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProfileController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/TripController.php';
require_once __DIR__ . '/controllers/DriverController.php';
require_once __DIR__ . '/controllers/VehicleController.php';
require_once __DIR__ . '/controllers/TripAssignmentController.php';
require_once __DIR__ . '/controllers/BookingController.php';
require_once __DIR__ . '/repositories/DashboardRepository.php';
require_once __DIR__ . '/controllers/DashboardController.php';

define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

$tmp = __DIR__ . '/../tmp';
if (!is_dir($tmp)) mkdir($tmp, 0777, true);
session_save_path($tmp);
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

Flight::register('db', 'PDO', ['sqlite:' . DB_PATH], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});
Flight::set('flight.views.path', __DIR__ . '/views');

Flight::map('notFound', function () {
    show_error(404, 'Page introuvable', "L'adresse demandée n'existe pas.");
});
Flight::map('error', function (Throwable $e) {
    error_log($e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    show_error(500, 'Une erreur est survenue', 'Veuillez réessayer dans un instant.');
});
require_once __DIR__ . '/routes.php';
