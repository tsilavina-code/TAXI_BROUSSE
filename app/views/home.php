<section class="card">
    <h1>Voyagez simplement avec MALAKILAKI</h1>
    <p>Consultez les trajets disponibles et préparez votre prochain voyage.</p>
    <div class="actions">
        <a class="btn" href="<?= e(url('/trips')) ?>">Consulter les trajets</a>
        <?php if (!current_user()): ?><a class="btn btn-secondary" href="<?= e(url('/register')) ?>">Créer un compte client</a><?php endif; ?>
    </div>
</section>
<h2>Prochains départs</h2>
<?php if (!$trips): ?>
    <div class="card"><p>Aucun départ publié pour le moment.</p></div>
<?php else: ?>
    <div class="grid">
    <?php foreach ($trips as $trip): ?>
        <article class="card">
            <span class="badge"><?= e($trip['category_name']) ?></span>
            <h3><?= e($trip['departure_city']) ?> → <?= e($trip['arrival_city']) ?></h3>
            <p><?= e($trip['departure_datetime']) ?></p>
            <?php if ($trip['assigned_driver_name'] && $trip['assigned_vehicle_registration']): ?>
                <p><strong>Chauffeur :</strong> <?= e($trip['assigned_driver_name']) ?></p>
                <p><strong>Véhicule :</strong> <?= e($trip['assigned_vehicle_name']) ?> (<?= e($trip['assigned_vehicle_registration']) ?>)</p>
            <?php else: ?>
                <p class="hint">Chauffeur et véhicule à confirmer.</p>
            <?php endif; ?>
            <p><strong><?= number_format((int)$trip['price'],0,',',' ') ?> Ar</strong> / place</p>
            <a class="btn btn-secondary" href="<?= e(url('/trips/' . (int)$trip['id'])) ?>">Détails</a>
        </article>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
