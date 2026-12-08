<?php

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}


function url($path = '') {
    return BASE_URL . $path;
}


function go($path) {
    Flight::redirect($path);
    exit;
}

function post($key) {
    $v = Flight::request()->data[$key] ?? '';
    return is_string($v) ? $v : '';
}

function flash($type, $msg) {
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function pull_flash() {
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}


function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field() {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check() {
    if (!hash_equals(csrf_token(), post('_csrf'))) {
        abort(403, 'Session expirée', 'Rechargez la page puis recommencez.');
    }
}


function view($name, array $data = [], $title = '') {
    Flight::render($name, $data, 'content');
    Flight::render('layout', ['title' => $title]);
}

function show_error($code, $title, $message) {
    Flight::response()->status($code);
    http_response_code($code);
    view('errors/error', ['code' => $code, 'message' => $message], $title);
}


function abort($code, $title, $message) {
    show_error($code, $title, $message);
    exit;
}


function field_error(array $errors, $key) {
    if (!isset($errors[$key])) {
        return '';
    }
    return '<p class="error" id="' . e($key) . '-error"><span aria-hidden="true">⚠</span> '
         . e($errors[$key]) . '</p>';
}

function aria_invalid(array $errors, $key) {
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="' . e($key) . '-error"' : '';
}


function role_label($role) {
    $labels = [
        'agent'   => 'Agent de guichet',
        'manager' => 'Gestionnaire',
        'admin'   => 'Administrateur',
    ];
    return $labels[$role] ?? $role;
}

function status_label($status) {
    $labels = [
        'pending'   => 'En attente',
        'confirmed' => 'Confirmée',
        'cancelled' => 'Annulée',
    ];
    return $labels[$status] ?? $status;
}