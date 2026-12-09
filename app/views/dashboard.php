<h1>Tableau de bord</h1>
<p>Bonjour <strong><?= e($user['name']) ?></strong>, voici l'état de l'activité.</p>

<div class="stats">
    <div class="stat">Réservations en attente<span class="num"><?= (int)$byStatus['pending'] ?></span></div>
    <div class="stat">Réservations confirmées<span class="num"><?= (int)$byStatus['confirmed'] ?></span></div>
    <div class="stat">Réservations annulées<span class="num"><?= (int)$byStatus['cancelled'] ?></span></div>
    <div class="stat">Chiffre d'affaires confirmé<span class="num"><?= number_format($revenue, 0, ',', ' ') ?> Ar</span></div>
    <div class="stat">Remplissage des départs<span class="num"><?= (int)$fill ?> %</span>
        <small><?= (int)$seats['booked'] ?> places réservées sur <?= (int)$seats['capacity'] ?></small></div>
    <div class="stat">Clients inscrits<span class="num"><?= (int)$clients ?></span></div>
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
        <thead><tr><th>Trajet</th><th>Départ</th><th>Catégorie</th><th>Places libres</th></tr></thead>
        <tbody>
        <?php foreach ($nextTrips as $t): ?>
            <tr><td><?= e($t['departure_city']) ?> → <?= e($t['arrival_city']) ?></td>
                <td><?= e($t['departure_datetime']) ?></td>
                <td><?= e($t['category_name']) ?></td>
                <td><?= (int)$t['available_seats'] ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>
</div>

<div class="actions">
    <a class="btn" href="<?= e(url('/bookings')) ?>">Réservations</a>
    <a class="btn btn-secondary" href="<?= e(url('/trips')) ?>">Trajets</a>
    <?php if ($user['role'] === 'admin'): ?>
        <a class="btn btn-secondary" href="<?= e(url('/admin/users')) ?>">Utilisateurs</a>
    <?php endif; ?>
</div>