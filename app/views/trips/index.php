<h1>Trajets disponibles</h1>
<p>Consultez les départs proposés et les places encore disponibles.</p>

<div class="card">
    <form method="get" action="<?= e(url('/trips')) ?>" class="actions">
        <label for="q">Recherche</label>
        <input id="q" type="search" name="q" value="<?= e($q) ?>" placeholder="Ville de départ ou d'arrivée">
        <label for="category">Catégorie</label>
        <select id="category" name="category">
            <option value="0">Toutes les catégories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>" <?= $selectedCategory === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Rechercher</button>
        <a class="btn btn-secondary" href="<?= e(url('/trips')) ?>">Réinitialiser</a>
    </form>
    <p><?= (int)$pagination['total'] ?> trajet(s) trouvé(s)</p>
</div>

<?php if ($user && in_array($user['role'], ['admin', 'gerant'], true)): ?>
    <section class="card trip-create">
        <h2>Ajouter un trajet</h2>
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
    </section>
<?php endif; ?>

<?php if (!$trips): ?>
    <div class="card"><p>Aucun trajet disponible pour le moment.</p></div>
<?php else: ?>
    <div class="grid">
    <?php foreach ($trips as $trip): ?>
        <article class="card">
            <span class="badge"><?= e($trip['category_name']) ?></span>
            <h2><?= e($trip['departure_city']) ?> → <?= e($trip['arrival_city']) ?></h2>
            <p><strong>Départ :</strong> <?= e($trip['departure_datetime']) ?></p>
            <p><strong>Prix :</strong> <?= number_format((int)$trip['price'], 0, ',', ' ') ?> Ar / place</p>
            <p><strong>Places disponibles :</strong> <?= (int)$trip['available_seats'] ?></p>
            <?php if ((int)$trip['available_seats'] > 0 && $user && in_array($user['role'], ['client','agent','gerant','admin'], true)): ?>
                <form method="post" action="<?= e(url('/bookings/create')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="trip_id" value="<?= (int)$trip['id'] ?>">
                    <?php if (in_array($user['role'], ['agent','gerant','admin'], true)): ?>
                        <div class="field"><label>Client</label>
                            <select name="client_id" required>
                                <option value="">Choisir un client</option>
                                <?php foreach ($clients as $client): ?>
                                    <option value="<?= (int)$client['id'] ?>"><?= e($client['name']) ?> — <?= e($client['email']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="field"><label>Nombre de places</label><input type="number" name="seats" min="1" max="<?= (int)$trip['available_seats'] ?>" value="1" required></div>
                    <button class="btn" type="submit">Réserver</button>
                </form>
            <?php elseif (!$user): ?>
                <a class="btn" href="<?= e(url('/login')) ?>">Connectez-vous pour réserver</a>
            <?php elseif ((int)$trip['available_seats'] < 1): ?>
                <p class="error">Complet</p>
                <?= pagination_links($pagination, '/bookings') ?>
            <?php endif; ?>
            <?= pagination_links($pagination, '/trips', ['category' => $selectedCategory]) ?>
        </article>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
