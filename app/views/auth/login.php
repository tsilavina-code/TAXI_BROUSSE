<section class="card card-narrow">
    <h1>Connexion</h1>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error" role="alert"><strong>⚠ Erreur :</strong> <?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/login')) ?>">
        <?= csrf_field() ?>

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" required autocomplete="username"
                   value="<?= e($email) ?>">
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
        </div>

        <div class="actions">
            <button type="submit" class="btn">Se connecter</button>
            <a class="btn btn-secondary" href="<?= e(url('/register')) ?>">Créer un compte</a>
        </div>
    </form>
</section>