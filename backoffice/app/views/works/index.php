<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="bo-topbar">
  <div>
    <h1>Travaux & Chantiers</h1>
    <p>Suivez l’avancement des travaux impactant les lignes.</p>
  </div>
</div>

<div class="bo-card">
  <h3 style="margin-bottom:12px">Nouveau chantier</h3>
  <form method="post" action="<?= BASE_URL ?>/works/store" class="bo-form-grid">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <div class="bo-field">
      <label for="w_line_id">Ligne *</label>
      <select id="w_line_id" name="line_id" required>
        <?php foreach ($lines as $l): ?>
          <option value="<?= (int) $l['id'] ?>"><?= htmlspecialchars((string) $l['code'] . ' - ' . $l['name'], ENT_QUOTES, 'UTF-8') ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="bo-field">
      <label for="w_title">Intitulé *</label>
      <input id="w_title" name="title" required placeholder="Réhabilitation de la voie">
    </div>
    <div class="bo-field">
      <label for="w_progress">Avancement (%)</label>
      <input id="w_progress" type="number" min="0" max="100" name="progress_pct" value="25">
    </div>
    <div class="bo-field">
      <label for="w_end">Fin prévue *</label>
      <input id="w_end" type="date" name="planned_end" required value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
    </div>
    <div style="display:flex;align-items:flex-end">
      <button type="submit" class="bo-btn">Enregistrer</button>
    </div>
  </form>
</div>

<div class="bo-card">
  <div class="bo-table-wrap">
    <table class="bo-table">
      <thead>
        <tr>
          <th>Ligne</th>
          <th>Chantier</th>
          <th>Avancement</th>
          <th>Fin prévue</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($works as $w): ?>
          <tr>
            <td><?= htmlspecialchars((string) $w['line_code'] . ' · ' . $w['line_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $w['title'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int) $w['progress_pct'] ?>%</td>
            <td><?= htmlspecialchars((string) $w['planned_end'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <form method="post" action="<?= BASE_URL ?>/works/update" class="bo-inline-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= (int) $w['id'] ?>">
                <input type="hidden" name="title" value="<?= htmlspecialchars((string) $w['title'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="planned_end" value="<?= htmlspecialchars((string) $w['planned_end'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="number" min="0" max="100" name="progress_pct" value="<?= (int) $w['progress_pct'] ?>" style="width:68px;padding:5px 7px;border-radius:7px;border:1px solid #cbd5e1">
                <button type="submit" class="bo-btn secondary sm">Maj %</button>
              </form>
              <form method="post" action="<?= BASE_URL ?>/works/delete" class="bo-inline-form" data-confirm="Supprimer ce chantier ?">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= (int) $w['id'] ?>">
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