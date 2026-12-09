<?php $user = current_user(); $flashes = pull_flash(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('/css/style.css')) ?>">
    <script src="<?= e(url('/js/app.js')) ?>" defer></script>
</head>
<body>
<a class="skip" href="#main">Aller au contenu</a>
<header class="topbar">
    <div class="wrap topbar-in">
        <a class="brand" href="<?= e(url('/')) ?>">MALAKILAKI</a>
        <nav aria-label="Menu principal">
            <a href="<?= e(url('/trips')) ?>">Trajets</a>
            <?php if ($user): ?>
                <a href="<?= e(url('/dashboard')) ?>">Mon espace</a>
                <?php if (in_array($user['role'], ['client','agent','gerant','admin'], true)): ?>
                    <a href="<?= e(url('/bookings')) ?>">Réservations</a>
                <?php endif; ?>
                <?php if ($user['role'] === 'admin'): ?><a href="<?= e(url('/admin/users')) ?>">Utilisateurs</a><?php endif; ?>
                <span class="who"><?= e($user['name']) ?> <span class="badge badge-<?= e($user['role']) ?>">
    <?= e(role_label($user['role'])) ?>
</span></span>
                <form method="post" action="<?= e(url('/logout')) ?>" class="inline"><?= csrf_field() ?><button type="submit" class="btn btn-link">Déconnexion</button></form>
            <?php else: ?>
                <a href="<?= e(url('/login')) ?>">Connexion</a>
                <a href="<?= e(url('/register')) ?>">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main id="main" class="wrap">
    <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>" role="<?= $f['type']==='error'?'alert':'status' ?>">
            <strong><?= $f['type']==='success'?'✔ Succès :':'⚠ Information :' ?></strong> <?= e($f['msg']) ?>
        </div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
<footer class="wrap footer">MALAKILAKI · Réservation de transport</footer>
</body>
</html>
