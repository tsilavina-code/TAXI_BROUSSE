<nav class="breadcrumbs" aria-label="Fil d’Ariane">
    <a href="<?= e(url('/vehicles')) ?>">Véhicules</a><span aria-hidden="true">/</span><span>Détails</span>
</nav>
<h1><?= e($vehicle['registration']) ?></h1>

<section class="card detail-card">
    <dl class="detail-grid">
        <div><dt>Marque et modèle</dt><dd><?= e($vehicle['brand'] . ' ' . $vehicle['model']) ?></dd></div>
        <div><dt>Type</dt><dd><?= e($vehicle['vehicle_type']) ?></dd></div>
        <div><dt>Capacité</dt><dd><?= (int)$vehicle['seat_capacity'] ?> places</dd></div>
        <div><dt>Statut actuel</dt><dd><span class="badge"><?= e(status_label($vehicle['status'])) ?></span></dd></div>
        <div><dt>Créé le</dt><dd><?= e($vehicle['created_at']) ?></dd></div>
        <div><dt>Mis à jour le</dt><dd><?= e($vehicle['updated_at']) ?></dd></div>
    </dl>
</section>

<section class="card">
    <h2>Modifier le véhicule</h2>
    <form method="post" action="<?= e(url('/vehicles/update')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$vehicle['id'] ?>">
        <div class="trip-form-grid">
            <div class="field">
                <label for="registration">Immatriculation</label>
                <input id="registration" name="registration" required maxlength="20" value="<?= e($values['registration']) ?>"<?= aria_invalid($errors, 'registration') ?>>
                <?= field_error($errors, 'registration') ?>
            </div>
            <div class="field">
                <label for="brand">Marque</label>
                <input id="brand" name="brand" required maxlength="60" value="<?= e($values['brand']) ?>"<?= aria_invalid($errors, 'brand') ?>>
                <?= field_error($errors, 'brand') ?>
            </div>
            <div class="field">
                <label for="model">Modèle</label>
                <input id="model" name="model" required maxlength="60" value="<?= e($values['model']) ?>"<?= aria_invalid($errors, 'model') ?>>
                <?= field_error($errors, 'model') ?>
            </div>
            <div class="field">
                <label for="seat_capacity">Capacité (places)</label>
                <input id="seat_capacity" name="seat_capacity" type="number" min="1" max="100" required value="<?= e($values['seat_capacity']) ?>"<?= aria_invalid($errors, 'seat_capacity') ?>>
                <?= field_error($errors, 'seat_capacity') ?>
            </div>
            <div class="field">
                <label for="vehicle_type">Type de véhicule</label>
                <input id="vehicle_type" name="vehicle_type" required maxlength="60" value="<?= e($values['vehicle_type']) ?>"<?= aria_invalid($errors, 'vehicle_type') ?>>
                <?= field_error($errors, 'vehicle_type') ?>
            </div>
            <div class="field">
                <label for="status">Statut</label>
                <select id="status" name="status"<?= aria_invalid($errors, 'status') ?>>
                    <?php foreach (['available', 'maintenance', 'unavailable', 'inactive'] as $status): ?>
                        <option value="<?= e($status) ?>" <?= $values['status'] === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= field_error($errors, 'status') ?>
            </div>
        </div>
        <button class="btn" type="submit">Enregistrer les modifications</button>
    </form>
</section>

<section class="card">
    <h2>Historique des affectations</h2>
    <?php if (!$history): ?>
        <p>Aucune affectation enregistrée pour ce véhicule.</p>
    <?php else: ?>
        <div class="table-wrap list-table-wrap">
            <table class="list-table">
                <thead><tr><th>Trajet</th><th>Départ</th><th>Chauffeur</th><th>Statut</th></tr></thead>
                <tbody>
                    <?php foreach ($history as $item): ?>
                        <tr>
                            <td data-label="Trajet"><?= e($item['departure_city'] . ' → ' . $item['arrival_city']) ?></td>
                            <td data-label="Départ"><?= e($item['departure_datetime']) ?></td>
                            <td data-label="Chauffeur"><?= e($item['first_name'] . ' ' . $item['last_name']) ?></td>
                            <td data-label="Statut"><span class="badge"><?= e(status_label($item['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<p><a class="btn btn-secondary" href="<?= e(url('/vehicles')) ?>">Retour à la liste</a></p>
