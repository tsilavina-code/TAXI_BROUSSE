<h1>Trajets disponibles</h1>
<p>Consultez les départs proposés et les places encore disponibles.</p>

<section class="list-filters" aria-label="Recherche et filtres des trajets">
    <form method="get" action="<?= e(url('/trips')) ?>" class="filter-toolbar">
        <div class="field">
            <label for="q">Rechercher un trajet</label>
            <input id="q" type="search" name="q" value="<?= e($q) ?>" placeholder="Ville de départ ou d’arrivée">
        </div>
        <div class="field">
            <label for="category">Catégorie</label>
            <select id="category" name="category">
                <option value="0">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= $selectedCategory === (int)$cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn" type="submit">Filtrer</button>
        <a class="btn btn-secondary" href="<?= e(url('/trips')) ?>">Effacer les filtres</a>
    </form>
    <p class="list-count"><?= (int)$pagination['total'] ?> trajet(s) trouvé(s)</p>
</section>

<?php if ($user && in_array($user['role'], ['admin', 'gerant'], true)): ?>
    <details class="trip-create-panel"<?= $errors ? ' open' : '' ?>>
        <summary>Ajouter un trajet</summary>
        <div class="trip-create-content">
        <?php if (!$categories): ?>
            <p class="error">Aucune catégorie n’est disponible. Ajoutez d’abord une catégorie de trajet.</p>
        <?php else: ?>
            <form method="post" action="<?= e(url('/trips/create')) ?>">
                <?= csrf_field() ?>
                <div class="trip-form-grid">
                    <div class="field">
                        <label for="category_id">Catégorie</label>
                        <select id="category_id" name="category_id" required<?= aria_invalid($errors, 'category_id') ?>>
                            <option value="">Choisir une catégorie</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int)$category['id'] ?>"
                                    <?= (string)$values['category_id'] === (string)$category['id'] ? 'selected' : '' ?>>
                                    <?= e($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error($errors, 'category_id') ?>
                    </div>
                    <div class="field">
                        <label for="departure_city">Ville de départ</label>
                        <input id="departure_city" name="departure_city" type="text" required maxlength="100"
                               value="<?= e($values['departure_city']) ?>"<?= aria_invalid($errors, 'departure_city') ?>>
                        <?= field_error($errors, 'departure_city') ?>
                    </div>
                    <div class="field">
                        <label for="arrival_city">Ville d’arrivée</label>
                        <input id="arrival_city" name="arrival_city" type="text" required maxlength="100"
                               value="<?= e($values['arrival_city']) ?>"<?= aria_invalid($errors, 'arrival_city') ?>>
                        <?= field_error($errors, 'arrival_city') ?>
                    </div>
                    <div class="field">
                        <label for="departure_datetime">Date et heure de départ</label>
                        <input id="departure_datetime" name="departure_datetime" type="datetime-local" required
                               value="<?= e($values['departure_datetime']) ?>"<?= aria_invalid($errors, 'departure_datetime') ?>>
                        <?= field_error($errors, 'departure_datetime') ?>
                    </div>
                    <div class="field">
                        <label for="arrival_datetime">Date et heure d’arrivée prévue</label>
                        <input id="arrival_datetime" name="arrival_datetime" type="datetime-local" required
                               value="<?= e($values['arrival_datetime']) ?>"<?= aria_invalid($errors, 'arrival_datetime') ?>>
                        <?= field_error($errors, 'arrival_datetime') ?>
                    </div>
                    <div class="field">
                        <label for="price">Tarif par place (Ar)</label>
                        <input id="price" name="price" type="number" min="0" step="1" required
                               value="<?= e($values['price']) ?>"<?= aria_invalid($errors, 'price') ?>>
                        <?= field_error($errors, 'price') ?>
                    </div>
                    <div class="field">
                        <label for="total_seats">Nombre total de places</label>
                        <input id="total_seats" name="total_seats" type="number" min="1" step="1" required
                               value="<?= e($values['total_seats']) ?>"<?= aria_invalid($errors, 'total_seats') ?>>
                        <?= field_error($errors, 'total_seats') ?>
                    </div>
                </div>
                <button class="btn" type="submit">Enregistrer le trajet</button>
                <p class="hint">Le nouveau trajet sera publié avec le statut « programmé ».</p>
            </form>
        <?php endif; ?>
        </div>
    </details>
<?php endif; ?>

<?php if (!$trips): ?>
    <p class="empty-state">Aucun trajet ne correspond à votre recherche.</p>
<?php else: ?>
    <div class="table-wrap list-table-wrap">
        <table class="list-table">
            <thead>
                <tr>
                    <th scope="col">Trajet</th>
                    <th scope="col">Départ</th>
                    <th scope="col">Catégorie</th>
                    <th scope="col">Prix / place</th>
                    <th scope="col">Places disponibles</th>
                    <th scope="col"><span class="visually-hidden">Détails</span></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($trips as $trip): ?>
                <tr>
                    <td data-label="Trajet">
                        <strong><?= e($trip['departure_city']) ?> → <?= e($trip['arrival_city']) ?></strong>
                        <?php if ($trip['assigned_driver_name'] && $trip['assigned_vehicle_registration']): ?>
                            <br><small>Chauffeur : <?= e($trip['assigned_driver_name']) ?> · Véhicule : <?= e($trip['assigned_vehicle_name']) ?> (<?= e($trip['assigned_vehicle_registration']) ?>)</small>
                        <?php else: ?>
                            <br><small>Chauffeur et véhicule à confirmer</small>
                        <?php endif; ?>
                    </td>
                    <td data-label="Départ"><?= e($trip['departure_datetime']) ?></td>
                    <td data-label="Catégorie"><span class="badge"><?= e($trip['category_name']) ?></span></td>
                    <td data-label="Prix / place"><?= number_format((int)$trip['price'], 0, ',', ' ') ?> Ar</td>
                    <td data-label="Places disponibles"><?= (int)$trip['available_seats'] ?></td>
                    <td data-label="Action">
                        <a class="btn btn-secondary" href="<?= e(url('/trips/' . (int)$trip['id'])) ?>">Détails</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= pagination_links($pagination, '/trips', ['category' => $selectedCategory, 'q' => $q]) ?>
<?php endif; ?>
