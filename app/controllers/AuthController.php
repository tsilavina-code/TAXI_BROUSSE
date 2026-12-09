<?php

class AuthController
{
    const MAX_ATTEMPTS = 5;
    const LOCK_SECONDS = 300;

    public static function showRegister()
    {
        if (current_user()) {
            go('/dashboard');
        }

        view('auth/register', [
            'values' => ['name' => '', 'phone' => '', 'email' => ''],
            'errors' => [],
        ], 'Inscription');
    }

    public static function postRegister()
    {
        csrf_check();

        $repo = new UserRepository(Flight::db());

        $values = [
            'name'  => trim(post('name')),
            'phone' => trim(post('phone')),
            'email' => strtolower(trim(post('email'))),
        ];

        $password = post('password');
        $confirm = post('password_confirm');

        $errors = Validator::register($values, $password, $confirm, $repo);

        if (empty($errors)) {
            try {
                // L'inscription publique crée toujours un client.
                // Le rôle n'est jamais récupéré depuis le formulaire.
                $repo->create(
                    $values['name'],
                    $values['email'],
                    password_hash($password, PASSWORD_DEFAULT),
                    'client',
                    Validator::normalizeMadagascarPhone($values['phone'])
                );

                flash('success', 'Votre compte a été créé avec succès. Connectez-vous avec le bouton « J’ai déjà un compte ».');
                go('/register');
            } catch (PDOException $e) {
                // SQLite peut retourner le code SQLSTATE 23000 pour une contrainte UNIQUE.
                if ($e->getCode() === '23000') {
                    $errors['email'] = 'Cet e-mail est déjà utilisé.';
                } else {
                    throw $e;
                }
            }
        }

        view('auth/register', [
            'values' => $values,
            'errors' => $errors,
        ], 'Inscription');
    }

    public static function showLogin()
    {
        if (current_user()) {
            go('/dashboard');
        }

        view('auth/login', [
            'email' => '',
            'error' => '',
        ], 'Connexion');
    }

    public static function postLogin()
    {
        csrf_check();

        $email = strtolower(trim(post('email')));
        $password = post('password');
        $error = '';

        if (($_SESSION['lock_until'] ?? 0) > time()) {
            $error = 'Trop de tentatives. Réessayez dans quelques minutes.';
        } elseif ($email === '' || $password === '') {
            $error = 'Saisissez votre e-mail et votre mot de passe.';
        } else {
            $repo = new UserRepository(Flight::db());
            $user = $repo->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                $_SESSION['attempts'] = ($_SESSION['attempts'] ?? 0) + 1;

                if ($_SESSION['attempts'] >= self::MAX_ATTEMPTS) {
                    $_SESSION['lock_until'] = time() + self::LOCK_SECONDS;
                    $_SESSION['attempts'] = 0;
                }

                $error = 'E-mail ou mot de passe incorrect.';
            } else {
                session_regenerate_id(true);

                unset($_SESSION['attempts'], $_SESSION['lock_until']);

                $_SESSION['user_id'] = (int) $user['id'];

                flash('success', 'Connexion réussie.');
                go('/dashboard');
            }
        }

        view('auth/login', [
            'email' => $email,
            'error' => $error,
        ], 'Connexion');
    }

    public static function logout()
    {
        csrf_check();

        $_SESSION = [];
        session_regenerate_id(true);

        flash('success', 'Vous êtes déconnecté.');
        go('/');
    }
}
