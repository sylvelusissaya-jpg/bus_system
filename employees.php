<?php
$title = 'Wafanyakazi';
require_once 'functions.php';
require_admin(); check_csrf();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    try {
        if ($a === 'save') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['full_name']); $uname = trim($_POST['username']); $phone = trim($_POST['phone']);
            $role = $_POST['role']; $status = $_POST['status']; $pass = $_POST['password'] ?? '';
            if ($id) {
                $old = $pdo->prepare("SELECT photo FROM users WHERE id=?"); $old->execute([$id]);
                $photo = upload_photo($_FILES['photo'] ?? [], $old->fetchColumn() ?: null);
                if ($id === (int)user()['id']) { $role = 'admin'; $status = 'active'; }
                $pdo->prepare("UPDATE users SET full_name=?, username=?, phone=?, role=?, status=?, photo=? WHERE id=?")
                    ->execute([$name, $uname, $phone, $role, $status, $photo, $id]);
                if ($pass !== '') $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($pass, PASSWORD_DEFAULT), $id]);
                flash('Taarifa za mfanyakazi zimebadilishwa.');
            } else {
                if (in_array($role, ['admin', 'staff']) && strlen($pass) < 6) { flash('Nenosiri liwe na herufi 6 au zaidi.', 'err'); header('Location: employees.php'); exit; }
                $photo = upload_photo($_FILES['photo'] ?? [], null);
                $hash = password_hash($pass !== '' ? $pass : bin2hex(random_bytes(6)), PASSWORD_DEFAULT);
                $pdo->prepare("INSERT INTO users (full_name, username, phone, password, role, status, photo) VALUES (?,?,?,?,?,?,?)")
                    ->execute([$name, $uname, $phone, $hash, $role, $status, $photo]);
                flash('Mfanyakazi ameongezwa.');
            }
        } elseif ($a === 'delete') {
            $id = (int)$_POST['id'];
            if ($id === (int)user()['id']) { flash('Huwezi kujifuta mwenyewe.', 'err'); }
            else {
                $o = $pdo->prepare("SELECT photo FROM users WHERE id=?"); $o->execute([$id]); $ph = $o->fetchColumn();
                $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
                if ($ph && is_file(__DIR__ . '/uploads/profiles/' . $ph)) @unlink(__DIR__ . '/uploads/profiles/' . $ph);
                flash('Mfanyakazi amefutwa.');
            }
        }
    } catch (PDOException $ex) {
        flash($ex->getCode() == '23000' ? 'Jina la mtumiaji tayari linatumika.' : 'Kosa: ' . $ex->getMessage(), 'err');
    }
    header('Location: employees.php'); exit;
}
$rows = $pdo->query("SELECT id, full_name, username, phone, role, status, photo FROM users ORDER BY id DESC")->fetchAll();
require 'header.php';
?>
<section class="panel">
  <div class="panel-head"><h2><?= icon('users', 20) ?> Wafanyakazi na akaunti</h2>
    <button class="btn primary" data-add="m-emp" data-title="Ongeza mfanyakazi"><?= icon('plus', 17) ?> Ongeza mfanyakazi</button></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Picha</th><th>Jina</th><th>Mtumiaji</th><th>Simu</th><th>Cheo</th><th>Hali</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><?= avatar($r['photo'], $r['full_name']) ?></td><td><b><?= e($r['full_name']) ?></b></td><td><?= e($r['username']) ?></td>
      <td><?= e($r['phone']) ?></td><td><?= e(role_label($r['role'])) ?></td>
      <td><span class="badge <?= $r['status'] ?>"><?= $r['status'] === 'active' ? 'Yupo kazini' : 'Amezimwa' ?></span></td>
      <td class="actions">
        <button class="btn-icon" data-edit="m-emp" data-title="Hariri mfanyakazi" data-row="<?= e(json_encode($r)) ?>"><?= icon('edit', 16) ?></button>
        <?php if ($r['id'] != user()['id']): ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn-icon danger" data-confirm="Futa mfanyakazi huyu?"><?= icon('trash', 16) ?></button></form>
        <?php endif; ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>

<div class="modal" id="m-emp"><div class="modal-box">
  <div class="modal-head"><h3 class="m-title">Mfanyakazi</h3><button class="btn-icon" data-close><?= icon('x', 18) ?></button></div>
  <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id">
    <label>Jina kamili<input name="full_name" required></label>
    <div class="grid2"><label>Jina la mtumiaji<input name="username" required></label><label>Simu<input name="phone"></label></div>
    <div class="grid2">
      <label>Cheo<select name="role"><option value="staff">Muuza tiketi</option><option value="admin">Mmiliki / Admin</option><option value="driver">Dereva</option><option value="conductor">Kondakta</option></select></label>
      <label>Hali<select name="status"><option value="active">Yupo kazini</option><option value="inactive">Amezimwa</option></select></label>
    </div>
    <label>Nenosiri <small class="muted">(acha tupu kutobadilisha; muuza tiketi na admin wanahitaji)</small><input type="password" name="password" autocomplete="new-password"></label>
    <label>Picha ya wasifu<input type="file" name="photo" accept="image/*"></label>
    <button class="btn primary block">Hifadhi</button>
  </form></div></div>
<?php require 'footer.php'; ?>
