<?php

function current_user() {
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $repo = new UserRepository(Flight::db());
            $u = $repo->find((int)$_SESSION['user_id']);
            if ($u) {
                unset($u['password']);   
                $user = $u;
            } else {
                unset($_SESSION['user_id']);  
            }
        }
    }
    return $user;
}

function has_role(array $roles) {
    $u = current_user();
    return $u !== null && in_array($u['role'], $roles, true);
}

function require_login() {
    if (!current_user()) {
        flash('error', 'Veuillez vous connecter pour continuer.');
        go('/login');
    }
}

function require_role(array $roles) {
    require_login();
    if (!has_role($roles)) {
        abort(403, 'Accès refusé', "Vous n'avez pas le droit d'effectuer cette action.");
    }
}