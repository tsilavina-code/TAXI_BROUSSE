<nav class="breadcrumbs" aria-label="Fil d’Ariane">
    <a href="<?= e(url('/drivers')) ?>">Chauffeurs</a><span aria-hidden="true">/</span><span>Détails</span>
</nav>
<h1><?= e($driver['first_name'] . ' ' . $driver['last_name']) ?></h1>

<section class="card detail-card">
    <dl class="detail-grid">
        <div><dt>Téléphone</dt><dd><?= e($driver['phone']) ?></dd></div>
        <div><dt>Permis</dt><dd><?= e($driver['license_number']) ?></dd></div>
        <div><dt>Adresse</dt><dd><?= e($driver['address'] ?: '—') ?></dd></div>
        <div><dt>Statut actuel</dt><dd><span class="badge"><?= e(status_label($driver['status'])) ?></span></dd></div>
        <div><dt>Créé le</dt><dd><?= e($driver['created_at']) ?></dd></div>
        <div><dt>Mis à jour le</dt><dd><?= e($driver['updated_at']) ?></dd></div>
    </dl>
</section>

<section class="card">
    <h2>Modifier le chauffeur</h2>
    <form method="post" action="<?= e(url('/drivers/update')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$driver['id'] ?>">
        <div class="trip-form-grid">
            <div class="field">
                <label for="first_name">Prénom</label>
                <input id="first_name" name="first_name" required maxlength="100" value="<?= e($values['first_name']) ?>"<?= aria_invalid($errors, 'first_name') ?>>
                <?= field_error($errors, 'first_name') ?>
            </div>
            <div class="field">
                <label for="last_name">Nom</label>
                <input id="last_name" name="last_name" required maxlength="100" value="<?= e($values['last_name']) ?>"<?= aria_invalid($errors, 'last_name') ?>>
                <?= field_error($errors, 'last_name') ?>
            </div>
            <div class="field">
                <label for="phone">Téléphone malgache</label>
                <input id="phone" name="phone" type="tel" required maxlength="20" value="<?= e($values['phone']) ?>"<?= aria_invalid($errors, 'phone') ?>>
                <?= field_error($errors, 'phone') ?>
            </div>
            <div class="field">
                <label for="license_number">Numéro de permis</label>
                <input id="license_number" name="license_number" required maxlength="40" value="<?= e($values['license_number']) ?>"<?= aria_invalid($errors, 'license_number') ?>>
                <?= field_error($errors, 'license_number') ?>
            </div>
            <div class="field">
                <label for="address">Adresse (facultatif)</label>
                <input id="address" name="address" maxlength="250" value="<?= e($values['address']) ?>">
                <?= field_error($errors, 'address') ?>
            </div>
            <div class="field">
                <label for="status">Statut</label>
                <select id="status" name="status"<?= aria_invalid($errors, 'status') ?>>
                    <?php foreach (['available', 'unavailable', 'inactive'] as $status): ?>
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
        <p>Aucune affectation enregistrée pour ce chauffeur.</p>
    <?php else: ?>
        <div class="table-wrap list-table-wrap">
            <table class="list-table">
                <thead><tr><th>Trajet</th><th>Départ</th><th>Véhicule</th><th>Statut</th></tr></thead>
                <tbody>
                    <?php foreach ($history as $item): ?>
                        <tr>
                            <td data-label="Trajet"><?= e($item['departure_city'] . ' → ' . $item['arrival_city']) ?></td>
                            <td data-label="Départ"><?= e($item['departure_datetime']) ?></td>
                            <td data-label="Véhicule"><?= e($item['registration']) ?></td>
                            <td data-label="Statut"><span class="badge"><?= e(status_label($item['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<p><a class="btn btn-secondary" href="<?= e(url('/drivers')) ?>">Retour à la liste</a></p>
