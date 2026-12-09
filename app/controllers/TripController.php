<?php
class TripController {
    public static function index() {
        $repo = new TripRepository(Flight::db());
    
        $categories = $repo->categories();
    
        $categoryId = (int)($_GET['category'] ?? 0);
    
        if (!in_array($categoryId, array_map('intval', array_column($categories, 'id')), true)) {
            $categoryId = 0;
        }
    
        $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 50);
    
        $pagination = paginate(
            $repo->countUpcoming($categoryId ?: null, $q),
            6
        );
    
        $trips = $repo->pageUpcoming(
            $categoryId ?: null,
            $pagination['per_page'],
            $pagination['offset'],
            $q
        );
    
        $u = current_user();
    
        $clients = ($u && in_array($u['role'], ['admin', 'gerant', 'agent'], true))
            ? (new UserRepository(Flight::db()))->allByRole('client')
            : [];
    
        view('trips/index', [
            'trips' => $trips,
            'user' => $u,
            'clients' => $clients,
            'categories' => $categories,
            'selectedCategory' => $categoryId,
            'q' => $q,
            'pagination' => $pagination,
    
            
            'errors' => [],
            'values' => [
                'category_id' => '',
                'departure_city' => '',
                'arrival_city' => '',
                'departure_datetime' => '',
                'price' => '',
                'total_seats' => '',
            ],
        ], 'Trajets disponibles');
    }

    public static function create() {
        require_role(['admin', 'gerant']);
        csrf_check();

        $repo = new TripRepository(Flight::db());
        $values = [
            'category_id' => post('category_id'),
            'departure_city' => trim(post('departure_city')),
            'arrival_city' => trim(post('arrival_city')),
            'departure_datetime' => post('departure_datetime'),
            'price' => post('price'),
            'total_seats' => post('total_seats'),
        ];
        $errors = [];

        if (mb_strlen($values['departure_city']) < 2 || mb_strlen($values['departure_city']) > 100) {
            $errors['departure_city'] = 'La ville de départ doit contenir entre 2 et 100 caractères.';
        }
        if (mb_strlen($values['arrival_city']) < 2 || mb_strlen($values['arrival_city']) > 100) {
            $errors['arrival_city'] = 'La ville d’arrivée doit contenir entre 2 et 100 caractères.';
        } elseif (mb_strtolower($values['departure_city']) === mb_strtolower($values['arrival_city'])) {
            $errors['arrival_city'] = 'La ville d’arrivée doit être différente de la ville de départ.';
        }

        $categoryId = filter_var($values['category_id'], FILTER_VALIDATE_INT);
        $categoryIds = array_map('intval', array_column($repo->categories(), 'id'));
        if ($categoryId === false || !in_array($categoryId, $categoryIds, true)) {
            $errors['category_id'] = 'Sélectionnez une catégorie valide.';
        }

        $departure = DateTime::createFromFormat('Y-m-d\TH:i', $values['departure_datetime']);
        $dateErrors = DateTime::getLastErrors();
        if (
            !$departure
            || $departure->format('Y-m-d\TH:i') !== $values['departure_datetime']
            || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
        ) {
            $errors['departure_datetime'] = 'Saisissez une date et une heure de départ valides.';
        }

        $price = filter_var($values['price'], FILTER_VALIDATE_INT);
        if ($price === false || $price < 0) {
            $errors['price'] = 'Le tarif doit être un nombre entier positif ou nul.';
        }

        $totalSeats = filter_var($values['total_seats'], FILTER_VALIDATE_INT);
        if ($totalSeats === false || $totalSeats < 1) {
            $errors['total_seats'] = 'Le nombre de places doit être au moins égal à 1.';
        }

        if ($errors) {
            self::renderIndex($values, $errors);
            return;
        }

        $repo->create(
            (int) $categoryId,
            $values['departure_city'],
            $values['arrival_city'],
            $departure->format('Y-m-d H:i:s'),
            (int) $price,
            (int) $totalSeats
        );

        flash('success', 'Le trajet a été créé avec succès.');
        go('/trips');
    }

    private static function renderIndex(array $values = [], array $errors = []) {
        $repo = new TripRepository(Flight::db());
        $trips = $repo->allUpcoming();
        $u = current_user();
        $clients = ($u && in_array($u['role'], ['admin','gerant','agent'], true))
            ? (new UserRepository(Flight::db()))->allByRole('client') : [];
        view('trips/index', [
            'trips' => $trips,
            'user' => $u,
            'clients' => $clients,
            'categories' => $repo->categories(),
            'values' => $values + [
                'category_id' => '',
                'departure_city' => '',
                'arrival_city' => '',
                'departure_datetime' => '',
                'price' => '',
                'total_seats' => '',
            ],
            'errors' => $errors,
        ], 'Trajets disponibles');
    }
}
