<?php

class DriverController
{
    private const STATUSES = ['available', 'unavailable', 'inactive'];

    public static function index()
    {
        require_role(['gerant', 'admin']);
        self::renderIndex();
    }

    public static function show($id)
    {
        require_role(['gerant', 'admin']);
        $repo = new DriverRepository(Flight::db());
        $driver = $repo->find((int) $id);
        if (!$driver) {
            abort(404, 'Chauffeur introuvable', "Ce chauffeur n'existe pas.");
        }

        view('drivers/show', [
            'driver' => $driver,
            'history' => $repo->assignmentHistory((int) $id),
            'errors' => [],
            'values' => $driver,
        ], 'Fiche chauffeur');
    }

    public static function create()
    {
        require_role(['gerant', 'admin']);
        csrf_check();
        $values = self::postedValues();
        $errors = self::validate($values);
        $repo = new DriverRepository(Flight::db());

        if (!$errors && $repo->licenseExists($values['license_number'])) {
            $errors['license_number'] = 'Ce numéro de permis est déjà utilisé.';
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
            $errors['license_number'] = 'Ce numéro de permis est déjà utilisé.';
            self::renderIndex($values, $errors);
            return;
        }

        flash('success', 'Le chauffeur a été ajouté.');
        go('/drivers');
    }

    public static function update()
    {
        require_role(['gerant', 'admin']);
        csrf_check();
        $id = (int) post('id');
        $repo = new DriverRepository(Flight::db());
        $driver = $repo->find($id);
        if (!$driver) {
            abort(404, 'Chauffeur introuvable', "Ce chauffeur n'existe pas.");
        }

        $values = self::postedValues();
        $errors = self::validate($values);
        if (!$errors && $repo->licenseExists($values['license_number'], $id)) {
            $errors['license_number'] = 'Ce numéro de permis est déjà utilisé.';
        }
        if (
            !$errors
            && $values['status'] !== 'available'
            && $repo->hasActiveAssignment($id)
        ) {
            $errors['status'] = 'Terminez ou annulez les affectations actives avant de rendre ce chauffeur indisponible.';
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
            $errors['license_number'] = 'Ce numéro de permis est déjà utilisé.';
            self::renderShow($id, $values, $errors);
            return;
        }

        flash('success', 'Les informations du chauffeur ont été mises à jour.');
        go('/drivers/' . $id);
    }

    private static function postedValues(): array
    {
        return [
            'first_name' => trim(post('first_name')),
            'last_name' => trim(post('last_name')),
            'phone' => trim(post('phone')),
            'address' => trim(post('address')),
            'license_number' => strtoupper(trim(post('license_number'))),
            'status' => post('status') ?: 'available',
        ];
    }

    private static function validate(array &$values): array
    {
        $errors = [];
        foreach (['first_name' => 'Le prénom', 'last_name' => 'Le nom'] as $field => $label) {
            $length = mb_strlen($values[$field]);
            if ($length < 2 || $length > 100) {
                $errors[$field] = $label . ' doit contenir entre 2 et 100 caractères.';
            }
        }

        $phone = Validator::normalizeMadagascarPhone($values['phone']);
        if ($phone === null) {
            $errors['phone'] = 'Saisissez un numéro mobile malgache valide.';
        } else {
            $values['phone'] = $phone;
        }

        if ($values['address'] !== '' && mb_strlen($values['address']) > 250) {
            $errors['address'] = "L'adresse ne doit pas dépasser 250 caractères.";
        }
        if (
            !preg_match('/^[A-Z0-9][A-Z0-9 .\/-]{2,39}$/', $values['license_number'])
        ) {
            $errors['license_number'] = 'Saisissez un numéro de permis valide.';
        }
        if (!in_array($values['status'], self::STATUSES, true)) {
            $errors['status'] = 'Statut de chauffeur invalide.';
        }
        return $errors;
    }

    private static function renderIndex(array $values = [], array $errors = [])
    {
        $repo = new DriverRepository(Flight::db());
        view('drivers/index', [
            'drivers' => $repo->all(),
            'values' => $values + self::emptyValues(),
            'errors' => $errors,
        ], 'Gestion des chauffeurs');
    }

    private static function renderShow(int $id, array $values, array $errors)
    {
        $repo = new DriverRepository(Flight::db());
        view('drivers/show', [
            'driver' => $repo->find($id),
            'history' => $repo->assignmentHistory($id),
            'values' => $values,
            'errors' => $errors,
        ], 'Fiche chauffeur');
    }

    private static function emptyValues(): array
    {
        return [
            'first_name' => '',
            'last_name' => '',
            'phone' => '',
            'address' => '',
            'license_number' => '',
            'status' => 'available',
        ];
    }
}
