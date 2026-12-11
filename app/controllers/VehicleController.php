<?php

class VehicleController
{
    private const STATUSES = ['available', 'maintenance', 'unavailable', 'inactive'];

    public static function index()
    {
        require_role(['gerant', 'admin']);
        self::renderIndex();
    }

    public static function show($id)
    {
        require_role(['gerant', 'admin']);
        $repo = new VehicleRepository(Flight::db());
        $vehicle = $repo->find((int) $id);
        if (!$vehicle) {
            abort(404, 'Véhicule introuvable', "Ce véhicule n'existe pas.");
        }
        view('vehicles/show', [
            'vehicle' => $vehicle,
            'history' => $repo->assignmentHistory((int) $id),
            'errors' => [],
            'values' => $vehicle,
        ], 'Fiche véhicule');
    }

    public static function create()
    {
        require_role(['gerant', 'admin']);
        csrf_check();
        $values = self::postedValues();
        $errors = self::validate($values);
        $repo = new VehicleRepository(Flight::db());

        if (!$errors && $repo->registrationExists($values['registration'])) {
            $errors['registration'] = 'Cette immatriculation est déjà enregistrée.';
        }
        if ($errors) {
            self::renderIndex($values, $errors);
            return;
        }

        try {
            $repo->create($values);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors['registration'] = 'Cette immatriculation est déjà enregistrée.';
            self::renderIndex($values, $errors);
            return;
        }

        flash('success', 'Le véhicule a été ajouté.');
        go('/vehicles');
    }

    public static function update()
    {
        require_role(['gerant', 'admin']);
        csrf_check();
        $id = (int) post('id');
        $repo = new VehicleRepository(Flight::db());
        $vehicle = $repo->find($id);
        if (!$vehicle) {
            abort(404, 'Véhicule introuvable', "Ce véhicule n'existe pas.");
        }

        $values = self::postedValues();
        $errors = self::validate($values);
        if (!$errors && $repo->registrationExists($values['registration'], $id)) {
            $errors['registration'] = 'Cette immatriculation est déjà enregistrée.';
        }
        if (
            !$errors
            && (int) $values['seat_capacity'] < $repo->maximumActiveTripCapacity($id)
        ) {
            $errors['seat_capacity'] = 'La capacité ne peut pas être inférieure à celle des départs actuellement affectés.';
        }
        if (
            !$errors
            && $values['status'] !== 'available'
            && $repo->hasActiveAssignment($id)
        ) {
            $errors['status'] = 'Terminez ou annulez les affectations actives avant de rendre ce véhicule indisponible.';
        }
        if ($errors) {
            self::renderShow($id, $values, $errors);
            return;
        }

        try {
            $repo->update($id, $values);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors['registration'] = 'Cette immatriculation est déjà enregistrée.';
            self::renderShow($id, $values, $errors);
            return;
        }

        flash('success', 'Les informations du véhicule ont été mises à jour.');
        go('/vehicles/' . $id);
    }

    private static function postedValues(): array
    {
        return [
            'registration' => strtoupper(trim(post('registration'))),
            'brand' => trim(post('brand')),
            'model' => trim(post('model')),
            'seat_capacity' => post('seat_capacity'),
            'vehicle_type' => trim(post('vehicle_type')),
            'status' => post('status') ?: 'available',
        ];
    }

    private static function validate(array &$values): array
    {
        $errors = [];
        if (!preg_match('/^[A-Z0-9 -]{3,20}$/', $values['registration'])) {
            $errors['registration'] = 'Saisissez une immatriculation valide.';
        }
        foreach (['brand' => 'La marque', 'model' => 'Le modèle', 'vehicle_type' => 'Le type'] as $field => $label) {
            $length = mb_strlen($values[$field]);
            if ($length < 2 || $length > 60) {
                $errors[$field] = $label . ' doit contenir entre 2 et 60 caractères.';
            }
        }
        $capacity = filter_var($values['seat_capacity'], FILTER_VALIDATE_INT);
        if ($capacity === false || $capacity < 1 || $capacity > 100) {
            $errors['seat_capacity'] = 'La capacité doit être comprise entre 1 et 100 places.';
        } else {
            $values['seat_capacity'] = $capacity;
        }
        if (!in_array($values['status'], self::STATUSES, true)) {
            $errors['status'] = 'Statut de véhicule invalide.';
        }
        return $errors;
    }

    private static function renderIndex(array $values = [], array $errors = [])
    {
        $repo = new VehicleRepository(Flight::db());
        view('vehicles/index', [
            'vehicles' => $repo->all(),
            'values' => $values + self::emptyValues(),
            'errors' => $errors,
        ], 'Gestion des véhicules');
    }

    private static function renderShow(int $id, array $values, array $errors)
    {
        $repo = new VehicleRepository(Flight::db());
        view('vehicles/show', [
            'vehicle' => $repo->find($id),
            'history' => $repo->assignmentHistory($id),
            'values' => $values,
            'errors' => $errors,
        ], 'Fiche véhicule');
    }

    private static function emptyValues(): array
    {
        return [
            'registration' => '',
            'brand' => '',
            'model' => '',
            'seat_capacity' => '',
            'vehicle_type' => '',
            'status' => 'available',
        ];
    }
}
