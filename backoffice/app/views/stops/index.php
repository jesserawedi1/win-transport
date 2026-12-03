<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="bo-topbar">
  <div>
    <h1>Arrêts & Stations</h1>
    <p>Associez des arrêts ordonnés aux lignes de transport.</p>
  </div>
</div>

<div class="bo-card">
  <h3 style="margin-bottom:12px">Ajouter un arrêt</h3>
  <form method="post" action="<?= BASE_URL ?>/stops/store" class="bo-form-grid">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <div class="bo-field">
      <label for="line_id">Ligne *</label>
      <select id="line_id" name="line_id" required>
        <?php foreach ($lines as $l): ?>
          <option value="<?= (int) $l['id'] ?>"><?= htmlspecialchars((string) $l['code'] . ' - ' . $l['name'], ENT_QUOTES, 'UTF-8') ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="bo-field">
      <label for="name">Nom de l’arrêt *</label>
      <input id="name" name="name" required placeholder="Bab Saadoun">
    </div>
    <div class="bo-field">
      <label for="stop_order">Ordre</label>
      <input id="stop_order" type="number" min="1" name="stop_order" value="1">
    </div>
    <div class="bo-field">
      <label for="pos_x">Position X (0.000 - 1.000)</label>
      <input id="pos_x" type="number" step="0.001" min="0" max="1" name="pos_x" value="0.500">
    </div>
    <div class="bo-field">
      <label for="pos_y">Position Y (0.000 - 1.000)</label>
      <input id="pos_y" type="number" step="0.001" min="0" max="1" name="pos_y" value="0.500">
    </div>
    <div style="display:flex;align-items:flex-end">
      <button type="submit" class="bo-btn">Ajouter</button>
    </div>
  </form>
</div>

<div class="bo-card">
  <div class="bo-table-wrap">
    <table class="bo-table">
      <thead>
        <tr>
          <th>Ligne</th>
          <th>Ordre</th>
          <th>Nom</th>
          <th>Coords (X, Y)</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($stops as $s): ?>
          <tr>
            <td><?= htmlspecialchars((string) $s['line_code'] . ' · ' . $s['line_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int) $s['stop_order'] ?></td>
            <td><?= htmlspecialchars((string) $s['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $s['pos_x'] . ', ' . $s['pos_y'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <form method="post" action="<?= BASE_URL ?>/stops/delete" data-confirm="Supprimer cet arrêt ?">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                <button type="submit" class="bo-btn danger sm">Suppr.</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>