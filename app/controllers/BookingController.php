<?php
class BookingController {
    public static function index() {
        require_login();
        $u = current_user();
        $repo = new BookingRepository(Flight::db());
        if (in_array($u['role'], ['admin','gerant','agent'], true)) {
            $bookings = $repo->all();
        } else {
            $bookings = $repo->forUser((int)$u['id']);
        }
        view('bookings/index', ['bookings'=>$bookings, 'role'=>$u['role']], 'Réservations');
    }
    public static function create() {
        require_login();
        csrf_check();
        $u = current_user();
        $tripId = (int)post('trip_id');
        $seats = (int)post('seats');
        $clientId = (int)$u['id'];
        $agentId = null;
        if (in_array($u['role'], ['agent','gerant','admin'], true)) {
            $clientId = (int)post('client_id');
            $client = (new UserRepository(Flight::db()))->find($clientId);
            if (!$client || $client['role'] !== 'client') {
                flash('error', 'Sélectionnez un compte client valide.');
                go('/trips');
            }
            $agentId = (int)$u['id'];
        } elseif ($u['role'] !== 'client') {
            abort(403, 'Accès refusé', 'Ce compte ne peut pas effectuer de réservation.');
        }
        try {
            (new BookingRepository(Flight::db()))->create($clientId, $agentId, $tripId, $seats);
            flash('success', 'Votre réservation a été enregistrée et attend confirmation.');
            go('/bookings');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            go('/trips');
        }
    }
    public static function updateStatus() {
        require_role(['admin','gerant','agent']);
        csrf_check();
        $id = (int)post('id');
        $status = post('status');
        (new BookingRepository(Flight::db()))->updateStatus($id, $status);
        flash('success', 'Statut de la réservation mis à jour.');
        go('/bookings');
    }
}
