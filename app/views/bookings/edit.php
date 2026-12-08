<h1>Modifier la réservation n° <?= (int)$booking['id'] ?></h1>
<div class="card">
    <p><strong>Trajet :</strong> <?= e($booking['departure_city']) ?> → <?= e($booking['arrival_city']) ?></p>
    <p><strong>Départ actuel :</strong> <?= e($booking['departure_datetime']) ?></p>
    <form method="post" action="<?= e(url('/bookings/update')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$booking['id'] ?>">
        <div class="field">
            <label for="trip_id">Nouveau départ</label>
            <select id="trip_id" name="trip_id" required>
                <?php foreach ($trips as $t): ?>
                    <option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === (int)$booking['trip_id'] ? 'selected' : '' ?>
                        <?= (int)$t['available_seats'] < 1 ? 'disabled' : '' ?>>
                        <?= e($t['departure_datetime']) ?> — <?= number_format((int)$t['price'], 0, ',', ' ') ?> Ar/place
                        — <?= (int)$t['available_seats'] ?> place(s) libre(s)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="seats">Nombre de places</label>
            <input id="seats" type="number" name="seats" min="1" value="<?= (int)$booking['seats'] ?>" required>
        </div>
        <button class="btn" type="submit">Enregistrer</button>
        <a class="btn btn-secondary" href="<?= e(url('/bookings')) ?>">Annuler</a>
    </form>
</div>