<?php
class DashboardController {
    public static function index() {
        require_login();
        $u = current_user();

        
        if (!in_array($u['role'], ['admin','gerant','agent'], true)) {
            view('dashboard_client', [], 'Espace client');
            return;
        }

        $repo = new DashboardRepository(Flight::db());
        $seats = $repo->seatsOverview();
        $fill = (int)$seats['capacity'] > 0 ? (int)round($seats['booked'] / $seats['capacity'] * 100) : 0;
        view('dashboard', [
            'user'       => $u,
            'byStatus'   => $repo->bookingsByStatus(),
            'revenue'    => $repo->revenueConfirmed(),
            'seats'      => $seats,
            'fill'       => $fill,
            'clients'    => $repo->clientsCount(),
            'byCategory' => $repo->byCategory(),
            'nextTrips'  => (new TripRepository(Flight::db()))->pageUpcoming(null, 5, 0),
        ], 'Tableau de bord');
    }
}