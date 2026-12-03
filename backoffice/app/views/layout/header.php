<?php
$currentUser = $currentUser ?? ($_SESSION['bo_user'] ?? null);
$flash = $flash ?? null;
$path = $activePath ?? '/';
$isActive = static function (string $route) use ($path): string {
    $normRoute = BASE_URL . $route;
    return ($path === $normRoute || str_starts_with($path, $normRoute . '/')) ? 'active' : '';
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Win Transport — Backoffice</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="bo-layout">
  <aside class="bo-sidebar">
    <div class="bo-brand">
      <b>Win Transport</b>
      <span>Administration & Contrôle</span>
    </div>

    <a class="bo-link <?= $isActive('/dashboard') ?>" href="<?= BASE_URL ?>/dashboard">Tableau de bord</a>
    <a class="bo-link <?= $isActive('/lines') ?>" href="<?= BASE_URL ?>/lines">Lignes</a>
    <a class="bo-link <?= $isActive('/stops') ?>" href="<?= BASE_URL ?>/stops">Arrêts</a>
    <a class="bo-link <?= $isActive('/works') ?>" href="<?= BASE_URL ?>/works">Travaux</a>
    <a class="bo-link <?= $isActive('/vehicles') ?>" href="<?= BASE_URL ?>/vehicles">Véhicules</a>
    <a class="bo-link <?= $isActive('/tickets') ?>" href="<?= BASE_URL ?>/tickets">Billets</a>
    <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
      <a class="bo-link <?= $isActive('/users') ?>" href="<?= BASE_URL ?>/users">Utilisateurs</a>
    <?php endif; ?>

    <div class="bo-sidebar-footer">
      <?php if (is_array($currentUser)): ?>
        <div style="font-size:12.5px;color:#cbd5e1;padding:0 6px">
          <strong><?= htmlspecialchars((string) $currentUser['full_name'], ENT_QUOTES, 'UTF-8') ?></strong><br>
          <span><?= htmlspecialchars((string) $currentUser['role'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <form method="post" action="<?= BASE_URL ?>/logout">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>">
          <button type="submit" class="bo-btn secondary sm" style="width:100%">Déconnexion</button>
        </form>
      <?php endif; ?>
    </div>
  </aside>

  <main class="bo-main">
    <?php if (is_array($flash) && !empty($flash['message'])): ?>
      <?php $fType = ($flash['type'] ?? 'success') === 'error' ? 'error' : 'success'; ?>
      <div class="bo-alert <?= $fType ?>">
        <?= htmlspecialchars((string) $flash['message'], ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>