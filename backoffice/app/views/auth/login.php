<?php $flash = $flash ?? null; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — Win Transport Backoffice</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="bo-login-wrap">
  <div class="bo-login-card">
    <h1 style="margin-bottom:6px">Connexion Backoffice</h1>
    <p style="margin:0 0 18px;color:#64748b;font-size:13.5px">Accès réservé aux administrateurs et agents.</p>

    <?php if (is_array($flash) && !empty($flash['message'])): ?>
      <?php $fType = ($flash['type'] ?? 'success') === 'error' ? 'error' : 'success'; ?>
      <div class="bo-alert <?= $fType ?>">
        <?= htmlspecialchars((string) $flash['message'], ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/login" style="display:grid;gap:14px">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      <div class="bo-field">
        <label for="email">Adresse email</label>
        <input id="email" type="email" name="email" required autofocus placeholder="admin@wintransport.tn">
      </div>
      <div class="bo-field">
        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>
      </div>
      <button type="submit" class="bo-btn" style="width:100%;margin-top:4px">Se connecter</button>
    </form>
  </div>
</div>
</body>
</html>