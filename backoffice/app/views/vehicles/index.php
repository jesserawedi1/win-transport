<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="bo-topbar">
  <div>
    <h1>Flotte & Véhicules</h1>
    <p>Ajoutez ou retirez des véhicules suivis sur la carte temps réel.</p>
  </div>
</div>

<div class="bo-card">
  <h3 style="margin-bottom:12px">Ajouter un véhicule</h3>
  <form method="post" action="<?= BASE_URL ?>/vehicles/store" class="bo-form-grid">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <div class="bo-field">
      <label for="v_line_id">Ligne *</label>
      <select id="v_line_id" name="line_id" required>
        <?php foreach ($lines as $l): ?>
          <option value="<?= (int) $l['id'] ?>"><?= htmlspecialchars((string) $l['code'] . ' - ' . $l['name'], ENT_QUOTES, 'UTF-8') ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="bo-field">
      <label for="v_label">Matricule / Label *</label>
      <input id="v_label" name="label" required placeholder="28-09">
    </div>
    <div class="bo-field">
      <label for="v_route_key">Route key</label>
      <input id="v_route_key" name="route_key" value="bus28">
    </div>
    <div class="bo-field">
      <label for="v_next_stop">Prochain arrêt *</label>
      <input id="v_next_stop" name="next_stop" required placeholder="Lafayette">
    </div>
    <div class="bo-field">
      <label for="v_speed">Vitesse (km/h)</label>
      <input id="v_speed" type="number" step="0.1" min="0" name="speed_kmh" value="30.0">
    </div>
    <div class="bo-field">
      <label for="v_dist">Distance (km)</label>
      <input id="v_dist" type="number" step="0.01" min="0.1" name="distance_km" value="10.00">
    </div>
    <div class="bo-field">
      <label for="v_prog">Progression (0.0000 - 1.0000)</label>
      <input id="v_prog" type="number" step="0.0001" min="0" max="1" name="progress_t" value="0.2500">
    </div>
    <div class="bo-field">
      <label for="v_dir">Sens</label>
      <select id="v_dir" name="direction">
        <option value="1">Aller (+1)</option>
        <option value="-1">Retour (-1)</option>
      </select>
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
          <th>Véhicule</th>
          <th>Ligne</th>
          <th>Prochain arrêt</th>
          <th>Vitesse</th>
          <th>Progression</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($vehicles as $v): ?>
          <tr>
            <td><strong><?= htmlspecialchars((string) $v['label'], ENT_QUOTES, 'UTF-8') ?></strong></td>
            <td><?= htmlspecialchars((string) $v['line_code'] . ' · ' . $v['line_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $v['next_stop'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $v['speed_kmh'], ENT_QUOTES, 'UTF-8') ?> km/h</td>
            <td><?= round(((float) $v['progress_t']) * 100, 1) ?>%</td>
            <td>
              <form method="post" action="<?= BASE_URL ?>/vehicles/delete" data-confirm="Supprimer ce véhicule ?">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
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