<?php $u = current_user(); ?>
<h1>Tableau de bord</h1>
<div class="card">
    <p>Bonjour <strong><?= e($u['name']) ?></strong>, vous êtes connecté en tant que <span class="badge"><?= e($u['role']) ?></span>.</p>
</div>