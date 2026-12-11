<h1>Gestion des véhicules</h1>
<p>Enregistrez le parc de véhicules et leur capacité en places.</p>

<section class="card">
    <h2>Ajouter un véhicule</h2>
    <form method="post" action="<?= e(url('/vehicles/create')) ?>">
        <?= csrf_field() ?>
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
                <input id="vehicle_type" name="vehicle_type" required maxlength="60" placeholder="Minibus, bus…" value="<?= e($values['vehicle_type']) ?>"<?= aria_invalid($errors, 'vehicle_type') ?>>
                <?= field_error($errors, 'vehicle_type') ?>
            </div>
            <div class="field">
                <label for="vehicle_status">Statut</label>
                <select id="vehicle_status" name="status">
                    <?php foreach (['available', 'maintenance', 'unavailable', 'inactive'] as $status): ?>
                        <option value="<?= e($status) ?>" <?= $values['status'] === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= field_error($errors, 'status') ?>
            </div>
        </div>
        <button class="btn" type="submit">Enregistrer le véhicule</button>
    </form>
</section>

<section class="card">
    <h2>Véhicules enregistrés</h2>
    <?php if (!$vehicles): ?>
        <p class="empty-state">Aucun véhicule n’est enregistré.</p>
    <?php else: ?>
        <div class="table-wrap list-table-wrap">
            <table class="list-table">
                <thead><tr><th>Immatriculation</th><th>Véhicule</th><th>Capacité</th><th>Statut</th><th><span class="visually-hidden">Détails</span></th></tr></thead>
                <tbody>
                    <?php foreach ($vehicles as $vehicle): ?>
                        <tr>
                            <td data-label="Immatriculation"><?= e($vehicle['registration']) ?></td>
                            <td data-label="Véhicule"><?= e($vehicle['brand'] . ' ' . $vehicle['model'] . ' · ' . $vehicle['vehicle_type']) ?></td>
                            <td data-label="Capacité"><?= (int)$vehicle['seat_capacity'] ?> places</td>
                            <td data-label="Statut"><span class="badge"><?= e(status_label($vehicle['status'])) ?></span></td>
                            <td data-label="Action"><a class="btn btn-secondary" href="<?= e(url('/vehicles/' . (int)$vehicle['id'])) ?>">Détails</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
