<h1>Gestion des utilisateurs</h1>
<div class="card">
    <form method="get" action="<?= e(url('/admin/users')) ?>" class="actions">
        <label for="role">Filtrer par rôle</label>
        <select id="role" name="role">
            <option value="">Tous les comptes</option>
            <?php foreach (['client'=>'Clients','agent'=>'Agents','gerant'=>'Gérants','admin'=>'Administrateurs'] as $key=>$label): ?>
                <option value="<?= e($key) ?>" <?= $selectedRole===$key?'selected':'' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Filtrer</button>
    </form>
</div>

<h2>Créer un compte du personnel</h2>
<div class="card">
    <form method="post" action="<?= e(url('/admin/users/create')) ?>">
        <?= csrf_field() ?>
        <div class="field"><label>Nom complet</label><input name="name" required maxlength="100"></div>
        <div class="field"><label>Téléphone</label><input name="phone" maxlength="30"></div>
        <div class="field"><label>E-mail</label><input name="email" type="email" required></div>
        <div class="field"><label>Mot de passe temporaire</label><input name="password" type="password" minlength="8" maxlength="72" required></div>
        <div class="field">
            <label>Rôle</label>
            <select name="role" required>
                <option value="agent">Agent</option>
                <option value="gerant">Gérant</option>
                <option value="admin">Administrateur</option>
            </select>
        </div>
        <button class="btn" type="submit">Créer le compte</button>
    </form>
</div>

<h2>Comptes enregistrés</h2>
<div class="card">
    <p class="list-count"><?= (int)$pagination['total'] ?> compte(s) trouvé(s)</p>
    <?php if (!$users): ?>
        <p>Aucun utilisateur trouvé.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Nom</th><th>Téléphone</th><th>E-mail</th><th>Rôle</th><th>Création</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($users as $item): ?>
                <tr>
                    <td><?= e($item['name']) ?></td><td><?= e($item['phone'] ?? '—') ?></td>
                    <td><?= e($item['email']) ?></td><td><?= e(role_label($item['role'])) ?></td>
                    <td><?= e($item['created_at']) ?></td>
                    <td>
                        <div class="row-actions">
                        <a class="btn btn-secondary btn-sm" href="<?= e(url('/admin/users/' . (int)$item['id'])) ?>">Détails</a>
                        <?php if ((int)$item['id'] !== (int)current_user()['id']): ?>
                        <form method="post" action="<?= e(url('/admin/users/deactivate')) ?>" onsubmit="return confirm('Désactiver ce compte ?')">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                            <button class="btn btn-secondary btn-sm" type="submit">Désactiver</button>
                        </form>
                        <?php else: ?>Compte actuel<?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
    <?= pagination_links($pagination, '/admin/users', ['role' => $selectedRole]) ?>
</div>
