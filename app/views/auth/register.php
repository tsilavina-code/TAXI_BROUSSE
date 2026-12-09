<section class="card card-narrow">
    <h1>Inscription</h1>
    <form method="post" action="<?= e(url('/register')) ?>">
        <?= csrf_field() ?>

        <div class="field">
            <label for="name">Nom complet</label>
            <input id="name" name="name" type="text" required maxlength="100"
                   autocomplete="name" value="<?= e($values['name']) ?>"<?= aria_invalid($errors, 'name') ?>>
            <?= field_error($errors, 'name') ?>
        </div>

        <div class="field">
            <label for="phone">Numéro de téléphone</label>
            <input id="phone" name="phone" type="tel" required maxlength="20"
                   autocomplete="tel" value="<?= e($values['phone']) ?>"<?= aria_invalid($errors, 'phone') ?>>
            <p class="hint">Numéro mobile valide,exemple : 0341234567 ou +261 34 12 345 67 tous operateurs inclu(Orange,Airtel,Yas)</p>
            <?= field_error($errors, 'phone') ?>
        </div>

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" required maxlength="150"
                   autocomplete="email" value="<?= e($values['email']) ?>"<?= aria_invalid($errors, 'email') ?>>
            <?= field_error($errors, 'email') ?>
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" required minlength="8" maxlength="72"
                   autocomplete="new-password"<?= aria_invalid($errors, 'password') ?>>
            <p class="hint">8 caractères minimum.</p>
            <?= field_error($errors, 'password') ?>
        </div>

        <div class="field">
            <label for="password_confirm">Confirmer le mot de passe</label>
            <input id="password_confirm" name="password_confirm" type="password" required
                   autocomplete="new-password"<?= aria_invalid($errors, 'password_confirm') ?>>
            <?= field_error($errors, 'password_confirm') ?>
        </div>

        <div class="actions">
            <button type="submit" class="btn">Créer mon compte</button>
            <a class="btn btn-secondary" href="<?= e(url('/login')) ?>">J'ai déjà un compte</a>
        </div>
    </form>
</section>