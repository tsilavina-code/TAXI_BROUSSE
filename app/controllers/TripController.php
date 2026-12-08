<?php
class TripController {
    public static function index() {
        $trips = (new TripRepository(Flight::db()))->allUpcoming();
        $u = current_user();
        $clients = ($u && in_array($u['role'], ['admin','gerant','agent'], true))
            ? (new UserRepository(Flight::db()))->allByRole('client') : [];
        view('trips/index', ['trips'=>$trips, 'user'=>$u, 'clients'=>$clients], 'Trajets disponibles');
    }
}
