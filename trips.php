<?php
$title = 'Safari';
require_once 'functions.php';
require_login(); check_csrf();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_admin();
    $a = $_POST['action'] ?? '';
    try {
        if ($a === 'save') {
            $d = [(int)$_POST['bus_id'], (int)$_POST['route_id'], $_POST['driver_id'] ?: null, $_POST['conductor_id'] ?: null,
                  $_POST['departure_date'], $_POST['departure_time'], (float)$_POST['fare'], $_POST['status']];
            if (!empty($_POST['id'])) {
                $d[] = (int)$_POST['id'];
                $pdo->prepare("UPDATE trips SET bus_id=?, route_id=?, driver_id=?, conductor_id=?, departure_date=?, departure_time=?, fare=?, status=? WHERE id=?")->execute($d);
                flash('Safari imebadilishwa.');
            } else {
                $pdo->prepare("INSERT INTO trips (bus_id, route_id, driver_id, conductor_id, departure_date, departure_time, fare, status) VALUES (?,?,?,?,?,?,?,?)")->execute($d);
                flash('Safari imepangwa.');
            }
        } elseif ($a === 'delete') {
            $pdo->prepare("DELETE FROM trips WHERE id=?")->execute([(int)$_POST['id']]);
            flash('Safari imefutwa (pamoja na tiketi zake).');
        }
    } catch (PDOException $ex) { flash('Kosa: ' . $ex->getMessage(), 'err'); }
    header('Location: trips.php'); exit;
}
$buses = $pdo->query("SELECT id, plate_number, name, seats FROM buses WHERE status='active' ORDER BY plate_number")->fetchAll();
$routes = $pdo->query("SELECT id, origin, destination, fare FROM routes ORDER BY origin")->fetchAll();
$drivers = $pdo->query("SELECT id, full_name FROM users WHERE role='driver' AND status='active'")->fetchAll();
$conds = $pdo->query("SELECT id, full_name FROM users WHERE role='conductor' AND status='active'")->fetchAll();
$rows = $pdo->query("SELECT t.*, b.plate_number, b.name bus_name, b.seats, r.origin, r.destination, d.full_name driver,
  (SELECT COUNT(*) FROM tickets k WHERE k.trip_id=t.id AND k.status='active') sold
  FROM trips t JOIN buses b ON b.id=t.bus_id JOIN routes r ON r.id=t.route_id LEFT JOIN users d ON d.id=t.driver_id
  ORDER BY t.departure_date DESC, t.departure_time DESC LIMIT 200")->fetchAll();
$labels = ['scheduled' => 'Imepangwa', 'departed' => 'Imeondoka', 'completed' => 'Imekamilika', 'cancelled' => 'Imefutwa'];
require 'header.php';
?>
<section class="panel">
  <div class="panel-head"><h2><?= icon('trip', 20) ?> Ratiba ya safari</h2>
    <?php if (is_admin()): ?><button class="btn primary" data-add="m-trip" data-title="Panga safari"><?= icon('plus', 17) ?> Panga safari</button><?php endif; ?></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Basi</th><th>Njia</th><th>Tarehe & saa</th><th>Dereva</th><th>Nauli</th><th>Viti</th><th>Hali</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><b><?= e($r['plate_number']) ?></b><br><small><?= e($r['bus_name']) ?></small></td>
      <td><?= e($r['origin']) ?> &rarr; <?= e($r['destination']) ?></td>
      <td><?= e($r['departure_date']) ?><br><small><?= e(substr($r['departure_time'], 0, 5)) ?></small></td>
      <td><?= e($r['driver'] ?? '-') ?></td><td><?= money($r['fare']) ?></td><td><?= $r['sold'] ?>/<?= $r['seats'] ?></td>
      <td><span class="badge <?= $r['status'] ?>"><?= $labels[$r['status']] ?></span></td>
      <td class="actions">
        <?php if ($r['status'] === 'scheduled'): ?><a class="btn-icon" title="Kata tiketi" href="tickets_sell.php?trip_id=<?= $r['id'] ?>"><?= icon('ticket', 16) ?></a><?php endif; ?>
        <?php if (is_admin()): $row = $r; $row['departure_time'] = substr($r['departure_time'], 0, 5); ?>
        <button class="btn-icon" data-edit="m-trip" data-title="Hariri safari" data-row="<?= e(json_encode($row)) ?>"><?= icon('edit', 16) ?></button>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn-icon danger" data-confirm="Futa safari hii na tiketi zake zote?"><?= icon('trash', 16) ?></button></form>
        <?php endif; ?></td></tr>
    <?php endforeach; if (!$rows): ?><tr><td colspan="8" class="empty">Hakuna safari bado.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>

<?php if (is_admin()): ?>
<div class="modal" id="m-trip"><div class="modal-box">
  <div class="modal-head"><h3 class="m-title">Safari</h3><button class="btn-icon" data-close><?= icon('x', 18) ?></button></div>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id">
    <label>Basi<select name="bus_id" required><?php foreach ($buses as $b): ?><option value="<?= $b['id'] ?>"><?= e($b['plate_number'] . ' - ' . $b['name'] . ' (' . $b['seats'] . ' viti)') ?></option><?php endforeach; ?></select></label>
    <label>Njia<select name="route_id" id="trip-route" required><?php foreach ($routes as $r): ?><option value="<?= $r['id'] ?>" data-fare="<?= $r['fare'] ?>"><?= e($r['origin'] . ' → ' . $r['destination']) ?></option><?php endforeach; ?></select></label>
    <div class="grid2"><label>Tarehe<input type="date" name="departure_date" required></label><label>Saa ya kuondoka<input type="time" name="departure_time" required></label></div>
    <div class="grid2">
      <label>Dereva<select name="driver_id"><option value="">-- Hajachaguliwa --</option><?php foreach ($drivers as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['full_name']) ?></option><?php endforeach; ?></select></label>
      <label>Kondakta<select name="conductor_id"><option value="">-- Hajachaguliwa --</option><?php foreach ($conds as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['full_name']) ?></option><?php endforeach; ?></select></label>
    </div>
    <div class="grid2">
      <label>Nauli (TSh)<input type="number" name="fare" id="trip-fare" min="0" step="500" required></label>
      <label>Hali<select name="status"><?php foreach ($labels as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select></label>
    </div>
    <button class="btn primary block">Hifadhi</button>
  </form></div></div>
<?php endif; ?>
<?php require 'footer.php'; ?>
