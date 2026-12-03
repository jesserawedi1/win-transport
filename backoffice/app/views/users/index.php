<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="bo-topbar">
  <div>
    <h1>Utilisateurs</h1>
    <p>Gérez les comptes passagers, agents et administrateurs.</p>
  </div>
</div>

<div class="bo-card">
  <h3 style="margin-bottom:12px">Créer un compte</h3>
  <form method="post" action="<?= BASE_URL ?>/users/store" class="bo-form-grid">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <div class="bo-field">
      <label for="u_name">Nom complet *</label>
      <input id="u_name" name="full_name" required placeholder="Nom Prénom">
    </div>
    <div class="bo-field">
      <label for="u_email">Email *</label>
      <input id="u_email" type="email" name="email" required placeholder="agent@wintransport.tn">
    </div>
    <div class="bo-field">
      <label for="u_pass">Mot de passe (6+ caractères) *</label>
      <input id="u_pass" type="password" name="password" required minlength="6">
    </div>
    <div class="bo-field">
      <label for="u_role">Rôle</label>
      <select id="u_role" name="role">
        <option value="agent">Agent</option>
        <option value="admin">Admin</option>
        <option value="passenger">Passenger</option>
      </select>
    </div>
    <div style="display:flex;align-items:flex-end">
      <button type="submit" class="bo-btn">Créer</button>
    </div>
  </form>
</div>

<div class="bo-card">
  <div class="bo-table-wrap">
    <table class="bo-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nom complet</th>
          <th>Email</th>
          <th>Rôle</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <?php $curRole = $u['role'] ?? 'passenger'; ?>
          <tr>
            <td><?= (int) $u['id'] ?></td>
            <td><?= htmlspecialchars((string) $u['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $u['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><span class="bo-badge <?= $curRole === 'admin' ? 'ok' : ($curRole === 'agent' ? 'warn' : 'gray') ?>"><?= htmlspecialchars($curRole, ENT_QUOTES, 'UTF-8') ?></span></td>
            <td>
              <form method="post" action="<?= BASE_URL ?>/users/role" class="bo-inline-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                <select name="role" style="padding:5px 8px;border-radius:7px;border:1px solid #cbd5e1;font-size:12px">
                  <option value="passenger" <?= $curRole === 'passenger' ? 'selected' : '' ?>>passenger</option>
                  <option value="agent" <?= $curRole === 'agent' ? 'selected' : '' ?>>agent</option>
                  <option value="admin" <?= $curRole === 'admin' ? 'selected' : '' ?>>admin</option>
                </select>
                <button type="submit" class="bo-btn secondary sm">Maj rôle</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>