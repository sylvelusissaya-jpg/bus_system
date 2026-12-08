<?php
$title = 'Kata tiketi';
require_once 'functions.php';
require_login(); check_csrf();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tripId = (int)$_POST['trip_id'];
    $seat = (int)$_POST['seat_no'];
    try {
        $pdo->beginTransaction();
        $st = $pdo->prepare("SELECT t.fare, t.status, b.seats FROM trips t JOIN buses b ON b.id=t.bus_id WHERE t.id=? FOR UPDATE");
        $st->execute([$tripId]);
        $t = $st->fetch();
        if (!$t || $t['status'] !== 'scheduled') throw new Exception('Safari hii haipokei tiketi tena.');
        if ($seat < 1 || $seat > $t['seats']) throw new Exception('Namba ya kiti si sahihi.');
        $c = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE trip_id=? AND seat_no=? AND status='active'");
        $c->execute([$tripId, $seat]);
        if ($c->fetchColumn() > 0) throw new Exception('Kiti namba ' . $seat . ' tayari kimeshachukuliwa.');
        $no = 'TKT' . date('ymd') . random_int(1000, 9999);
        $pdo->prepare("INSERT INTO tickets (ticket_no, trip_id, passenger_name, phone, seat_no, fare, payment_method, sold_by) VALUES (?,?,?,?,?,?,?,?)")
            ->execute([$no, $tripId, trim($_POST['passenger_name']), trim($_POST['phone']), $seat, $t['fare'], $_POST['payment_method'], user()['id']]);
        $id = $pdo->lastInsertId();
        $pdo->commit();
        header('Location: ticket_print.php?id=' . $id); exit;
    } catch (Exception $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        flash($ex->getMessage(), 'err');
        header('Location: tickets_sell.php?trip_id=' . $tripId); exit;
    }
}
$trips = $pdo->query("SELECT t.id, t.departure_date, t.departure_time, t.fare, b.plate_number, r.origin, r.destination
  FROM trips t JOIN buses b ON b.id=t.bus_id JOIN routes r ON r.id=t.route_id
  WHERE t.status='scheduled' AND t.departure_date >= CURDATE() ORDER BY t.departure_date, t.departure_time")->fetchAll();
$sel = (int)($_GET['trip_id'] ?? 0);
require 'header.php';
?>
<section class="panel">
  <div class="panel-head"><h2><?= icon('ticket', 20) ?> Kata tiketi mpya</h2></div>
  <?php if (!$trips): ?><p class="empty">Hakuna safari zilizo wazi. Mmiliki apange safari kwanza kwenye ukurasa wa Safari.</p><?php else: ?>
  <form method="post" class="sell" id="sell-form"><?= csrf_field() ?>
    <div class="sell-left">
      <label>Chagua safari
        <select name="trip_id" id="trip-select" required>
          <option value="">-- Chagua --</option>
          <?php foreach ($trips as $t): ?><option value="<?= $t['id'] ?>" <?= $sel === (int)$t['id'] ? 'selected' : '' ?>>
            <?= e($t['origin'] . ' → ' . $t['destination'] . ' | ' . $t['departure_date'] . ' ' . substr($t['departure_time'], 0, 5) . ' | ' . $t['plate_number']) ?></option><?php endforeach; ?>
        </select></label>
      <label>Jina la abiria<input name="passenger_name" required></label>
      <div class="grid2">
        <label>Simu<input name="phone" placeholder="07xxxxxxxx"></label>
        <label>Njia ya malipo<select name="payment_method"><option>Cash</option><option>M-Pesa</option><option>Tigo Pesa</option><option>Airtel Money</option><option>Halopesa</option></select></label>
      </div>
      <div class="fare-box">Nauli: <b id="fare-show">-</b> &nbsp; Kiti: <b id="seat-show">-</b></div>
      <input type="hidden" name="seat_no" id="seat-input" required>
      <button class="btn primary block" id="sell-btn" disabled><?= icon('ticket', 17) ?> Kata tiketi</button>
    </div>
    <div class="sell-right">
      <div class="legend"><span class="s free"></span>Wazi <span class="s taken"></span>Kimechukuliwa <span class="s pick"></span>Ulichochagua</div>
      <div class="bus-front">Dereva</div>
      <div class="seatmap" id="seatmap"><p class="muted">Chagua safari kuona viti.</p></div>
    </div>
  </form>
  <?php endif; ?>
</section>
<?php require 'footer.php'; ?>
