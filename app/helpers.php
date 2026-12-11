<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url($path = '') { return BASE_URL . $path; }
function go($path) { Flight::redirect(url($path)); exit; }
function post($key) {
    $v = Flight::request()->data[$key] ?? '';
    return is_string($v) ? $v : (is_numeric($v) ? (string)$v : '');
}
function flash($type, $msg) { $_SESSION['flash'][] = ['type'=>$type, 'msg'=>$msg]; }
function pull_flash() { $f=$_SESSION['flash']??[]; unset($_SESSION['flash']); return $f; }
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="_csrf" value="'.e(csrf_token()).'">'; }
function csrf_check() {
    if (!hash_equals(csrf_token(), post('_csrf'))) abort(403, 'Session expirée', 'Rechargez la page puis recommencez.');
}
function view($name, array $data=[], $title='') {
    Flight::render($name, $data, 'content');
    Flight::render('layout', ['title'=>$title]);
}
function show_error($code,$title,$message) {
    Flight::response()->status($code); http_response_code($code);
    view('errors/error',['code'=>$code,'title'=>$title,'message'=>$message],$title);
}
function abort($code,$title,$message) { show_error($code,$title,$message); exit; }
function field_error(array $errors,$key) {
    if (!isset($errors[$key])) return '';
    return '<p class="error" id="'.e($key).'-error">⚠ '.e($errors[$key]).'</p>';
}
function aria_invalid(array $errors,$key) {
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="'.e($key).'-error"' : '';
}
function role_label($role) {
    return ['client'=>'Client','agent'=>'Agent de guichet','gerant'=>'Gérant','admin'=>'Administrateur'][$role] ?? $role;
}
function status_label($status) {
    return [
        'pending'=>'En attente',
        'confirmed'=>'Confirmée',
        'cancelled'=>'Annulée',
        'available'=>'Disponible',
        'unavailable'=>'Indisponible',
        'inactive'=>'Inactif',
        'maintenance'=>'En maintenance',
        'assigned'=>'Affecté',
        'completed'=>'Terminé',
    ][$status] ?? $status;
}

function paginate(int $total, int $perPage): array {
    $pages = max(1, (int)ceil($total / $perPage));
    $page = max(1, min((int)($_GET['page'] ?? 1), $pages));
    return ['page'=>$page, 'pages'=>$pages, 'per_page'=>$perPage,
            'total'=>$total, 'offset'=>($page - 1) * $perPage];
}

function pagination_links(array $p, string $path, array $params = []): string {
    if ($p['pages'] <= 1) return '';
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null && $v !== 0);
    $link = function (int $n) use ($path, $params) {
        $q = $n > 1 ? $params + ['page' => $n] : $params;
        return url($path) . ($q ? '?' . http_build_query($q) : '');
    };
    $html = '<nav class="pagination" aria-label="Pagination">';
    if ($p['page'] > 1) $html .= '<a class="btn btn-secondary" href="'.e($link($p['page'] - 1)).'">« Précédent</a>';
    for ($i = 1; $i <= $p['pages']; $i++) {
        $html .= $i === $p['page']
            ? '<span class="btn" aria-current="page">'.$i.'</span>'
            : '<a class="btn btn-secondary" href="'.e($link($i)).'">'.$i.'</a>';
    }
    if ($p['page'] < $p['pages']) $html .= '<a class="btn btn-secondary" href="'.e($link($p['page'] + 1)).'">Suivant »</a>';
    return $html . '</nav>';
}