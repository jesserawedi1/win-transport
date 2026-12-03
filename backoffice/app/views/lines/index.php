<?php
require __DIR__ . '/../layout/header.php';

$statusMap = [
    'A' => ['ok', 'Active'],
    'D' => ['warn', 'Disrupted'],
    'S' => ['bad', 'Suspended'],
];
?>

<div class="bo-topbar">
  <div>
    <h1>Gestion des lignes</h1>
    <p>Ajoutez, modifiez le statut ou supprimez les lignes de transport.</p>
  </div>
  <div class="bo-actions">
    <input id="boFilterInput" type="search" placeholder="Filtrer une ligne..." style="padding:8px 12px;border-radius:9px;border:1px solid #cbd5e1">
    <a class="bo-btn" href="<?= BASE_URL ?>/lines/create">+ Ajouter une ligne</a>
  </div>
</div>

<div class="bo-card">
  <div class="bo-table-wrap">
    <table class="bo-table" id="boFilterTable">
      <thead>
        <tr>
          <th>Code</th>
          <th>Nom</th>
          <th>Type</th>
          <th>Gouvernorat</th>
          <th>Trajet</th>
          <th>Tarif</th>
          <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lines as $line): ?>
          <?php
          $st = $line['status'] ?? 'A';
          [$bClass, $bLabel] = $statusMap[$st] ?? ['ok', 'Active'];
          ?>
          <tr>
            <td><strong><?= htmlspecialchars((string) $line['code'], ENT_QUOTES, 'UTF-8') ?></strong></td>
            <td><?= htmlspecialchars((string) $line['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $line['transport_type'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $line['governorate'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $line['origin_stop'], ENT_QUOTES, 'UTF-8') ?> -> <?= htmlspecialchars((string) $line['destination_stop'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= number_format((float) $line['fare_tnd'], 3, '.', '') ?> TND</td>
            <td><span class="bo-badge <?= $bClass ?>"><?= $bLabel ?></span></td>
            <td>
              <div class="bo-inline-form">
                <a class="bo-btn secondary sm" href="<?= BASE_URL ?>/lines/<?= (int) $line['id'] ?>/edit">Éditer</a>
                <form method="post" action="<?= BASE_URL ?>/lines/status" class="bo-inline-form">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="id" value="<?= (int) $line['id'] ?>">
                  <select name="status" style="padding:5px 8px;border-radius:7px;border:1px solid #cbd5e1;font-size:12px">
                    <option value="A" <?= $st === 'A' ? 'selected' : '' ?>>A</option>
                    <option value="D" <?= $st === 'D' ? 'selected' : '' ?>>D</option>
                    <option value="S" <?= $st === 'S' ? 'selected' : '' ?>>S</option>
                  </select>
                  <button type="submit" class="bo-btn secondary sm">OK</button>
                </form>
                <form method="post" action="<?= BASE_URL ?>/lines/delete" class="bo-inline-form" data-confirm="Supprimer cette ligne ?">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="id" value="<?= (int) $line['id'] ?>">
                  <button type="submit" class="bo-btn danger sm">Suppr.</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>