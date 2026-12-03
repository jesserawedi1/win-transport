<?php
require __DIR__ . '/../layout/header.php';
$today = date('Y-m-d');
$selectedDate = $oldDate ?? $today;
$selectedQty = $oldQty ?? 1;
$fare = (float) $line['fare_tnd'];
?>

<section class="view on">
  <div class="card" style="max-width:520px;margin:24px auto">
    <div class="steps">
      <span class="on">Trip</span>
      <span>Review</span>
      <span>Ticket</span>
    </div>
    <h3>Buy a ticket</h3>
    <div class="mini">
      <span class="tile"><svg class="gl"><use href="#g-<?= htmlspecialchars($line['transport_type'], ENT_QUOTES, 'UTF-8') ?>"/></svg></span>
      <div>
        <b><?= htmlspecialchars($line['name'], ENT_QUOTES, 'UTF-8') ?></b>
        <small><?= htmlspecialchars($line['origin_stop'], ENT_QUOTES, 'UTF-8') ?> -> <?= htmlspecialchars($line['destination_stop'], ENT_QUOTES, 'UTF-8') ?> · <?= number_format($fare, 3, '.', '') ?> TND</small>
      </div>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="note bad">
        <?php foreach ($errors as $err): ?>
          <div><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/tickets/confirm" id="buyForm" style="display:grid;gap:14px">
      <input type="hidden" name="line_id" value="<?= (int) $line['id'] ?>">
      <div class="fld">
        <label for="travel_date">Travel date *</label>
        <input type="date" id="travel_date" name="travel_date" min="<?= $today ?>" value="<?= htmlspecialchars($selectedDate, ENT_QUOTES, 'UTF-8') ?>" required>
      </div>
      <div class="fld">
        <label>Tickets (1 to 10) *</label>
        <div class="stp">
          <button type="button" id="mn" aria-label="Less">-</button>
          <i id="qv"><?= (int) $selectedQty ?></i>
          <button type="button" id="pl" aria-label="More">+</button>
        </div>
        <input type="hidden" name="quantity" id="quantity" value="<?= (int) $selectedQty ?>">
      </div>
      <div class="tot">
        <span id="calc"><?= number_format($fare, 3, '.', '') ?> x <?= (int) $selectedQty ?></span>
        <b id="tt"><?= number_format($fare * $selectedQty, 3, '.', '') ?> TND</b>
      </div>
      <label style="display:flex;gap:10px;font-size:13.5px">
        <input type="checkbox" name="confirm_date" value="1" required>
        I checked the date. The ticket is only valid on that day.
      </label>
      <div style="display:flex;justify-content:space-between;gap:10px">
        <a class="btn ghost" href="<?= BASE_URL ?>/lines">Back to lines</a>
        <button class="btn" type="submit">Confirm purchase</button>
      </div>
    </form>
  </div>
</section>

<script>
window.WIN_PURCHASE = {
  fare: <?= json_encode($fare) ?>,
  baseUrl: <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>,
  initialQty: <?= json_encode((int) $selectedQty) ?>
};
</script>
<script src="<?= BASE_URL ?>/assets/js/purchase.js"></script>

<?php require __DIR__ . '/../layout/footer.php'; ?>