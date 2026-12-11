<nav class="breadcrumbs" aria-label="Fil d’Ariane">
    <a href="<?= e(url('/dashboard')) ?>">Mon espace</a><span aria-hidden="true">/</span><span>Mon profil</span>
</nav>

<h1>Mon profil</h1>
<p class="profile-intro">Consultez et mettez à jour les informations de votre compte.</p>

<div class="profile-sections">
    <section class="card profile-card">
        <h2>Informations personnelles</h2>
        <form method="post" action="<?= e(url('/profile')) ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="name">Nom complet</label>
                <input id="name" name="name" type="text" required maxlength="100"
                       autocomplete="name" value="<?= e($profile['name'] ?? '') ?>"
                       <?= aria_invalid($profileErrors, 'name') ?>>
                <?= field_error($profileErrors, 'name') ?>
            </div>
            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" required maxlength="150"
                       autocomplete="email" value="<?= e($profile['email'] ?? '') ?>"
                       <?= aria_invalid($profileErrors, 'email') ?>>
                <p class="hint">Cette adresse sert à vous connecter.</p>
                <?= field_error($profileErrors, 'email') ?>
            </div>
            <div class="field">
                <label for="phone">Téléphone</label>
                <input id="phone" name="phone" type="tel" maxlength="20" autocomplete="tel"
                       placeholder="0341234567 ou +261 34 12 345 67"
                       value="<?= e($profile['phone'] ?? '') ?>"
                       <?= aria_invalid($profileErrors, 'phone') ?>>
                <p class="hint">Facultatif. Numéro mobile malgache.</p>
                <?= field_error($profileErrors, 'phone') ?>
            </div>
            <button class="btn" type="submit">Enregistrer les modifications</button>
        </form>
    </section>

    <section class="card profile-card">
        <h2>Changer le mot de passe</h2>
        <p class="hint profile-password-hint">Choisissez un mot de passe de 8 à 72 caractères.</p>
        <form method="post" action="<?= e(url('/profile/password')) ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="old_password">Mot de passe actuel</label>
                <input id="old_password" name="old_password" type="password" required
                       autocomplete="current-password"
                       <?= aria_invalid($passwordErrors, 'old_password') ?>>
                <?= field_error($passwordErrors, 'old_password') ?>
            </div>
            <div class="field">
                <label for="new_password">Nouveau mot de passe</label>
                <input id="new_password" name="new_password" type="password" required minlength="8" maxlength="72"
                       autocomplete="new-password"
                       <?= aria_invalid($passwordErrors, 'new_password') ?>>
                <?= field_error($passwordErrors, 'new_password') ?>
            </div>
            <div class="field">
                <label for="confirm_password">Confirmer le nouveau mot de passe</label>
                <input id="confirm_password" name="confirm_password" type="password" required
                       autocomplete="new-password"
                       <?= aria_invalid($passwordErrors, 'confirm_password') ?>>
                <?= field_error($passwordErrors, 'confirm_password') ?>
            </div>
            <button class="btn" type="submit">Changer le mot de passe</button>
        </form>
    </section>
</div>