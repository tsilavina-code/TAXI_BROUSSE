<nav class="breadcrumbs" aria-label="Fil d’Ariane">
    <a href="<?= e(url('/trips')) ?>">Trajets</a><span aria-hidden="true">/</span><span>Détails</span>
</nav>

<h1><?= e($trip['departure_city']) ?> → <?= e($trip['arrival_city']) ?></h1>
<section class="card detail-card">
    <span class="badge"><?= e($trip['category_name']) ?></span>
    <dl class="detail-grid">
        <div><dt>Ville de départ</dt><dd><?= e($trip['departure_city']) ?></dd></div>
        <div><dt>Ville d’arrivée</dt><dd><?= e($trip['arrival_city']) ?></dd></div>
        <div><dt>Date et heure</dt><dd><?= e($trip['departure_datetime']) ?></dd></div>
        <div><dt>Tarif par place</dt><dd><?= number_format((int)$trip['price'], 0, ',', ' ') ?> Ar</dd></div>
        <div><dt>Capacité totale</dt><dd><?= (int)$trip['total_seats'] ?> places</dd></div>
        <div><dt>Places disponibles</dt><dd><?= (int)$trip['available_seats'] ?></dd></div>
        <div><dt>Statut</dt><dd>Programmé</dd></div>
    </dl>
</section>

<?php if ((int)$trip['available_seats'] > 0 && $user && in_array($user['role'], ['client', 'agent', 'gerant', 'admin'], true)): ?>
    <section class="card detail-action-card">
        <h2>Réserver des places</h2>
        <form method="post" action="<?= e(url('/bookings/create')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="trip_id" value="<?= (int)$trip['id'] ?>">
            <?php if (in_array($user['role'], ['agent', 'gerant', 'admin'], true)): ?>
                <div class="field">
                    <label for="client_id">Client</label>
                    <select id="client_id" name="client_id" required>
                        <option value="">Choisir un client</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?= (int)$client['id'] ?>"><?= e($client['name']) ?> — <?= e($client['email']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="field">
                <label for="seats">Nombre de places</label>
                <input id="seats" type="number" name="seats" min="1"
                       max="<?= (int)$trip['available_seats'] ?>" value="1" required>
            </div>
            <button class="btn" type="submit">Réserver</button>
        </form>
    </section>
<?php elseif (!$user): ?>
    <p><a class="btn" href="<?= e(url('/login')) ?>">Connectez-vous pour réserver</a></p>
<?php else: ?>
    <p class="availability-full">Ce trajet est complet.</p>
<?php endif; ?>

<p><a class="btn btn-secondary" href="<?= e(url('/trips')) ?>">Retour à la liste des trajets</a></p>
