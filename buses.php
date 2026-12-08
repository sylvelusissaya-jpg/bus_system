<?php
$title = 'Mabasi';
require_once 'functions.php';
require_admin(); check_csrf();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    try {
        if ($a === 'save') {
            $d = [strtoupper(trim($_POST['plate_number'])), trim($_POST['name']), $_POST['type'], max(1, (int)$_POST['seats']), $_POST['status']];
            if (!empty($_POST['id'])) {
                $d[] = (int)$_POST['id'];
                $pdo->prepare("UPDATE buses SET plate_number=?, name=?, type=?, seats=?, status=? WHERE id=?")->execute($d);
                flash('Taarifa za basi zimebadilishwa.');
            } else {
                $pdo->prepare("INSERT INTO buses (plate_number, name, type, seats, status) VALUES (?,?,?,?,?)")->execute($d);
                flash('Basi limeongezwa.');
            }
        } elseif ($a === 'delete') {
            $pdo->prepare("DELETE FROM buses WHERE id=?")->execute([(int)$_POST['id']]);
            flash('Basi limefutwa.');
        }
    } catch (PDOException $ex) {
        flash($ex->getCode() == '23000' ? 'Haiwezekani: namba ya basi imeshatumika au basi lina safari.' : 'Kosa: ' . $ex->getMessage(), 'err');
    }
    header('Location: buses.php'); exit;
}
$rows = $pdo->query("SELECT b.*, (SELECT COUNT(*) FROM trips t WHERE t.bus_id=b.id) trips FROM buses b ORDER BY b.id DESC")->fetchAll();
require 'header.php';
?>
<section class="panel">
  <div class="panel-head"><h2><?= icon('bus', 20) ?> Orodha ya mabasi</h2>
    <button class="btn primary" data-add="m-bus" data-title="Ongeza basi"><?= icon('plus', 17) ?> Ongeza basi</button></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Namba ya basi</th><th>Jina</th><th>Aina</th><th>Viti</th><th>Safari</th><th>Hali</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><b><?= e($r['plate_number']) ?></b></td><td><?= e($r['name']) ?></td><td><?= e($r['type']) ?></td>
      <td><?= $r['seats'] ?></td><td><?= $r['trips'] ?></td>
      <td><span class="badge <?= $r['status'] ?>"><?= $r['status'] === 'active' ? 'Linafanya kazi' : 'Matengenezo' ?></span></td>
      <td class="actions">
        <button class="btn-icon" data-edit="m-bus" data-title="Hariri basi" data-row="<?= e(json_encode($r)) ?>"><?= icon('edit', 16) ?></button>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn-icon danger" data-confirm="Futa basi hili?"><?= icon('trash', 16) ?></button></form></td></tr>
    <?php endforeach; if (!$rows): ?><tr><td colspan="7" class="empty">Bado hakuna basi. Bonyeza "Ongeza basi".</td></tr><?php endif; ?>
    </tbody></table></div>
</section>

<div class="modal" id="m-bus"><div class="modal-box">
  <div class="modal-head"><h3 class="m-title">Basi</h3><button class="btn-icon" data-close><?= icon('x', 18) ?></button></div>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id">
    <label>Namba ya basi<input name="plate_number" required placeholder="T123 ABC"></label>
    <label>Jina la basi<input name="name" required placeholder="Simba Express"></label>
    <div class="grid2">
      <label>Aina<select name="type"><option>Luxury</option><option>Semi-Luxury</option><option>Ordinary</option><option>Coaster</option></select></label>
      <label>Idadi ya viti<input type="number" name="seats" min="1" max="80" value="50" required></label>
    </div>
    <label>Hali<select name="status"><option value="active">Linafanya kazi</option><option value="maintenance">Matengenezo</option></select></label>
    <button class="btn primary block">Hifadhi</button>
  </form></div></div>
<?php require 'footer.php'; ?>
