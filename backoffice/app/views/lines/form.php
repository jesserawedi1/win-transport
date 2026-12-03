<?php
require __DIR__ . '/../layout/header.php';
$isEdit = is_array($line ?? null);
$actionUrl = $isEdit ? (BASE_URL . '/lines/' . (int) $line['id'] . '/update') : (BASE_URL . '/lines/store');
?>

<div class="bo-topbar">
  <div>
    <h1><?= $isEdit ? 'Modifier la ligne' : 'Nouvelle ligne' ?></h1>
    <p>Renseignez les informations de la ligne dans la base partagée.</p>
  </div>
  <a class="bo-btn secondary" href="<?= BASE_URL ?>/lines">Retour aux lignes</a>
</div>

<div class="bo-card">
  <form method="post" action="<?= $actionUrl ?>" style="display:grid;gap:16px">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">

    <div class="bo-form-grid">
      <div class="bo-field">
        <label for="code">Code *</label>
        <input id="code" name="code" required value="<?= htmlspecialchars((string) ($line['code'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="BUS-28">
      </div>
      <div class="bo-field">
        <label for="name">Nom *</label>
        <input id="name" name="name" required value="<?= htmlspecialchars((string) ($line['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Bus 28">
      </div>
      <div class="bo-field">
        <label for="transport_type">Type *</label>
        <?php $curType = $line['transport_type'] ?? 'bus'; ?>
        <select id="transport_type" name="transport_type">
          <?php foreach (['bus', 'metro', 'train', 'louage'] as $tp): ?>
            <option value="<?= $tp ?>" <?= $curType === $tp ? 'selected' : '' ?>><?= ucfirst($tp) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="bo-field">
        <label for="governorate">Gouvernorat *</label>
        <input id="governorate" name="governorate" required value="<?= htmlspecialchars((string) ($line['governorate'] ?? 'Tunis'), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div class="bo-field">
        <label for="origin_stop">Arrêt de départ *</label>
        <input id="origin_stop" name="origin_stop" required value="<?= htmlspecialchars((string) ($line['origin_stop'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div class="bo-field">
        <label for="destination_stop">Arrêt d’arrivée *</label>
        <input id="destination_stop" name="destination_stop" required value="<?= htmlspecialchars((string) ($line['destination_stop'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div class="bo-field">
        <label for="fare_tnd">Tarif (TND) *</label>
        <input id="fare_tnd" type="number" step="0.001" min="0" name="fare_tnd" required value="<?= htmlspecialchars((string) ($line['fare_tnd'] ?? '0.700'), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div class="bo-field">
        <label for="frequency_min">Fréquence (min)</label>
        <input id="frequency_min" type="number" min="0" name="frequency_min" value="<?= (int) ($line['frequency_min'] ?? 15) ?>">
      </div>
      <div class="bo-field">
        <label for="status">Statut *</label>
        <?php $curSt = $line['status'] ?? 'A'; ?>
        <select id="status" name="status">
          <option value="A" <?= $curSt === 'A' ? 'selected' : '' ?>>Active (A)</option>
          <option value="D" <?= $curSt === 'D' ? 'selected' : '' ?>>Disrupted (D)</option>
          <option value="S" <?= $curSt === 'S' ? 'selected' : '' ?>>Suspended (S)</option>
        </select>
      </div>
      <label class="bo-check">
        <input type="checkbox" name="per_seat" value="1" <?= ((int) ($line['per_seat'] ?? 0)) === 1 ? 'checked' : '' ?>>
        Tarif par place (louage)
      </label>
      <label class="bo-check">
        <input type="checkbox" name="is_favorite" value="1" <?= ((int) ($line['is_favorite'] ?? 0)) === 1 ? 'checked' : '' ?>>
        Ligne mise en avant
      </label>
    </div>

    <div>
      <button type="submit" class="bo-btn"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer la ligne' ?></button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>