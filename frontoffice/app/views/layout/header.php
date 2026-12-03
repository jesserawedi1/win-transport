<?php
$activeNav = $activeNav ?? 'lines';
$validTicketCount = $validTicketCount ?? 0;
$pageTitle = $pageTitle ?? 'Win Transport';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/tokens.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/components.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/map.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
window.WIN_APP = {
  baseUrl: <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>
};
</script>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="g-bus" viewBox="0 0 24 24"><rect x="4" y="3.5" width="16" height="14" rx="3"/><path d="M4 11h16M9.5 3.5V11"/><circle cx="8" cy="14.3" r=".7"/><circle cx="16" cy="14.3" r=".7"/><path d="M7 17.5V20M17 17.5V20"/></symbol>
<symbol id="g-metro" viewBox="0 0 24 24"><rect x="5" y="5.5" width="14" height="12" rx="3.5"/><path d="M5 11.5h14M12 5.5v-3M9 2.5h6"/><circle cx="9" cy="14.5" r=".7"/><circle cx="15" cy="14.5" r=".7"/><path d="M8 17.5L6 21M16 17.5l2 3.5"/></symbol>
<symbol id="g-train" viewBox="0 0 24 24"><path d="M8 3.5h8a3 3 0 0 1 3 3V15a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3V6.5a3 3 0 0 1 3-3z"/><path d="M5 10.5h14M9.5 6.8h5"/><circle cx="9" cy="14.3" r=".7"/><circle cx="15" cy="14.3" r=".7"/><path d="M8 18l-2 3M16 18l2 3"/></symbol>
<symbol id="g-louage" viewBox="0 0 24 24"><path d="M2.5 16V10a2 2 0 0 1 2-2h8.3l4.2 4h2.5a2 2 0 0 1 2 2v2"/><path d="M12.8 8v4H17M2.5 16h2.3M9.2 16h6.3M20.2 16h1.3"/><circle cx="7" cy="16.8" r="2.1"/><circle cx="17.6" cy="16.8" r="2.1"/></symbol>
<symbol id="g-works" viewBox="0 0 24 24"><path d="M12 3.5l9.5 16.5h-19zM12 10v4.4M12 17.2v.1"/></symbol>
<symbol id="g-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></symbol>
<symbol id="g-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
<symbol id="g-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
<symbol id="g-ticket" viewBox="0 0 24 24"><path d="M3 9a2 2 0 0 0 0 6v3h18v-3a2 2 0 0 1 0-6V6H3z"/><path d="M14 6v12" stroke-dasharray="2 2"/></symbol>
</defs></svg>

<div class="wrap">
<div class="top">
  <div class="brand">WIN WSELNA<i>?</i> <span style="font:600 13px var(--fb);color:var(--muted)">· Transport</span></div>
  <nav class="nav" id="nav">
    <a href="<?= BASE_URL ?>/lines" class="<?= $activeNav === 'lines' ? 'on' : '' ?>"><svg class="gl"><use href="#g-bus"/></svg>Lines</a>
    <a href="<?= BASE_URL ?>/map" class="<?= $activeNav === 'map' ? 'on' : '' ?>"><svg class="gl"><use href="#g-pin"/></svg>Live map</a>
    <a href="<?= BASE_URL ?>/tickets" class="<?= $activeNav === 'tickets' ? 'on' : '' ?>"><svg class="gl"><use href="#g-ticket"/></svg>My tickets <span id="tc"><?= $validTicketCount > 0 ? '(' . $validTicketCount . ')' : '' ?></span></a>
  </nav>
</div>
<div class="hero">
  <h1>Where's my bus?</h1>
  <p>Bus, metro, train and louage lines, their status during public works, live vehicles on the map, and your tickets with QR code.</p>
</div>