<?php
$title = 'Ripoti';
require_once 'functions.php';
require_admin();
$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');
$a = [$from, $to];
$one = function ($sql) use ($pdo, $a) { $s = $pdo->prepare($sql); $s->execute($a); return $s->fetch(PDO::FETCH_NUM); };
$sum = $one("SELECT COUNT(*), COALESCE(SUM(fare),0) FROM tickets WHERE status='active' AND DATE(created_at) BETWEEN ? AND ?");
$canc = $one("SELECT COUNT(*) FROM tickets WHERE status='cancelled' AND DATE(created_at) BETWEEN ? AND ?");
$many = function ($sql) use ($pdo, $a) { $s = $pdo->prepare($sql); $s->execute($a); return $s->fetchAll(); };
$byRoute = $many("SELECT CONCAT(r.origin,' → ',r.destination) name, COUNT(*) n, SUM(k.fare) total FROM tickets k JOIN trips t ON t.id=k.trip_id JOIN routes r ON r.id=t.route_id
  WHERE k.status='active' AND DATE(k.created_at) BETWEEN ? AND ? GROUP BY r.id ORDER BY total DESC");
$byBus = $many("SELECT CONCAT(b.plate_number,' - ',b.name) name, COUNT(*) n, SUM(k.fare) total FROM tickets k JOIN trips t ON t.id=k.trip_id JOIN buses b ON b.id=t.bus_id
  WHERE k.status='active' AND DATE(k.created_at) BETWEEN ? AND ? GROUP BY b.id ORDER BY total DESC");
$byStaff = $many("SELECT COALESCE(u.full_name,'-') name, COUNT(*) n, SUM(k.fare) total FROM tickets k LEFT JOIN users u ON u.id=k.sold_by
  WHERE k.status='active' AND DATE(k.created_at) BETWEEN ? AND ? GROUP BY k.sold_by ORDER BY total DESC");
require 'header.php';
function rep_table($t, $ic, $rows) { ?>
  <section class="panel"><div class="panel-head"><h2><?= icon($ic, 20) ?> <?= $t ?></h2></div>
  <div class="table-wrap"><table><thead><tr><th>Jina</th><th>Tiketi</th><th>Mapato</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= $r['n'] ?></td><td><?= money($r['total']) ?></td></tr><?php endforeach;
  if (!$rows): ?><tr><td colspan="3" class="empty">Hakuna data kwa kipindi hiki.</td></tr><?php endif; ?></tbody></table></div></section>
<?php } ?>
<form method="get" class="filter panel">
  <label>Kuanzia<input type="date" name="from" value="<?= e($from) ?>"></label>
  <label>Hadi<input type="date" name="to" value="<?= e($to) ?>"></label>
  <button class="btn primary">Onyesha</button>
  <button type="button" class="btn" onclick="window.print()"><?= icon('print', 17) ?> Chapa</button>
</form>
<div class="stats">
  <div class="stat"><span class="stat-ico"><?= icon('ticket', 22) ?></span><div><small>Tiketi zilizouzwa</small><b><?= number_format($sum[0]) ?></b></div></div>
  <div class="stat"><span class="stat-ico"><?= icon('money', 22) ?></span><div><small>Jumla ya mapato</small><b><?= money($sum[1]) ?></b></div></div>
  <div class="stat"><span class="stat-ico"><?= icon('ban', 22) ?></span><div><small>Tiketi zilizofutwa</small><b><?= number_format($canc[0]) ?></b></div></div>
</div>
<?php rep_table('Mapato kwa njia', 'route', $byRoute); rep_table('Mapato kwa basi', 'bus', $byBus); rep_table('Mauzo kwa mfanyakazi', 'users', $byStaff); ?>
<?php require 'footer.php'; ?>
