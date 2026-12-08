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
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</div>
