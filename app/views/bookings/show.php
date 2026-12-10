<nav class="breadcrumbs" aria-label="Fil d’Ariane">
    <a href="<?= e(url('/bookings')) ?>">Réservations</a><span aria-hidden="true">/</span>
    <span>Détails n° <?= (int)$booking['id'] ?></span>
</nav>

<h1>Détail de la réservation n° <?= (int)$booking['id'] ?></h1>
<section class="card detail-card">
    <dl class="detail-grid">
        <div><dt>Trajet</dt><dd><?= e($booking['departure_city']) ?> → <?= e($booking['arrival_city']) ?></dd></div>
        <div><dt>Date de départ</dt><dd><?= e($booking['departure_datetime']) ?></dd></div>
        <div><dt>Date de réservation</dt><dd><?= e($booking['travel_date']) ?></dd></div>
        <div><dt>Nombre de places</dt><dd><?= (int)$booking['seats'] ?></dd></div>
        <div><dt>Prix par place</dt><dd><?= number_format((int)$booking['unit_price'], 0, ',', ' ') ?> Ar</dd></div>
        <div><dt>Montant total</dt><dd><?= number_format((int)$booking['total'], 0, ',', ' ') ?> Ar</dd></div>
        <div><dt>Statut</dt><dd><span class="badge"><?= e(status_label($booking['status'])) ?></span></dd></div>
        <?php if (in_array($user['role'], ['admin', 'gerant', 'agent'], true)): ?>
            <div><dt>Client</dt><dd><?= e($booking['client_name']) ?> (<?= e($booking['client_email']) ?>)</dd></div>
            <div><dt>Agent</dt><dd><?= e($booking['agent_name'] ?? 'Réservation directe') ?></dd></div>
        <?php endif; ?>
    </dl>
</section>

<div class="actions">
    <a class="btn btn-secondary" href="<?= e(url('/bookings')) ?>">Retour à la liste</a>
    <?php if ($booking['status'] !== 'cancelled'): ?>
        <a class="btn" href="<?= e(url('/bookings/' . (int)$booking['id'] . '/edit')) ?>">Modifier la réservation</a>
    <?php endif; ?>
</div>
