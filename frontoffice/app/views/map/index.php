<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="view on" id="v-map">
  <div class="mapw">
    <svg id="svg" viewBox="0 0 900 600"></svg>
    <div class="mchips" id="mchips"></div>
    <div class="pill">
      <span class="live"><i></i>Live · <span id="upd">updated just now</span></span>
      
    </div>
    <div id="vc"></div>
  </div>
  <p style="font-size:13px;color:var(--muted)">Vehicle positions are persisted and updated in MySQL through the live map API endpoint.</p>
</section>

<script>
window.WIN_MAP_DATA = {
  vehicles: <?= json_encode($vehicles, JSON_UNESCAPED_UNICODE) ?>,
  stops: <?= json_encode($stops, JSON_UNESCAPED_UNICODE) ?>,
  baseUrl: <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>
};
</script>
<script src="<?= BASE_URL ?>/assets/js/map.js"></script>

<?php require __DIR__ . '/../layout/footer.php'; ?>