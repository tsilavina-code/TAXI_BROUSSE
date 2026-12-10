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
        $pagination = paginate(count($bookings), 10);      // 10 réservations par page
        $bookings = array_slice($bookings, $pagination['offset'], $pagination['per_page']);
        view('bookings/index', ['bookings'=>$bookings, 'role'=>$u['role'], 'pagination'=>$pagination], 'Réservations');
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

    private static function loadAllowed(int $id): array {
        require_login();
        $u = current_user();
        $b = (new BookingRepository(Flight::db()))->find($id);
        if (!$b) abort(404, 'Réservation introuvable', "Cette réservation n'existe pas.");
        $isStaff = in_array($u['role'], ['admin','gerant','agent'], true);
        if (!$isStaff && (int)$b['user_id'] !== (int)$u['id']) {
            abort(403, 'Accès refusé', "Cette réservation ne vous appartient pas.");
        }
        return $b;
    }

    public static function show($id) {
        $booking = self::loadAllowed((int) $id);
        view('bookings/show', [
            'booking' => $booking,
            'user' => current_user(),
        ], 'Détails de la réservation');
    }
    
    public static function edit($id) {
        $b = self::loadAllowed((int)$id);
        if ($b['status'] === 'cancelled') {
            flash('error', 'Une réservation annulée ne peut plus être modifiée.');
            go('/bookings');
        }
        $trips = (new BookingRepository(Flight::db()))->alternativeTrips((int)$b['id']);
        view('bookings/edit', ['booking' => $b, 'trips' => $trips], 'Modifier la réservation');
    }
    
    public static function update() {
        require_login();
        csrf_check();
        $id = (int)post('id');
        self::loadAllowed($id);
        $u = current_user();
        $isClient = !in_array($u['role'], ['admin','gerant','agent'], true);
        try {
            (new BookingRepository(Flight::db()))->update($id, (int)post('trip_id'), (int)post('seats'), $isClient);
            flash('success', $isClient
                ? 'Réservation modifiée. Elle attend une nouvelle confirmation.'
                : 'La réservation a été modifiée.');
            go('/bookings');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            go('/bookings/' . $id . '/edit');
        }
    }
    
    public static function delete() {
        require_login();
        csrf_check();
        $id = (int)post('id');
        self::loadAllowed($id);
        (new BookingRepository(Flight::db()))->softDelete($id);
        flash('success', 'La réservation a été supprimée.');
        go('/bookings');
    }
}
