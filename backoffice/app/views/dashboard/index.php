<?php
require __DIR__ . '/../layout/header.php';

$tStatusMap = [
    'V' => ['ok', 'Valide'],
    'U' => ['gray', 'Utilisé'],
    'C' => ['bad', 'Annulé'],
];
?>

<div class="bo-topbar">
  <div>
    <h1>Tableau de bord</h1>
    <p>Vue globale du réseau, de la flotte et des billets.</p>
  </div>
  <div class="bo-actions">
    <a class="bo-btn secondary" href="<?= BASE_URL ?>/lines">Gérer les lignes</a>
    <a class="bo-btn" href="<?= BASE_URL ?>/tickets">Contrôle billets</a>
  </div>
</div>

<div class="bo-kpis">
  <div class="bo-kpi"><small>Lignes</small><strong><?= (int) ($kpis['lines_count'] ?? 0) ?></strong></div>
  <div class="bo-kpi"><small>Arrêts</small><strong><?= (int) ($kpis['stops_count'] ?? 0) ?></strong></div>
  <div class="bo-kpi"><small>Véhicules</small><strong><?= (int) ($kpis['vehicles_count'] ?? 0) ?></strong></div>
  <div class="bo-kpi"><small>Billets émis</small><strong><?= (int) ($kpis['tickets_count'] ?? 0) ?></strong></div>
  <div class="bo-kpi"><small>Utilisateurs</small><strong><?= (int) ($kpis['users_count'] ?? 0) ?></strong></div>
</div>

<div class="bo-card">
  <div class="bo-card-head">
    <h3>Derniers billets</h3>
    <a class="bo-btn secondary sm" href="<?= BASE_URL ?>/tickets">Tout voir</a>
  </div>
  <div class="bo-table-wrap">
    <table class="bo-table">
      <thead>
        <tr>
          <th>Code</th>
          <th>Ligne</th>
          <th>Date voyage</th>
          <th>Qte</th>
          <th>Total</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentTickets as $t): ?>
          <?php
          $st = $t['status'] ?? 'V';
          [$bClass, $bLabel] = $tStatusMap[$st] ?? ['ok', 'Valide'];
          ?>
          <tr>
            <td><code><?= htmlspecialchars((string) $t['ticket_code'], ENT_QUOTES, 'UTF-8') ?></code></td>
            <td><?= htmlspecialchars((string) ($t['line_name'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $t['travel_date'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int) $t['quantity'] ?></td>
            <td><?= number_format((float) $t['total_tnd'], 3, '.', '') ?> TND</td>
            <td><span class="bo-badge <?= $bClass ?>"><?= $bLabel ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>