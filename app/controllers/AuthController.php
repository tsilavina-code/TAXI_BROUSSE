<?php
class AuthController {

    const MAX_ATTEMPTS = 5;     // tentatives de connexion ratées
    const LOCK_SECONDS = 300;   // blocage de 5 minutes

    /* ---------------- Inscription ---------------- */
    public static function showRegister() {
        if (current_user()) { go('/dashboard'); }
        view('auth/register', [
            'values' => ['name' => '', 'email' => ''],
            'errors' => [],
        ], 'Inscription');
    }

    public static function postRegister() {
        csrf_check();
        $repo = new UserRepository(Flight::db());

        $values = [
            'name'  => trim(post('name')),
            'email' => strtolower(trim(post('email'))),
        ];
        $password = post('password');
        $confirm  = post('password_confirm');

        $errors = Validator::register($values, $password, $confirm, $repo);

        if (!$errors) {
            try {
                // Le rôle est fixé ICI, côté serveur : un champ "role" envoyé par le client est ignoré
                $id = $repo->create($values['name'], $values['email'],
                                    password_hash($password, PASSWORD_DEFAULT), 'agent');
                session_regenerate_id(true);
                $_SESSION['user_id'] = $id;
                flash('success', 'Votre compte est créé. Bienvenue !');
                go('/dashboard');
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {      // e-mail pris entre-temps (contrainte UNIQUE)
                    $errors['email'] = 'Cet e-mail est déjà utilisé.';
                } else {
                    throw $e;
                }
            }
        }

        // Réaffichage : la saisie est conservée (sauf les mots de passe)
        view('auth/register', ['values' => $values, 'errors' => $errors], 'Inscription');
    }

    /* ---------------- Connexion ---------------- */
    public static function showLogin() {
        if (current_user()) { go('/dashboard'); }
        view('auth/login', ['email' => '', 'error' => ''], 'Connexion');
    }

    public static function postLogin() {
        csrf_check();
        $email    = strtolower(trim(post('email')));
        $password = post('password');
        $error    = '';

        if (($_SESSION['lock_until'] ?? 0) > time()) {
            $error = 'Trop de tentatives. Réessayez dans quelques minutes.';
        } elseif ($email === '' || $password === '') {
            $error = 'Saisissez votre e-mail et votre mot de passe.';
        } else {
            $user = (new UserRepository(Flight::db()))->findByEmail($email);

            // Message volontairement identique que l'e-mail existe ou non
            if (!$user || !password_verify($password, $user['password'])) {
                $_SESSION['attempts'] = ($_SESSION['attempts'] ?? 0) + 1;
                if ($_SESSION['attempts'] >= self::MAX_ATTEMPTS) {
                    $_SESSION['lock_until'] = time() + self::LOCK_SECONDS;
                    $_SESSION['attempts'] = 0;
                }
                $error = 'E-mail ou mot de passe incorrect.';
            } else {
                session_regenerate_id(true);      // évite la fixation de session
                unset($_SESSION['attempts'], $_SESSION['lock_until']);
                $_SESSION['user_id'] = (int)$user['id'];
                flash('success', 'Connexion réussie.');
                go('/dashboard');
            }
        }

        view('auth/login', ['email' => $email, 'error' => $error], 'Connexion');
    }

    /* ---------------- Déconnexion ---------------- */
    public static function logout() {
        csrf_check();
        $_SESSION = [];
        session_regenerate_id(true);
        flash('success', 'Vous êtes déconnecté.');
        go('/login');
    }
}