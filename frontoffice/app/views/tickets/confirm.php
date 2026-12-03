<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="view on">
  <div class="card center" style="max-width:460px;margin:24px auto;padding:28px">
    <div class="steps" style="width:100%;padding:0">
      <span class="on">Trip</span>
      <span class="on">Review</span>
      <span class="on">Ticket</span>
    </div>
    <div style="width:60px;height:60px;border-radius:50%;background:var(--okbg);color:var(--teal);display:grid;place-items:center"><svg class="gl"><use href="#g-ticket"/></svg></div>
    <h3>Your ticket is ready</h3>
    <p style="margin:0;font-size:14px;color:var(--muted)">Saved in My tickets. Show the QR code to the agent on board.</p>
    <div class="qrbox">
      <div id="qr"></div>
      <code><?= htmlspecialchars($ticket['ticket_code'], ENT_QUOTES, 'UTF-8') ?></code>
    </div>
    <div style="display:flex;gap:10px;margin-top:8px">
      <a class="btn ghost" href="<?= BASE_URL ?>/lines">Lines</a>
      <a class="btn teal" href="<?= BASE_URL ?>/tickets">Open My tickets</a>
    </div>
  </div>
</section>

<script>
(() => {
  const el = document.getElementById('qr');
  const code = <?= json_encode((string) $ticket['ticket_code']) ?>;
  if (el && window.QRCode) {
    new QRCode(el, { text: code, width: 160, height: 160, colorDark: '#0B2545', colorLight: '#ffffff' });
  }
})();
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>