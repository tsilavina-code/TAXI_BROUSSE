<?php include __DIR__ . '/dashboard-banner.php'; ?>

<h1>Tableau de bord</h1>
<p class="dashboard-intro">Bonjour <strong><?= e($user['name']) ?></strong>, voici l'état de l'activité.</p>

<div class="stats">
    <div class="stat stat-pending">
        <span class="stat-label">Réservations en attente</span>
        <strong class="stat-value"><?= (int)$byStatus['pending'] ?></strong>
    </div>
    <div class="stat stat-confirmed">
        <span class="stat-label">Réservations confirmées</span>
        <strong class="stat-value"><?= (int)$byStatus['confirmed'] ?></strong>
    </div>
    <div class="stat stat-cancelled">
        <span class="stat-label">Réservations annulées</span>
        <strong class="stat-value"><?= (int)$byStatus['cancelled'] ?></strong>
    </div>
    <div class="stat stat-revenue">
        <span class="stat-label">Chiffre d'affaires confirmé</span>
        <strong class="stat-value"><?= number_format($revenue, 0, ',', ' ') ?><span class="stat-unit">Ar</span></strong>
    </div>
    <div class="stat stat-fill">
        <span class="stat-label">Remplissage des départs</span>
        <strong class="stat-value"><?= (int)$fill ?><span class="stat-unit">%</span></strong>
        <span class="stat-progress" role="progressbar" aria-label="Remplissage des départs"
              aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= max(0, min(100, (int)$fill)) ?>">
            <span style="width: <?= max(0, min(100, (int)$fill)) ?>%"></span>
        </span>
        <small class="stat-note"><?= (int)$seats['booked'] ?> places réservées sur <?= (int)$seats['capacity'] ?></small>
    </div>
    <div class="stat stat-clients">
        <span class="stat-label">Clients inscrits</span>
        <strong class="stat-value"><?= (int)$clients ?></strong>
    </div>
</div>

<h2>Activité par catégorie</h2>
<div class="card"><div class="table-wrap"><table>
    <thead><tr><th>Catégorie</th><th>Réservations</th><th>CA confirmé</th></tr></thead>
    <tbody>
    <?php foreach ($byCategory as $row): ?>
        <tr><td><?= e($row['name']) ?></td><td><?= (int)$row['bookings'] ?></td>
            <td><?= number_format((int)$row['revenue'], 0, ',', ' ') ?> Ar</td></tr>
    <?php endforeach; ?>
    </tbody>
</table></div></div>

<h2>Prochains départs</h2>
<div class="card">
<?php if (!$nextTrips): ?>
    <p>Aucun départ programmé.</p>
<?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Trajet</th><th>Départ</th><th>Catégorie</th><th>Places libres</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($nextTrips as $t): ?>
            <tr><td><?= e($t['departure_city']) ?> → <?= e($t['arrival_city']) ?></td>
                <td><?= e($t['departure_datetime']) ?></td>
                <td><?= e($t['category_name']) ?></td>
                <td><?= (int)$t['available_seats'] ?></td>
                <td><a class="btn btn-secondary btn-sm" href="<?= e(url('/trips/' . (int)$t['id'])) ?>">Détails</a></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>
</div>
