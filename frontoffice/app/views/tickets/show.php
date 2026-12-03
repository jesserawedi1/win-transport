<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="view on">
  <div class="card center" style="max-width:460px;margin:24px auto;padding:28px">
    <h3><?= htmlspecialchars($ticket['line_name'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($ticket['travel_date'], ENT_QUOTES, 'UTF-8') ?></h3>
    <div class="qrbox">
      <div id="qr"></div>
      <code><?= htmlspecialchars($ticket['ticket_code'], ENT_QUOTES, 'UTF-8') ?></code>
    </div>
    <?php
    $showStatus = ['V' => ['ok', 'Valid'], 'U' => ['gray', 'Used'], 'C' => ['bad', 'Canceled']];
    [$showClass, $showText] = $showStatus[$ticket['status'] ?? 'V'] ?? ['ok', 'Valid'];
    ?>
    <span class="badge <?= $showClass ?>"><?= $showText ?></span>
    <p style="margin:0;font-size:13px;color:var(--muted)"><?= (int) $ticket['quantity'] ?> ticket<?= ((int) $ticket['quantity']) > 1 ? 's' : '' ?> · <?= number_format((float) $ticket['total_tnd'], 3, '.', '') ?> TND</p>
    <a class="btn ghost sm" href="<?= BASE_URL ?>/tickets">Back to My tickets</a>
  </div>
</section>

<script>
(() => {
  const el = document.getElementById('qr');
  const code = <?= json_encode((string) $ticket['ticket_code']) ?>;
  if (el && window.QRCode) {
    new QRCode(el, { text: code, width: 200, height: 200, colorDark: '#0B2545', colorLight: '#ffffff' });
  }
})();
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>