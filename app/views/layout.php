<?php
$user = current_user();
$flashes = pull_flash();
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = rtrim(BASE_URL, '/');
if ($basePath !== '' && strpos($currentPath, $basePath) === 0) {
    $currentPath = substr($currentPath, strlen($basePath)) ?: '/';
}
$isActive = static function (string $path) use ($currentPath): bool {
    return $currentPath === $path || ($path !== '/' && strpos($currentPath, $path . '/') === 0);
};
?>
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
<div class="app-layout">
    <aside class="sidebar" id="sidebar" aria-label="Navigation principale">
        <a class="sidebar-brand" href="<?= e(url('/')) ?>">
    <span class="brand-mark" aria-hidden="true">M</span>
    <span>MALAKILAKI<small>Transport & voyages</small></span>
</a>

        <?php if ($user): ?>
            <div class="sidebar-context">
                <span class="context-dot" aria-hidden="true"></span>
                Espace <?= e(role_label($user['role'])) ?>
            </div>
        <?php endif; ?>

        <nav class="sidebar-nav" aria-label="Menu principal">
            <p class="nav-heading">MENU PRINCIPAL</p>
            <?php if ($user): ?>
                <a class="sidebar-link<?= $isActive('/dashboard') ? ' is-active' : '' ?>"
                   href="<?= e(url('/dashboard')) ?>"<?= $isActive('/dashboard') ? ' aria-current="page"' : '' ?>>
                    <span class="nav-icon" aria-hidden="true">⌂</span><span>Mon espace</span>
                </a>
            <?php endif; ?>
            <a class="sidebar-link<?= $isActive('/trips') ? ' is-active' : '' ?>"
               href="<?= e(url('/trips')) ?>"<?= $isActive('/trips') ? ' aria-current="page"' : '' ?>>
                <span class="nav-icon" aria-hidden="true">⇄</span><span>Trajets</span>
            </a>
            <?php if ($user): ?>
                <a class="sidebar-link<?= $isActive('/bookings') ? ' is-active' : '' ?>"
                   href="<?= e(url('/bookings')) ?>"<?= $isActive('/bookings') ? ' aria-current="page"' : '' ?>>
                    <span class="nav-icon" aria-hidden="true">▤</span><span>Réservations</span>
                </a>
                <?php if (in_array($user['role'], ['admin', 'gerant'], true)): ?>
                    <a class="sidebar-link<?= $isActive('/drivers') ? ' is-active' : '' ?>"
                       href="<?= e(url('/drivers')) ?>"<?= $isActive('/drivers') ? ' aria-current="page"' : '' ?>>
                        <span class="nav-icon" aria-hidden="true">♙</span><span>Chauffeurs</span>
                    </a>
                    <a class="sidebar-link<?= $isActive('/vehicles') ? ' is-active' : '' ?>"
                       href="<?= e(url('/vehicles')) ?>"<?= $isActive('/vehicles') ? ' aria-current="page"' : '' ?>>
                        <span class="nav-icon" aria-hidden="true">▰</span><span>Véhicules</span>
                    </a>
                    <a class="sidebar-link<?= $isActive('/assignments') ? ' is-active' : '' ?>"
                       href="<?= e(url('/assignments')) ?>"<?= $isActive('/assignments') ? ' aria-current="page"' : '' ?>>
                        <span class="nav-icon" aria-hidden="true">⇄</span><span>Affectations</span>
                    </a>
                <?php endif; ?>
                <?php if ($user['role'] === 'admin'): ?>
                    <a class="sidebar-link<?= $isActive('/admin/users') ? ' is-active' : '' ?>"
                       href="<?= e(url('/admin/users')) ?>"<?= $isActive('/admin/users') ? ' aria-current="page"' : '' ?>>
                        <span class="nav-icon" aria-hidden="true">♙</span><span>Utilisateurs</span>
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>

        <div class="sidebar-bottom">
            <?php if ($user): ?>
                <div class="sidebar-user">
                    <span class="user-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span>
                    <span class="user-details">
                        <strong><?= e($user['name']) ?></strong>
                        <small><?= e(role_label($user['role'])) ?></small>
                    </span>
                </div>
                <a class="sidebar-link<?= $isActive('/profile') ? ' is-active' : '' ?>"
                   href="<?= e(url('/profile')) ?>"<?= $isActive('/profile') ? ' aria-current="page"' : '' ?>>
                    <span class="nav-icon" aria-hidden="true">⚙</span><span>Mon profil</span>
                </a>
                <form method="post" action="<?= e(url('/logout')) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="sidebar-link sidebar-logout">
                        <span class="nav-icon" aria-hidden="true">↪</span><span>Déconnexion</span>
                    </button>
                </form>
            <?php else: ?>
                <a class="sidebar-link<?= $isActive('/login') ? ' is-active' : '' ?>"
                   href="<?= e(url('/login')) ?>"<?= $isActive('/login') ? ' aria-current="page"' : '' ?>>
                    <span class="nav-icon" aria-hidden="true">↪</span><span>Connexion</span>
                </a>
                <a class="sidebar-signup" href="<?= e(url('/register')) ?>">Créer un compte</a>
            <?php endif; ?>
        </div>
    </aside>

    <button class="sidebar-backdrop" type="button" data-sidebar-close aria-label="Fermer le menu"></button>

    <div class="app-content">
        <header class="mobilebar">
            <button class="menu-toggle" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Ouvrir le menu">
                <span></span><span></span><span></span>
            </button>
            <a class="mobile-brand" href="<?= e(url('/')) ?>">MALAKILAKI</a>
        </header>
        <main id="main" class="wrap app-main">
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?>" role="<?= $f['type']==='error'?'alert':'status' ?>">
                    <strong><?= $f['type']==='success'?'✔ Succès :':'⚠ Information :' ?></strong> <?= e($f['msg']) ?>
                </div>
            <?php endforeach; ?>
            <?= $content ?>
        </main>
        <footer class="wrap footer">MALAKILAKI · Réservation de transport</footer>
    </div>
</div>
</body>
</html>
