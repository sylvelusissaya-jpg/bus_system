<?php
$title = 'Dashibodi';
require 'header.php';
$today = date('Y-m-d');
$q = fn($sql) => (float)$pdo->query($sql)->fetchColumn();
$stats = [
    ['bus', 'Mabasi', $q("SELECT COUNT(*) FROM buses")],
    ['route', 'Njia', $q("SELECT COUNT(*) FROM routes")],
    ['trip', 'Safari za leo', $q("SELECT COUNT(*) FROM trips WHERE departure_date='$today' AND status<>'cancelled'")],
    ['ticket', 'Tiketi za leo', $q("SELECT COUNT(*) FROM tickets WHERE status='active' AND DATE(created_at)='$today'")],
];
if (is_admin()) {
    $stats[] = ['money', 'Mapato ya leo', money($q("SELECT COALESCE(SUM(fare),0) FROM tickets WHERE status='active' AND DATE(created_at)='$today'"))];
    $stats[] = ['users', 'Wafanyakazi', $q("SELECT COUNT(*) FROM users")];
} else {
    $st = $pdo->prepare("SELECT COUNT(*), COALESCE(SUM(fare),0) FROM tickets WHERE status='active' AND sold_by=? AND DATE(created_at)=?");
    $st->execute([$u['id'], $today]); $mine = $st->fetch(PDO::FETCH_NUM);
    $stats[] = ['ticket', 'Nilizouza leo', $mine[0]];
    $stats[] = ['money', 'Mauzo yangu leo', money($mine[1])];
}
$trips = $pdo->query("SELECT t.*, b.plate_number, b.name bus_name, b.seats, r.origin, r.destination,
  (SELECT COUNT(*) FROM tickets k WHERE k.trip_id=t.id AND k.status='active') sold
  FROM trips t JOIN buses b ON b.id=t.bus_id JOIN routes r ON r.id=t.route_id
  WHERE t.departure_date >= '$today' AND t.status IN ('scheduled','departed')
  ORDER BY t.departure_date, t.departure_time LIMIT 8")->fetchAll();
?>
<div class="stats">
<?php foreach ($stats as $s): ?>
  <div class="stat"><span class="stat-ico"><?= icon($s[0], 22) ?></span><div><small><?= $s[1] ?></small><b><?= is_numeric($s[2]) ? number_format($s[2]) : $s[2] ?></b></div></div>
<?php endforeach; ?>
</div>
<section class="panel">
  <div class="panel-head"><h2>Safari zinazokuja</h2><a class="btn primary" href="tickets_sell.php"><?= icon('ticket', 17) ?> Kata tiketi</a></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Basi</th><th>Njia</th><th>Tarehe</th><th>Saa</th><th>Viti</th><th>Hali</th></tr></thead>
    <tbody>
    <?php foreach ($trips as $t): ?>
      <tr><td><b><?= e($t['plate_number']) ?></b><br><small><?= e($t['bus_name']) ?></small></td>
      <td><?= e($t['origin']) ?> &rarr; <?= e($t['destination']) ?></td>
      <td><?= e($t['departure_date']) ?></td><td><?= e(substr($t['departure_time'], 0, 5)) ?></td>
      <td><?= $t['sold'] ?>/<?= $t['seats'] ?></td><td><span class="badge <?= $t['status'] ?>"><?= e($t['status']) ?></span></td></tr>
    <?php endforeach; if (!$trips): ?><tr><td colspan="6" class="empty">Hakuna safari zilizopangwa. Ongeza safari kwenye ukurasa wa Safari.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php require 'footer.php'; ?>
