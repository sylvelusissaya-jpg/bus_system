<?php
require_once 'functions.php';
if (user()) { header('Location: dashboard.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $st->execute([trim($_POST['username'] ?? '')]);
    $r = $st->fetch();
    if ($r && $r['status'] === 'active' && in_array($r['role'], ['admin', 'staff']) && password_verify($_POST['password'] ?? '', $r['password'])) {
        session_regenerate_id(true);
        unset($r['password']);
        $_SESSION['user'] = $r;
        header('Location: dashboard.php'); exit;
    }
    $err = 'Jina la mtumiaji au nenosiri si sahihi, au akaunti haina ruhusa ya kuingia.';
}
?><!DOCTYPE html>
<html lang="sw"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ingia | BusPro</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-body">
<div class="login-card">
  <div class="brand dark"><?= icon('bus', 34) ?><span>BusPro</span></div>
  <p class="muted">Mfumo wa usimamizi wa mabasi na tiketi</p>
  <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <label>Jina la mtumiaji<input name="username" required autofocus></label>
    <label>Nenosiri<input type="password" name="password" required></label>
    <button class="btn primary block">Ingia</button>
  </form>
</div>
</body></html>
