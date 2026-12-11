<h1>Affectations des départs</h1>
<p>Chaque affectation vérifie la capacité, la disponibilité et le planning avec 60 minutes de battement.</p>

<section class="card">
    <h2>Affecter un chauffeur et un véhicule</h2>
    <?php if (isset($errors['form'])): ?>
        <p class="error" role="alert"><?= e($errors['form']) ?></p>
    <?php endif; ?>
    <?php if (!$trips): ?>
        <p class="empty-state">Aucun départ prêt à être affecté. Les départs existants doivent d’abord avoir une arrivée prévue enregistrée.</p>
    <?php elseif (!$drivers || !$vehicles): ?>
        <p class="empty-state">Ajoutez au moins un chauffeur et un véhicule disponible avant de créer une affectation.</p>
    <?php else: ?>
        <form method="post" action="<?= e(url('/assignments/create')) ?>">
            <?= csrf_field() ?>
            <div class="trip-form-grid">
                <div class="field">
                    <label for="trip_id">Départ</label>
                    <select id="trip_id" name="trip_id" required<?= aria_invalid($errors, 'trip_id') ?>>
                        <option value="">Choisir un départ</option>
                        <?php foreach ($trips as $trip): ?>
                            <option value="<?= (int)$trip['id'] ?>">
                                <?= e($trip['departure_city'] . ' → ' . $trip['arrival_city'] . ' · ' . $trip['departure_datetime'] . ' · ' . $trip['total_seats'] . ' places') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'trip_id') ?>
                </div>
                <div class="field">
                    <label for="driver_id">Chauffeur</label>
                    <select id="driver_id" name="driver_id" required<?= aria_invalid($errors, 'driver_id') ?>>
                        <option value="">Choisir un chauffeur</option>
                        <?php foreach ($drivers as $driver): ?>
                            <option value="<?= (int)$driver['id'] ?>"><?= e($driver['first_name'] . ' ' . $driver['last_name'] . ' · permis ' . $driver['license_number']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'driver_id') ?>
                </div>
                <div class="field">
                    <label for="vehicle_id">Véhicule</label>
                    <select id="vehicle_id" name="vehicle_id" required<?= aria_invalid($errors, 'vehicle_id') ?>>
                        <option value="">Choisir un véhicule</option>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <option value="<?= (int)$vehicle['id'] ?>">
                                <?= e($vehicle['registration'] . ' · ' . $vehicle['brand'] . ' ' . $vehicle['model'] . ' · ' . $vehicle['seat_capacity'] . ' places') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'vehicle_id') ?>
                </div>
            </div>
            <button class="btn" type="submit">Créer l’affectation</button>
        </form>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Historique des affectations</h2>
    <?php if (!$assignments): ?>
        <p class="empty-state">Aucune affectation enregistrée.</p>
    <?php else: ?>
        <div class="table-wrap list-table-wrap">
            <table class="list-table">
                <thead>
                    <tr><th>Départ</th><th>Horaire</th><th>Chauffeur</th><th>Véhicule</th><th>Statut</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($assignments as $assignment): ?>
                        <tr>
                            <td data-label="Départ"><?= e($assignment['departure_city'] . ' → ' . $assignment['arrival_city']) ?></td>
                            <td data-label="Horaire"><?= e($assignment['departure_datetime']) ?><br><small>Arrivée : <?= e($assignment['arrival_datetime']) ?></small></td>
                            <td data-label="Chauffeur"><?= e($assignment['first_name'] . ' ' . $assignment['last_name']) ?></td>
                            <td data-label="Véhicule"><?= e($assignment['registration'] . ' · ' . $assignment['brand'] . ' ' . $assignment['model']) ?></td>
                            <td data-label="Statut"><span class="badge"><?= e(status_label($assignment['status'])) ?></span></td>
                            <td data-label="Actions">
                                <?php if (in_array($assignment['status'], ['pending', 'assigned'], true)): ?>
                                    <div class="row-actions">
                                        <form method="post" action="<?= e(url('/assignments/status')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= (int)$assignment['id'] ?>">
                                            <input type="hidden" name="status" value="completed">
                                            <button class="btn btn-secondary btn-sm" type="submit">Terminer</button>
                                        </form>
                                        <form method="post" action="<?= e(url('/assignments/status')) ?>" onsubmit="return confirm('Annuler cette affectation ?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= (int)$assignment['id'] ?>">
                                            <input type="hidden" name="status" value="cancelled">
                                            <button class="btn btn-secondary btn-sm" type="submit">Annuler</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span>—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
