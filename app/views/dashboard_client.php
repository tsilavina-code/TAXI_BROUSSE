<?php $u = current_user(); ?>
<?php include __DIR__ . '/dashboard-banner.php'; ?>
<h1>Espace client</h1>
<div class="card">
    <p>Bonjour <strong><?= e($u['name']) ?></strong>.</p>
    <p>Bienvenue dans votre espace client MALAKILAKI. Vous pouvez consulter les trajets et suivre vos réservations.</p>
    <div class="actions">
        <a class="btn" href="<?= e(url('/trips')) ?>">Voir les trajets</a>
        <a class="btn btn-secondary" href="<?= e(url('/bookings')) ?>">Mes réservations</a>
    </div>
</div>