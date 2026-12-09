<?php
class Validator {
    // Retourne un tableau [champ => message] ; vide si tout est valide
    public static function register(array $v, $password, $confirm, UserRepository $repo) {
        $errors = [];

        $len = mb_strlen($v['name']);
        if ($len < 2 || $len > 100) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }

        if (trim($v['phone']) === '') {
            $errors['phone'] = 'Le numéro de téléphone est obligatoire.';
        } elseif (self::normalizeMadagascarPhone($v['phone']) === null) {
            $errors['phone'] = 'Saisissez un numéro mobile valide (ex. 0341234567 ou +261 34 12 345 67).';
        }

        if ($v['email'] === '') {
            $errors['email'] = "L'e-mail est obligatoire.";
        } elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($v['email']) > 150) {
            $errors['email'] = "L'e-mail n'est pas valide (exemple : nom@domaine.com).";
        } elseif ($repo->emailExists($v['email'])) {
            $errors['email'] = 'Cet e-mail est déjà utilisé.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif (strlen($password) > 72) {            // bcrypt ignore ce qui dépasse 72 octets
            $errors['password'] = 'Le mot de passe est trop long (72 caractères maximum).';
        }

        if (!isset($errors['password']) && $password !== $confirm) {
            $errors['password_confirm'] = 'Les deux mots de passe ne correspondent pas.';
        }

        return $errors;
    }

    public static function normalizeMadagascarPhone(string $phone): ?string {
        $phone = trim($phone);
        if ($phone === '' || !preg_match('/^\+?[0-9\s().-]+$/', $phone)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $phone);
        if (strlen($digits) === 12 && substr($digits, 0, 3) === '261') {
            $digits = '0' . substr($digits, 3);
        }

        return preg_match('/^03[0-9]{8}$/', $digits) ? $digits : null;
    }
}