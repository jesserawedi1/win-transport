<?php
require __DIR__ . '/../layout/header.php';

$statusLabels = [
    'V' => ['ok', 'Valid'],
    'U' => ['gray', 'Used'],
    'C' => ['bad', 'Canceled'],
];
$tabCounts = [
    'all' => count($tickets),
    'V' => count(array_filter($tickets, fn($t) => $t['status'] === 'V')),
    'U' => count(array_filter($tickets, fn($t) => $t['status'] === 'U')),
    'C' => count(array_filter($tickets, fn($t) => $t['status'] === 'C')),
];
?>

<section class="view on" id="v-tickets">
  <div class="tabs" id="tabs">
    <button class="on" data-k="all">All (<?= $tabCounts['all'] ?>)</button>
    <button data-k="V">Valid (<?= $tabCounts['V'] ?>)</button>
    <button data-k="U">Used (<?= $tabCounts['U'] ?>)</button>
    <button data-k="C">Canceled (<?= $tabCounts['C'] ?>)</button>
  </div>

  <div id="tlist">
    <?php if (empty($tickets)): ?>
      <div class="empty">
        <h3>No tickets here yet</h3>
        <p>Buy one from the <a href="<?= BASE_URL ?>/lines">Lines page</a>.</p>
      </div>
    <?php else: ?>
      <?php foreach ($tickets as $t): ?>
        <?php
        $st = $t['status'] ?? 'V';
        [$badgeClass, $badgeText] = $statusLabels[$st] ?? ['ok', 'Valid'];
        $ts = strtotime((string) $t['travel_date']);
        $dayNum = $ts ? date('j', $ts) : '--';
        $monLabel = $ts ? strtoupper(date('M', $ts)) : '---';
        $rowMod = $st === 'U' ? 'u' : ($st === 'C' ? 'c' : '');
        ?>
        <div class="trow <?= $rowMod ?>" data-status="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>">
          <div class="db"><?= htmlspecialchars($dayNum, ENT_QUOTES, 'UTF-8') ?><small><?= htmlspecialchars($monLabel, ENT_QUOTES, 'UTF-8') ?></small></div>
          <div>
            <h4><?= htmlspecialchars($t['line_name'], ENT_QUOTES, 'UTF-8') ?> <span class="badge <?= $badgeClass ?>" style="margin-left:8px"><?= $badgeText ?></span></h4>
            <p><?= htmlspecialchars($t['origin_stop'], ENT_QUOTES, 'UTF-8') ?> -> <?= htmlspecialchars($t['destination_stop'], ENT_QUOTES, 'UTF-8') ?> · <?= (int) $t['quantity'] ?> ticket<?= ((int) $t['quantity']) > 1 ? 's' : '' ?> · <?= number_format((float) $t['total_tnd'], 3, '.', '') ?> TND</p>
          </div>
          <div class="acts">
            <?php if ($st === 'V'): ?>
              <a class="btn teal sm" href="<?= BASE_URL ?>/tickets/<?= urlencode($t['ticket_code']) ?>">Show QR</a>
              <form method="post" action="<?= BASE_URL ?>/tickets/cancel" style="display:inline">
                <input type="hidden" name="ticket_code" value="<?= htmlspecialchars($t['ticket_code'], ENT_QUOTES, 'UTF-8') ?>">
                <button class="btn ghost sm" type="submit">Cancel</button>
              </form>
              <form method="post" action="<?= BASE_URL ?>/tickets/scan" style="display:inline">
                <input type="hidden" name="ticket_code" value="<?= htmlspecialchars($t['ticket_code'], ENT_QUOTES, 'UTF-8') ?>">
                <button class="btn ghost sm" type="submit">Agent scans</button>
              </form>
            <?php else: ?>
              <span style="font-size:12.5px;color:var(--muted)"><?= htmlspecialchars($t['ticket_code'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<script>
(() => {
  const tabs = document.querySelectorAll('#tabs button');
  const rows = [...document.querySelectorAll('#tlist .trow')];
  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      tabs.forEach((b) => b.classList.remove('on'));
      tab.classList.add('on');
      const k = tab.dataset.k;
      rows.forEach((r) => {
        r.style.display = (k === 'all' || r.dataset.status === k) ? '' : 'none';
      });
    });
  });
})();
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>