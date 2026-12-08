<?php
require_once 'functions.php';
require_login();
header('Content-Type: application/json');
$st = $pdo->prepare("SELECT t.fare, b.seats FROM trips t JOIN buses b ON b.id=t.bus_id WHERE t.id=?");
$st->execute([(int)($_GET['trip_id'] ?? 0)]);
$t = $st->fetch();
if (!$t) { echo json_encode(['error' => 'Safari haipo']); exit; }
$k = $pdo->prepare("SELECT seat_no FROM tickets WHERE trip_id=? AND status='active'");
$k->execute([(int)$_GET['trip_id']]);
echo json_encode(['seats' => (int)$t['seats'], 'fare' => (float)$t['fare'], 'taken' => array_map('intval', $k->fetchAll(PDO::FETCH_COLUMN))]);
