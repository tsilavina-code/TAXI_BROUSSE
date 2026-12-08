<h1>Trajets disponibles</h1>
<p>Consultez les départs proposés et les places encore disponibles.</p>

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
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
