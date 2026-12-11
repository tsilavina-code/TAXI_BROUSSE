<?php

class ProfileController
{
    public static function show()
    {
        require_login();

        $user = current_user();
        $repo = new UserRepository(Flight::db());
        $profile = $repo->findProfile((int) $user['id']);
        if (!$profile) {
            abort(404, 'Profil introuvable', "Ce compte n'existe plus.");
        }

        self::render($profile);
    }

    public static function update()
    {
        require_login();
        csrf_check();

        $userId = (int) current_user()['id'];
        $repo = new UserRepository(Flight::db());
        $values = [
            'name' => trim(post('name')),
            'email' => strtolower(trim(post('email'))),
            'phone' => trim(post('phone')),
        ];
        $errors = [];

        $nameLength = mb_strlen($values['name']);
        if ($nameLength < 2 || $nameLength > 100) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }

        if (
            $values['email'] === ''
            || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)
            || mb_strlen($values['email']) > 150
        ) {
            $errors['email'] = "Saisissez une adresse e-mail valide (150 caractères maximum).";
        } elseif ($repo->emailExistsForOtherUser($values['email'], $userId)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        $phone = null;
        if ($values['phone'] !== '') {
            $phone = Validator::normalizeMadagascarPhone($values['phone']);
            if ($phone === null) {
                $errors['phone'] = 'Saisissez un numéro mobile malgache valide (ex. 0341234567 ou +261 34 12 345 67).';
            }
        }

        if ($errors) {
            self::render($values, $errors);
            return;
        }

        try {
            $repo->updateProfile($userId, $values['name'], $values['email'], $phone);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }

            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
            self::render($values, $errors);
            return;
        }

        flash('success', 'Vos informations de profil ont été mises à jour.');
        go('/profile');
    }

    public static function changePassword()
    {
        require_login();
        csrf_check();

        $userId = (int) current_user()['id'];
        $oldPassword = post('old_password');
        $newPassword = post('new_password');
        $confirmPassword = post('confirm_password');
        $errors = [];

        $repo = new UserRepository(Flight::db());
        $passwordHash = $repo->findPasswordHash($userId);
        if ($passwordHash === null) {
            abort(404, 'Compte introuvable', "Ce compte n'existe plus.");
        }

        if ($oldPassword === '' || !password_verify($oldPassword, $passwordHash)) {
            $errors['old_password'] = 'Le mot de passe actuel est incorrect.';
        }

        if (strlen($newPassword) < 8 || strlen($newPassword) > 72) {
            $errors['new_password'] = 'Le nouveau mot de passe doit contenir entre 8 et 72 caractères.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors['confirm_password'] = 'Les deux nouveaux mots de passe ne correspondent pas.';
        }

        if ($errors) {
            $user = $repo->findProfile($userId);
            if (!$user) {
                abort(404, 'Profil introuvable', "Ce compte n'existe plus.");
            }
            self::render($user, [], $errors);
            return;
        }

        $repo->updatePassword($userId, password_hash($newPassword, PASSWORD_DEFAULT));
        session_regenerate_id(true);
        flash('success', 'Votre mot de passe a été changé.');
        go('/profile');
    }

    private static function render(array $profile, array $profileErrors = [], array $passwordErrors = [])
    {
        view('profile', [
            'profile' => $profile,
            'profileErrors' => $profileErrors,
            'passwordErrors' => $passwordErrors,
        ], 'Mon profil');
    }
}