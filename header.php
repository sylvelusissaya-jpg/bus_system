<?php
require_once __DIR__ . '/functions.php';
require_login();
$u = user();
$flash = flash();
$self = basename($_SERVER['PHP_SELF']);
$menu = [
    ['dashboard.php', 'dashboard', 'Dashibodi', 0],
    ['tickets_sell.php', 'ticket', 'Kata tiketi', 0],
    ['tickets.php', 'ticket', 'Tiketi zilizokatwa', 0],
    ['trips.php', 'trip', 'Safari', 0],
    ['buses.php', 'bus', 'Mabasi', 1],
    ['routes.php', 'route', 'Njia', 1],
    ['employees.php', 'users', 'Wafanyakazi', 1],
    ['reports.php', 'report', 'Ripoti', 1],
    ['profile.php', 'user', 'Wasifu wangu', 0],
];
?><!DOCTYPE html>
<html lang="sw"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'Mfumo') ?> | BusPro</title>
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<aside class="sidebar" id="sidebar">
  <div class="brand"><?= icon('bus', 26) ?><span>BusPro</span></div>
  <nav>
    <?php foreach ($menu as $m): if ($m[3] && !is_admin()) continue; ?>
      <a href="<?= $m[0] ?>" class="<?= $self === $m[0] ? 'active' : '' ?>"><?= icon($m[1], 19) ?><span><?= $m[2] ?></span></a>
    <?php endforeach; ?>
  </nav>
  <a class="logout" href="logout.php"><?= icon('logout', 19) ?><span>Toka</span></a>
</aside>
<div class="main">
  <header class="topbar">
    <button class="burger" id="burger" aria-label="Menu"><?= icon('menu', 22) ?></button>
    <h1><?= e($title ?? '') ?></h1>
    <a class="me" href="profile.php"><?= avatar($u['photo'], $u['full_name']) ?><div><b><?= e($u['full_name']) ?></b><small><?= e(role_label($u['role'])) ?></small></div></a>
  </header>
  <main class="content">
  <?php if ($flash): ?><div class="alert <?= $flash[1] ?>"><?= e($flash[0]) ?></div><?php endif; ?>
