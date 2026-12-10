<?php
class AdminController {
    public static function users() {
        require_role(['admin']);
        $role = trim((string)($_GET['role'] ?? ''));
        $allowed = ['client','agent','gerant','admin'];
        if ($role !== '' && !in_array($role, $allowed, true)) $role = '';
        $repo = new UserRepository(Flight::db());
        $pagination = paginate($repo->countByRole($role === '' ? null : $role), 10);
        $users = $repo->pageByRole(
            $role === '' ? null : $role,
            $pagination['per_page'],
            $pagination['offset']
        );
        view('admin/users', [
            'users' => $users,
            'selectedRole' => $role,
            'pagination' => $pagination,
        ], 'Gestion des utilisateurs');
    }
    public static function showUser($id) {
        require_role(['admin']);
        $user = (new UserRepository(Flight::db()))->findForAdmin((int) $id);
        if (!$user) {
            abort(404, 'Utilisateur introuvable', "Ce compte n'existe pas ou a été désactivé.");
        }
        view('admin/user_show', ['item' => $user], 'Détails du compte');
    }
    public static function createUser() {
        require_role(['admin']);
        csrf_check();
        $name = trim(post('name'));
        $email = strtolower(trim(post('email')));
        $phone = trim(post('phone'));
        $role = post('role');
        $password = post('password');
        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Nom invalide.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Adresse e-mail invalide.';
        if (!in_array($role, ['agent','gerant','admin'], true)) $errors[] = 'Rôle invalide. Un compte client se crée depuis l’inscription publique.';
        if (strlen($password) < 8 || strlen($password) > 72) $errors[] = 'Le mot de passe doit contenir entre 8 et 72 caractères.';
        $repo = new UserRepository(Flight::db());
        if ($repo->emailExists($email)) $errors[] = 'Cette adresse e-mail est déjà utilisée.';
        if ($errors) {
            flash('error', implode(' ', $errors));
            go('/admin/users');
        }
        $repo->create($name, $email, password_hash($password, PASSWORD_DEFAULT), $role, $phone ?: null);
        flash('success', 'Le compte du membre du personnel a été créé.');
        go('/admin/users');
    }
    public static function deactivateUser() {
        require_role(['admin']);
        csrf_check();
        $id = (int)post('id');
        $current = current_user();
        if ($id < 1 || $id === (int)$current['id']) {
            flash('error', 'Vous ne pouvez pas désactiver ce compte.');
            go('/admin/users');
        }
        (new UserRepository(Flight::db()))->deactivate($id);
        flash('success', 'Compte désactivé.');
        go('/admin/users');
    }
}
