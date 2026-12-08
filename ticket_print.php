<?php
require_once 'functions.php';
require_login();
$st = $pdo->prepare("SELECT k.*, t.departure_date, t.departure_time, r.origin, r.destination, b.plate_number, b.name bus_name, u.full_name seller
  FROM tickets k JOIN trips t ON t.id=k.trip_id JOIN routes r ON r.id=t.route_id JOIN buses b ON b.id=t.bus_id LEFT JOIN users u ON u.id=k.sold_by WHERE k.id=?");
$st->execute([(int)($_GET['id'] ?? 0)]);
$k = $st->fetch();
if (!$k) { die('Tiketi haipo.'); }
?><!DOCTYPE html>
<html lang="sw"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tiketi <?= e($k['ticket_no']) ?></title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="print-body">
<div class="ticket">
  <div class="ticket-top"><div class="brand dark"><?= icon('bus', 26) ?><span>BusPro</span></div><b><?= e($k['ticket_no']) ?></b></div>
  <div class="ticket-route"><span><?= e($k['origin']) ?></span><i>&rarr;</i><span><?= e($k['destination']) ?></span></div>
  <dl>
    <div><dt>Abiria</dt><dd><?= e($k['passenger_name']) ?></dd></div>
    <div><dt>Simu</dt><dd><?= e($k['phone'] ?: '-') ?></dd></div>
    <div><dt>Tarehe</dt><dd><?= e($k['departure_date']) ?></dd></div>
    <div><dt>Saa</dt><dd><?= e(substr($k['departure_time'], 0, 5)) ?></dd></div>
    <div><dt>Basi</dt><dd><?= e($k['plate_number']) ?></dd></div>
    <div><dt>Kiti</dt><dd class="big"><?= $k['seat_no'] ?></dd></div>
    <div><dt>Nauli</dt><dd><?= money($k['fare']) ?></dd></div>
    <div><dt>Malipo</dt><dd><?= e($k['payment_method']) ?></dd></div>
  </dl>
  <div class="ticket-foot">Imetolewa na <?= e($k['seller'] ?? '-') ?> | <?= e($k['created_at']) ?><?= $k['status'] === 'cancelled' ? ' | IMEFUTWA' : '' ?></div>
</div>
<div class="no-print center">
  <button class="btn primary" onclick="window.print()"><?= icon('print', 17) ?> Chapa tiketi</button>
  <a class="btn" href="tickets_sell.php">Kata nyingine</a> <a class="btn" href="tickets.php">Tiketi zote</a>
</div>
</body></html>
