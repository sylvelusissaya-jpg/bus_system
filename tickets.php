<?php
$title = 'Tiketi zilizokatwa';
require_once 'functions.php';
require_login(); check_csrf();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {
    require_admin();
    $pdo->prepare("UPDATE tickets SET status='cancelled' WHERE id=?")->execute([(int)$_POST['id']]);
    flash('Tiketi imefutwa na kiti kimerudi kuwa wazi.');
    header('Location: tickets.php'); exit;
}
$q = trim($_GET['q'] ?? '');
$sql = "SELECT k.*, t.departure_date, t.departure_time, r.origin, r.destination, b.plate_number, u.full_name seller
  FROM tickets k JOIN trips t ON t.id=k.trip_id JOIN routes r ON r.id=t.route_id JOIN buses b ON b.id=t.bus_id LEFT JOIN users u ON u.id=k.sold_by";
$args = [];
if ($q !== '') { $sql .= " WHERE k.ticket_no LIKE ? OR k.passenger_name LIKE ? OR k.phone LIKE ?"; $args = ["%$q%", "%$q%", "%$q%"]; }
$st = $pdo->prepare($sql . " ORDER BY k.id DESC LIMIT 200");
$st->execute($args);
$rows = $st->fetchAll();
require 'header.php';
?>
<section class="panel">
  <div class="panel-head"><h2><?= icon('ticket', 20) ?> Tiketi zote</h2>
    <form method="get" class="search"><input name="q" value="<?= e($q) ?>" placeholder="Tafuta namba, jina au simu"><button class="btn">Tafuta</button></form></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Namba</th><th>Abiria</th><th>Njia</th><th>Safari</th><th>Kiti</th><th>Nauli</th><th>Muuzaji</th><th>Hali</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><b><?= e($r['ticket_no']) ?></b></td><td><?= e($r['passenger_name']) ?><br><small><?= e($r['phone']) ?></small></td>
      <td><?= e($r['origin']) ?> &rarr; <?= e($r['destination']) ?><br><small><?= e($r['plate_number']) ?></small></td>
      <td><?= e($r['departure_date']) ?><br><small><?= e(substr($r['departure_time'], 0, 5)) ?></small></td>
      <td><?= $r['seat_no'] ?></td><td><?= money($r['fare']) ?><br><small><?= e($r['payment_method']) ?></small></td><td><?= e($r['seller'] ?? '-') ?></td>
      <td><span class="badge <?= $r['status'] ?>"><?= $r['status'] === 'active' ? 'Sahihi' : 'Imefutwa' ?></span></td>
      <td class="actions">
        <a class="btn-icon" title="Chapa" href="ticket_print.php?id=<?= $r['id'] ?>"><?= icon('print', 16) ?></a>
        <?php if (is_admin() && $r['status'] === 'active'): ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="cancel"><input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn-icon danger" title="Futa tiketi" data-confirm="Futa tiketi hii?"><?= icon('ban', 16) ?></button></form><?php endif; ?></td></tr>
    <?php endforeach; if (!$rows): ?><tr><td colspan="9" class="empty">Hakuna tiketi zilizopatikana.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php require 'footer.php'; ?>
