<?php
require __DIR__ . '/../layout/header.php';

$statusMap = [
    'V' => ['ok', 'Valide'],
    'U' => ['gray', 'Utilisé'],
    'C' => ['bad', 'Annulé'],
];
?>

<div class="bo-topbar">
  <div>
    <h1>Billets & Contrôle</h1>
    <p>Validez l’utilisation (scan agent) ou annulez un billet.</p>
  </div>
  <input id="boFilterInput" type="search" placeholder="Rechercher code ou ligne..." style="padding:8px 12px;border-radius:9px;border:1px solid #cbd5e1">
</div>

<div class="bo-kpis">
  <div class="bo-kpi"><small>Total billets</small><strong><?= (int) ($stats['total_tickets'] ?? 0) ?></strong></div>
  <div class="bo-kpi"><small>Valides</small><strong><?= (int) ($stats['valid_count'] ?? 0) ?></strong></div>
  <div class="bo-kpi"><small>Utilisés</small><strong><?= (int) ($stats['used_count'] ?? 0) ?></strong></div>
  <div class="bo-kpi"><small>Annulés</small><strong><?= (int) ($stats['cancelled_count'] ?? 0) ?></strong></div>
</div>

<div class="bo-card">
  <div class="bo-table-wrap">
    <table class="bo-table" id="boFilterTable">
      <thead>
        <tr>
          <th>Code</th>
          <th>Ligne</th>
          <th>Date voyage</th>
          <th>Qte</th>
          <th>Total</th>
          <th>Statut</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tickets as $t): ?>
          <?php
          $st = $t['status'] ?? 'V';
          [$bClass, $bLabel] = $statusMap[$st] ?? ['ok', 'Valide'];
          ?>
          <tr>
            <td><code><?= htmlspecialchars((string) $t['ticket_code'], ENT_QUOTES, 'UTF-8') ?></code></td>
            <td><?= htmlspecialchars((string) $t['line_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $t['travel_date'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int) $t['quantity'] ?></td>
            <td><?= number_format((float) $t['total_tnd'], 3, '.', '') ?> TND</td>
            <td><span class="bo-badge <?= $bClass ?>"><?= $bLabel ?></span></td>
            <td>
              <form method="post" action="<?= BASE_URL ?>/tickets/status" class="bo-inline-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="ticket_code" value="<?= htmlspecialchars((string) $t['ticket_code'], ENT_QUOTES, 'UTF-8') ?>">
                <select name="status" style="padding:5px 8px;border-radius:7px;border:1px solid #cbd5e1;font-size:12px">
                  <option value="V" <?= $st === 'V' ? 'selected' : '' ?>>Valide (V)</option>
                  <option value="U" <?= $st === 'U' ? 'selected' : '' ?>>Utilisé (U)</option>
                  <option value="C" <?= $st === 'C' ? 'selected' : '' ?>>Annulé (C)</option>
                </select>
                <button type="submit" class="bo-btn secondary sm">Appliquer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>