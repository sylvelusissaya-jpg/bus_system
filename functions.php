<?php
require_once __DIR__ . '/db.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function user() { return $_SESSION['user'] ?? null; }
function is_admin() { return (user()['role'] ?? '') === 'admin'; }
function money($n) { return 'TSh ' . number_format((float)$n, 0); }

function require_login() {
    if (!user()) { header('Location: login.php'); exit; }
}
function require_admin() {
    require_login();
    if (!is_admin()) { flash('Huna ruhusa ya kufungua ukurasa huo.', 'err'); header('Location: dashboard.php'); exit; }
}
function flash($m = null, $t = 'ok') {
    if ($m !== null) { $_SESSION['flash'] = [$m, $t]; return null; }
    if (isset($_SESSION['flash'])) { $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}
function csrf() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }
function check_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']))) {
        die('Ombi si halali (CSRF). Rudi nyuma na ujaribu tena.');
    }
}

function upload_photo($f, $old = null) {
    if (empty($f['name']) || $f['error'] !== UPLOAD_ERR_OK) return $old;
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']) || $f['size'] > 2 * 1024 * 1024 || !@getimagesize($f['tmp_name'])) {
        flash('Picha haikubaliwi. Tumia jpg, png au webp isiyozidi 2MB.', 'err');
        return $old;
    }
    $dir = __DIR__ . '/uploads/profiles/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $name = uniqid('p_') . '.' . $ext;
    if (move_uploaded_file($f['tmp_name'], $dir . $name)) {
        if ($old && is_file($dir . $old)) @unlink($dir . $old);
        return $name;
    }
    return $old;
}
function avatar($photo, $name, $cls = '') {
    if ($photo && is_file(__DIR__ . '/uploads/profiles/' . $photo))
        return '<img class="avatar ' . $cls . '" src="uploads/profiles/' . e($photo) . '" alt="' . e($name) . '">';
    return '<span class="avatar ph ' . $cls . '">' . e(mb_strtoupper(mb_substr($name, 0, 1))) . '</span>';
}
function role_label($r) {
    return ['admin' => 'Mmiliki / Admin', 'staff' => 'Muuza tiketi', 'driver' => 'Dereva', 'conductor' => 'Kondakta'][$r] ?? $r;
}

function icon($n, $s = 20) {
    static $p = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'bus' => '<rect x="3" y="3" width="18" height="15" rx="2"/><path d="M3 11h18M7 18v3M17 18v3"/><circle cx="7.5" cy="14.5" r=".8"/><circle cx="16.5" cy="14.5" r=".8"/>',
        'route' => '<circle cx="6" cy="19" r="2"/><circle cx="18" cy="5" r="2"/><path d="M8 19h8a3 3 0 0 0 0-6H8a3 3 0 0 1 0-6h8"/>',
        'trip' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'ticket' => '<path d="M3 9a2 2 0 0 0 0 6v3h18v-3a2 2 0 0 1 0-6V6H3z"/><path d="M13 6v12" stroke-dasharray="2 2"/>',
        'users' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
        'user' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'report' => '<path d="M18 20V10M12 20V4M6 20v-6"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'edit' => '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
        'trash' => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/>',
        'print' => '<path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
        'camera' => '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>',
        'money' => '<path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
        'menu' => '<path d="M3 12h18M3 6h18M3 18h18"/>',
        'x' => '<path d="M18 6 6 18M6 6l12 12"/>',
        'ban' => '<circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/>',
    ];
    return '<svg class="ico" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . ($p[$n] ?? '') . '</svg>';
}

function flash_pending() { return isset($_SESSION['flash']); }
