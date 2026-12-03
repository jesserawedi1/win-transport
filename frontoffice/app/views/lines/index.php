<?php
require __DIR__ . '/../layout/header.php';

$statusMap = [
    'A' => ['ok', 'Active', ''],
    'D' => ['warn', 'Disrupted', 'w'],
    'S' => ['bad', 'Suspended', 's'],
];
$typeLabels = [
    'bus' => 'Bus',
    'metro' => 'Metro',
    'train' => 'Train',
    'louage' => 'Louage',
];

$counts = ['A' => 0, 'D' => 0, 'S' => 0];
$typeCounts = ['bus' => 0, 'metro' => 0, 'train' => 0, 'louage' => 0];
foreach ($lines as $line) {
    $st = $line['status'] ?? 'A';
    if (isset($counts[$st])) {
        $counts[$st]++;
    }
    $tp = $line['transport_type'] ?? 'bus';
    if (isset($typeCounts[$tp])) {
        $typeCounts[$tp]++;
    }
}
$totalLines = count($lines);
?>

<section class="view on" id="v-lines">
  <div class="plan">
    <input id="q" placeholder="Search a station or a line..." aria-label="Search">
    <select id="gov" aria-label="Governorate">
      <option value="">All governorates</option>
      <?php foreach ($governorates as $gov): ?>
        <option value="<?= htmlspecialchars($gov, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($gov, ENT_QUOTES, 'UTF-8') ?></option>
      <?php endforeach; ?>
    </select>
    <select id="st" aria-label="Status">
      <option value="">All statuses</option>
      <option value="A">Active</option>
      <option value="D">Disrupted</option>
      <option value="S">Suspended</option>
    </select>
  </div>

  <div class="health" id="health">
    <div class="bar">
      <span style="flex:<?= max(0.01, $counts['A']) ?>;background:var(--ok)"></span>
      <span style="flex:<?= max(0.01, $counts['D']) ?>;background:var(--amber)"></span>
      <span style="flex:<?= max(0.01, $counts['S']) ?>;background:var(--red)"></span>
    </div>
    <div class="leg">
      <span><i style="background:var(--ok)"></i><b><?= $counts['A'] ?></b> Active</span>
      <span><i style="background:var(--amber)"></i><b><?= $counts['D'] ?></b> Disrupted</span>
      <span><i style="background:var(--red)"></i><b><?= $counts['S'] ?></b> Suspended</span>
    </div>
  </div>

  <div class="chips" id="chips">
    <button class="chip on" data-t="">All <em><?= $totalLines ?></em></button>
    <?php foreach ($typeLabels as $k => $label): ?>
      <button class="chip" data-t="<?= $k ?>"><svg class="gl"><use href="#g-<?= $k ?>"/></svg><?= $label ?> <em><?= $typeCounts[$k] ?></em></button>
    <?php endforeach; ?>
  </div>

  <div class="grid" id="grid">
    <?php foreach ($lines as $line): ?>
      <?php
      $stCode = $line['status'] ?? 'A';
      [$badgeClass, $badgeLabel, $railClass] = $statusMap[$stCode] ?? ['ok', 'Active', ''];
      $tp = $line['transport_type'] ?? 'bus';
      $midIcon = $stCode === 'A' ? $tp : ($stCode === 'D' ? 'works' : 'x');
      $freqText = ((int) $line['frequency_min']) > 0 ? 'Every ' . (int) $line['frequency_min'] . ' min' : 'Leaves when full';
      $fareFormatted = number_format((float) $line['fare_tnd'], 3, '.', '');
      $searchBlob = strtolower($line['name'] . ' ' . $line['code'] . ' ' . $line['origin_stop'] . ' ' . $line['destination_stop']);
      ?>
      <article class="card"
               data-type="<?= htmlspecialchars($tp, ENT_QUOTES, 'UTF-8') ?>"
               data-gov="<?= htmlspecialchars($line['governorate'], ENT_QUOTES, 'UTF-8') ?>"
               data-status="<?= htmlspecialchars($stCode, ENT_QUOTES, 'UTF-8') ?>"
               data-search="<?= htmlspecialchars($searchBlob, ENT_QUOTES, 'UTF-8') ?>">
        <div class="row">
          <span class="tile"><svg class="gl"><use href="#g-<?= htmlspecialchars($tp, ENT_QUOTES, 'UTF-8') ?>"/></svg></span>
          <div>
            <h3><?= htmlspecialchars($line['name'], ENT_QUOTES, 'UTF-8') ?></h3>
            <small><?= htmlspecialchars($typeLabels[$tp] ?? ucfirst($tp), ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($line['governorate'], ENT_QUOTES, 'UTF-8') ?></small>
          </div>
          <span class="badge <?= $badgeClass ?>"><?= $badgeLabel ?></span>
        </div>

        <div class="route">
          <div class="stop"><?= htmlspecialchars($line['origin_stop'], ENT_QUOTES, 'UTF-8') ?></div>
          <div class="rail <?= $railClass ?>"><b></b><u></u><span><svg class="gl"><use href="#g-<?= $midIcon ?>"/></svg></span></div>
          <div class="stop r"><?= htmlspecialchars($line['destination_stop'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <?php if (!empty($line['works'])): ?>
          <div class="note <?= $badgeClass ?>">
            <div class="t"><svg class="gl"><use href="#g-works"/></svg><span>Works: <?= htmlspecialchars($line['works']['title'], ENT_QUOTES, 'UTF-8') ?></span><b><?= (int) $line['works']['progress_pct'] ?>%</b></div>
            <div class="prog"><i style="width:<?= (int) $line['works']['progress_pct'] ?>%"></i></div>
            <div style="font-size:12px">Planned end <?= htmlspecialchars($line['works']['planned_end'], ENT_QUOTES, 'UTF-8') ?></div>
          </div>
        <?php elseif ($stCode === 'A'): ?>
          <div class="note ok">
            <div class="t" style="color:#0B7D75"><svg class="gl"><use href="#g-clock"/></svg><span>Running normally. No works planned.</span></div>
          </div>
        <?php endif; ?>

        <div class="foot">
          <div class="fare">
            <b><?= $fareFormatted ?></b><small>TND<?= ((int) $line['per_seat']) === 1 ? ' / seat' : '' ?></small>
            <span class="freq"><?= htmlspecialchars($freqText, ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <?php if ($stCode === 'S'): ?>
            <button class="btn sm" disabled>Unavailable</button>
          <?php else: ?>
            <a class="btn sm" href="<?= BASE_URL ?>/tickets/buy/<?= (int) $line['id'] ?>">Buy ticket</a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<script>
(() => {
  const chips = document.querySelectorAll('#chips .chip');
  const cards = [...document.querySelectorAll('#grid .card')];
  const qInput = document.getElementById('q');
  const govSelect = document.getElementById('gov');
  const stSelect = document.getElementById('st');
  let activeType = '';

  function filterCards() {
    const q = qInput.value.trim().toLowerCase();
    const gov = govSelect.value;
    const st = stSelect.value;
    cards.forEach((card) => {
      const okType = !activeType || card.dataset.type === activeType;
      const okGov = !gov || card.dataset.gov === gov;
      const okSt = !st || card.dataset.status === st;
      const okQ = !q || card.dataset.search.includes(q);
      card.style.display = (okType && okGov && okSt && okQ) ? '' : 'none';
    });
  }

  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      chips.forEach((c) => c.classList.remove('on'));
      chip.classList.add('on');
      activeType = chip.dataset.t || '';
      filterCards();
    });
  });

  qInput.addEventListener('input', filterCards);
  govSelect.addEventListener('change', filterCards);
  stSelect.addEventListener('change', filterCards);
})();
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>