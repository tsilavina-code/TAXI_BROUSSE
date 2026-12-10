<h1>Réservations</h1>
<div class="card">
    <?php if (!$bookings): ?>
        <p>Aucune réservation pour le moment.</p>
    <?php else: ?>
    <div class="table-wrap"><table>
        <thead>
            <tr>
                <?php if (in_array($role, ['admin','gerant','agent'], true)): ?><th>Client</th><?php endif; ?>
                <th>Trajet</th><th>Date</th><th>Total</th><th>Statut</th>
                <?php if (in_array($role, ['admin','gerant','agent'], true)): ?><th>Modifier le statut</th><?php endif; ?>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($bookings as $booking): ?>
            <tr>
                <?php if (in_array($role, ['admin','gerant','agent'], true)): ?><td><?= e($booking['client_name']) ?></td><?php endif; ?>
                <td><?= e($booking['routes'] ?? '—') ?></td>
                <td><?= e($booking['travel_date']) ?></td>
                <td><?= number_format((int)$booking['total'], 0, ',', ' ') ?> Ar</td>
                <td><?= e(status_label($booking['status'])) ?></td>
                <?php if (in_array($role, ['admin','gerant','agent'], true)): ?>
                <td>
                    <form method="post" action="<?= e(url('/bookings/status')) ?>">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$booking['id'] ?>">
                        <select name="status">
                            <?php foreach (['pending'=>'En attente','confirmed'=>'Confirmée','cancelled'=>'Annulée'] as $key=>$label): ?>
                                <option value="<?= e($key) ?>" <?= $booking['status']===$key?'selected':'' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-secondary" type="submit">Enregistrer</button>
                    </form>
                </td>
                <?php endif; ?>

                <td>
                    <div class="row-actions">
                    <a class="btn btn-secondary btn-sm" href="<?= e(url('/bookings/' . (int)$booking['id'])) ?>">Détails</a>
                    <?php if ($booking['status'] !== 'cancelled'): ?>
                        <a class="btn btn-secondary btn-sm" href="<?= e(url('/bookings/' . (int)$booking['id'] . '/edit')) ?>">Modifier</a>
                    <?php endif; ?>
                    <form method="post" action="<?= e(url('/bookings/delete')) ?>" class="inline"
                          onsubmit="return confirm('Supprimer cette réservation ?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$booking['id'] ?>">
                        <button class="btn btn-link" type="submit">Supprimer</button>
                    </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?= pagination_links($pagination, '/bookings') ?>
    <?php endif; ?>
</div>
