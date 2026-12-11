<h1>Gestion des chauffeurs</h1>
<p>Enregistrez les chauffeurs et suivez leur disponibilité.</p>

<section class="card">
    <h2>Ajouter un chauffeur</h2>
    <form method="post" action="<?= e(url('/drivers/create')) ?>">
        <?= csrf_field() ?>
        <div class="trip-form-grid">
            <div class="field">
                <label for="first_name">Prénom</label>
                <input id="first_name" name="first_name" required maxlength="100"
                       value="<?= e($values['first_name']) ?>"<?= aria_invalid($errors, 'first_name') ?>>
                <?= field_error($errors, 'first_name') ?>
            </div>
            <div class="field">
                <label for="last_name">Nom</label>
                <input id="last_name" name="last_name" required maxlength="100"
                       value="<?= e($values['last_name']) ?>"<?= aria_invalid($errors, 'last_name') ?>>
                <?= field_error($errors, 'last_name') ?>
            </div>
            <div class="field">
                <label for="phone">Téléphone malgache</label>
                <input id="phone" name="phone" type="tel" required maxlength="20"
                       value="<?= e($values['phone']) ?>"<?= aria_invalid($errors, 'phone') ?>>
                <?= field_error($errors, 'phone') ?>
            </div>
            <div class="field">
                <label for="license_number">Numéro de permis</label>
                <input id="license_number" name="license_number" required maxlength="40"
                       value="<?= e($values['license_number']) ?>"<?= aria_invalid($errors, 'license_number') ?>>
                <?= field_error($errors, 'license_number') ?>
            </div>
            <div class="field">
                <label for="address">Adresse (facultatif)</label>
                <input id="address" name="address" maxlength="250" value="<?= e($values['address']) ?>">
                <?= field_error($errors, 'address') ?>
            </div>
            <div class="field">
                <label for="driver_status">Statut</label>
                <select id="driver_status" name="status">
                    <?php foreach (['available', 'unavailable', 'inactive'] as $status): ?>
                        <option value="<?= e($status) ?>" <?= $values['status'] === $status ? 'selected' : '' ?>>
                            <?= e(status_label($status)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= field_error($errors, 'status') ?>
            </div>
        </div>
        <button class="btn" type="submit">Enregistrer le chauffeur</button>
    </form>
</section>

<section class="card">
    <h2>Chauffeurs enregistrés</h2>
    <?php if (!$drivers): ?>
        <p class="empty-state">Aucun chauffeur n’est enregistré.</p>
    <?php else: ?>
        <div class="table-wrap list-table-wrap">
            <table class="list-table">
                <thead>
                    <tr><th>Chauffeur</th><th>Téléphone</th><th>Permis</th><th>Statut</th><th><span class="visually-hidden">Détails</span></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($drivers as $driver): ?>
                        <tr>
                            <td data-label="Chauffeur"><?= e($driver['first_name'] . ' ' . $driver['last_name']) ?></td>
                            <td data-label="Téléphone"><?= e($driver['phone']) ?></td>
                            <td data-label="Permis"><?= e($driver['license_number']) ?></td>
                            <td data-label="Statut"><span class="badge"><?= e(status_label($driver['status'])) ?></span></td>
                            <td data-label="Action"><a class="btn btn-secondary" href="<?= e(url('/drivers/' . (int)$driver['id'])) ?>">Détails</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
