<?php
$title = 'Wasifu wangu';
require_once 'functions.php';
require_login(); check_csrf();
$id = (int)user()['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    if ($a === 'info') {
        $photo = upload_photo($_FILES['photo'] ?? [], user()['photo']);
        $pdo->prepare("UPDATE users SET full_name=?, phone=?, photo=? WHERE id=?")->execute([trim($_POST['full_name']), trim($_POST['phone']), $photo, $id]);
        $r = $pdo->prepare("SELECT * FROM users WHERE id=?"); $r->execute([$id]); $row = $r->fetch(); unset($row['password']);
        $_SESSION['user'] = $row;
        if (!flash_pending()) flash('Wasifu umehifadhiwa.');
    } elseif ($a === 'password') {
        $r = $pdo->prepare("SELECT password FROM users WHERE id=?"); $r->execute([$id]);
        if (!password_verify($_POST['current'] ?? '', $r->fetchColumn())) flash('Nenosiri la sasa si sahihi.', 'err');
        elseif (strlen($_POST['new'] ?? '') < 6) flash('Nenosiri jipya liwe na herufi 6 au zaidi.', 'err');
        elseif ($_POST['new'] !== $_POST['confirm']) flash('Nenosiri jipya halilingani.', 'err');
        else { $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($_POST['new'], PASSWORD_DEFAULT), $id]); flash('Nenosiri limebadilishwa.'); }
    }
    header('Location: profile.php'); exit;
}
require 'header.php';
$me = user();
?>
<div class="grid-profile">
<section class="panel">
  <div class="panel-head"><h2><?= icon('user', 20) ?> Taarifa zangu</h2></div>
  <div class="pro-photo"><?= avatar($me['photo'], $me['full_name'], 'xl') ?><div><b><?= e($me['full_name']) ?></b><br><small><?= e(role_label($me['role'])) ?> | @<?= e($me['username']) ?></small></div></div>
  <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="info">
    <label>Jina kamili<input name="full_name" value="<?= e($me['full_name']) ?>" required></label>
    <label>Simu<input name="phone" value="<?= e($me['phone']) ?>"></label>
    <label><span><?= icon('camera', 16) ?> Picha ya wasifu</span><input type="file" name="photo" accept="image/*" id="photo-in"></label>
    <button class="btn primary">Hifadhi</button>
  </form>
</section>
<section class="panel">
  <div class="panel-head"><h2><?= icon('user', 20) ?> Badilisha nenosiri</h2></div>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="password">
    <label>Nenosiri la sasa<input type="password" name="current" required></label>
    <label>Nenosiri jipya<input type="password" name="new" required minlength="6"></label>
    <label>Rudia nenosiri jipya<input type="password" name="confirm" required minlength="6"></label>
    <button class="btn primary">Badilisha</button>
  </form>
</section>
</div>
<?php require 'footer.php'; ?>
