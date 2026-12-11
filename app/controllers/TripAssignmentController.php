<?php

class TripAssignmentController
{
    public static function index()
    {
        require_role(['gerant', 'admin']);
        self::renderIndex();
    }

    public static function create()
    {
        require_role(['gerant', 'admin']);
        csrf_check();

        $tripId = filter_var(post('trip_id'), FILTER_VALIDATE_INT);
        $driverId = filter_var(post('driver_id'), FILTER_VALIDATE_INT);
        $vehicleId = filter_var(post('vehicle_id'), FILTER_VALIDATE_INT);
        $errors = [];
        if ($tripId === false || $tripId < 1) {
            $errors['trip_id'] = 'Sélectionnez un départ valide.';
        }
        if ($driverId === false || $driverId < 1) {
            $errors['driver_id'] = 'Sélectionnez un chauffeur valide.';
        }
        if ($vehicleId === false || $vehicleId < 1) {
            $errors['vehicle_id'] = 'Sélectionnez un véhicule valide.';
        }
        if ($errors) {
            self::renderIndex($errors);
            return;
        }

        try {
            (new TripAssignmentRepository(Flight::db()))->create(
                (int) $tripId,
                (int) $driverId,
                (int) $vehicleId,
                (int) current_user()['id']
            );
        } catch (RuntimeException $e) {
            $errors['form'] = $e->getMessage();
            self::renderIndex($errors);
            return;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors['form'] = 'Ce départ possède déjà une affectation active ou les ressources ne sont plus disponibles.';
            self::renderIndex($errors);
            return;
        }

        flash('success', 'Le chauffeur et le véhicule ont été affectés au départ.');
        go('/assignments');
    }

    public static function updateStatus()
    {
        require_role(['gerant', 'admin']);
        csrf_check();

        $id = filter_var(post('id'), FILTER_VALIDATE_INT);
        $status = post('status');
        if ($id === false || $id < 1 || !in_array($status, ['completed', 'cancelled'], true)) {
            flash('error', 'Les informations de clôture de l’affectation sont invalides.');
            go('/assignments');
        }

        try {
            (new TripAssignmentRepository(Flight::db()))->updateStatus((int) $id, $status);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            go('/assignments');
        } catch (InvalidArgumentException $e) {
            flash('error', $e->getMessage());
            go('/assignments');
        }

        flash('success', $status === 'completed'
            ? 'Le départ a été marqué comme terminé.'
            : 'L’affectation a été annulée.');
        go('/assignments');
    }

    private static function renderIndex(array $errors = [])
    {
        $repo = new TripAssignmentRepository(Flight::db());
        view('assignments/index', [
            'assignments' => $repo->all(),
            'trips' => $repo->availableTrips(),
            'drivers' => $repo->availableDrivers(),
            'vehicles' => $repo->availableVehicles(),
            'errors' => $errors,
        ], 'Affectations des départs');
    }
}
