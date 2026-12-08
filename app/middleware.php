<?php

function current_user()
{
    static $loaded = false;
    static $user = null;

    if ($loaded) {
        return $user;
    }

    $loaded = true;

    if (!empty($_SESSION['user_id'])) {
        $repository = new UserRepository(Flight::db());
        $foundUser = $repository->find((int) $_SESSION['user_id']);

        if ($foundUser) {
            unset($foundUser['password']);
            $user = $foundUser;
        } else {
            unset($_SESSION['user_id']);
        }
    }

    return $user;
}

function has_role(array $roles)
{
    $user = current_user();

    return $user !== null && in_array($user['role'], $roles, true);
}

function require_login()
{
    if (!current_user()) {
        flash('error', 'Veuillez vous connecter pour continuer.');
        go('/login');
    }
}

function require_role(array $roles)
{
    require_login();

    if (!has_role($roles)) {
        abort(
            403,
            'Accès refusé',
            "Vous n'avez pas le droit d'effectuer cette action."
        );
    }
}
