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
        <a class="brand" href="<?= e(url('/')) ?>">🚐 <?= e(APP_NAME) ?></a>
        <nav aria-label="Menu principal">
            <?php if ($user): ?>
                <a href="<?= e(url('/dashboard')) ?>">Tableau de bord</a>
                <?php /* Les liens Passagers, Trajets, Réservations, Profil s'ajoutent aux étapes suivantes */ ?>
                <span class="who">
                    <?= e($user['name']) ?>
                    <span class="badge"><?= e(role_label($user['role'])) ?></span>
                </span>
                <form method="post" action="<?= e(url('/logout')) ?>" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-link">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('/login')) ?>">Connexion</a>
                <a href="<?= e(url('/register')) ?>">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main id="main" class="wrap">
    <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>" role="<?= $f['type'] === 'error' ? 'alert' : 'status' ?>">
            <strong><?= $f['type'] === 'success' ? '✔ Succès :' : '⚠ Erreur :' ?></strong> <?= e($f['msg']) ?>
        </div>
    <?php endforeach; ?>

    <?= $content ?>
</main>

<footer class="wrap footer">ITUniversity · <?= e(APP_NAME) ?></footer>
</body>
</html> 