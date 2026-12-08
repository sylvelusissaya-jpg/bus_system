<?php
$title = 'Njia';
require_once 'functions.php';
require_admin(); check_csrf();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    try {
        if ($a === 'save') {
            $d = [trim($_POST['origin']), trim($_POST['destination']), (int)$_POST['distance_km'], (float)$_POST['duration_hours'], (float)$_POST['fare']];
            if (!empty($_POST['id'])) {
                $d[] = (int)$_POST['id'];
                $pdo->prepare("UPDATE routes SET origin=?, destination=?, distance_km=?, duration_hours=?, fare=? WHERE id=?")->execute($d);
                flash('Njia imebadilishwa.');
            } else {
                $pdo->prepare("INSERT INTO routes (origin, destination, distance_km, duration_hours, fare) VALUES (?,?,?,?,?)")->execute($d);
                flash('Njia imeongezwa.');
            }
        } elseif ($a === 'delete') {
            $pdo->prepare("DELETE FROM routes WHERE id=?")->execute([(int)$_POST['id']]);
            flash('Njia imefutwa.');
        }
    } catch (PDOException $ex) {
        flash($ex->getCode() == '23000' ? 'Haiwezekani kufuta: njia hii ina safari.' : 'Kosa: ' . $ex->getMessage(), 'err');
    }
    header('Location: routes.php'); exit;
}
$rows = $pdo->query("SELECT * FROM routes ORDER BY id DESC")->fetchAll();
require 'header.php';
?>
<section class="panel">
  <div class="panel-head"><h2><?= icon('route', 20) ?> Orodha ya njia</h2>
    <button class="btn primary" data-add="m-route" data-title="Ongeza njia"><?= icon('plus', 17) ?> Ongeza njia</button></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Kutoka</th><th>Kwenda</th><th>Umbali</th><th>Muda</th><th>Nauli</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><b><?= e($r['origin']) ?></b></td><td><b><?= e($r['destination']) ?></b></td><td><?= $r['distance_km'] ?> km</td>
      <td><?= $r['duration_hours'] ?> saa</td><td><?= money($r['fare']) ?></td>
      <td class="actions">
        <button class="btn-icon" data-edit="m-route" data-title="Hariri njia" data-row="<?= e(json_encode($r)) ?>"><?= icon('edit', 16) ?></button>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn-icon danger" data-confirm="Futa njia hii?"><?= icon('trash', 16) ?></button></form></td></tr>
    <?php endforeach; if (!$rows): ?><tr><td colspan="6" class="empty">Bado hakuna njia. Bonyeza "Ongeza njia".</td></tr><?php endif; ?>
    </tbody></table></div>
</section>

<div class="modal" id="m-route"><div class="modal-box">
  <div class="modal-head"><h3 class="m-title">Njia</h3><button class="btn-icon" data-close><?= icon('x', 18) ?></button></div>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id">
    <div class="grid2"><label>Kutoka<input name="origin" required></label><label>Kwenda<input name="destination" required></label></div>
    <div class="grid2"><label>Umbali (km)<input type="number" name="distance_km" min="0" value="0"></label>
    <label>Muda (saa)<input type="number" step="0.5" name="duration_hours" min="0" value="0"></label></div>
    <label>Nauli (TSh)<input type="number" name="fare" min="0" step="500" required></label>
    <button class="btn primary block">Hifadhi</button>
  </form></div></div>
<?php require 'footer.php'; ?>
