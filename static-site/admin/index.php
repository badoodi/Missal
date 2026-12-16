<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$pdo = db();

$monthRevenue = (float) $pdo->query("SELECT COALESCE(SUM(paid_amount),0) FROM invoices WHERE status IN ('payee','partiellement_payee') AND DATE_FORMAT(issue_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')")->fetchColumn();
$pendingInvoices = (int) $pdo->query("SELECT COUNT(*) FROM invoices WHERE status IN ('envoyee','en_retard','partiellement_payee')")->fetchColumn();
$pendingQuotes = (int) $pdo->query("SELECT COUNT(*) FROM quotes WHERE status = 'envoye'")->fetchColumn();
$clientCount = (int) $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();

$recentQuotes = $pdo->query("SELECT q.id, q.number, q.status, q.total, q.currency, q.issue_date, c.name AS client_name FROM quotes q JOIN clients c ON c.id = q.client_id ORDER BY q.created_at DESC LIMIT 5")->fetchAll();
$recentInvoices = $pdo->query("SELECT i.id, i.number, i.status, i.total, i.currency, i.issue_date, c.name AS client_name FROM invoices i JOIN clients c ON c.id = i.client_id ORDER BY i.created_at DESC LIMIT 5")->fetchAll();

$statusLabels = [
  'brouillon' => 'Brouillon', 'envoye' => 'Envoyé', 'envoyee' => 'Envoyée', 'accepte' => 'Accepté',
  'refuse' => 'Refusé', 'expire' => 'Expiré', 'payee' => 'Payée', 'partiellement_payee' => 'Partiel',
  'en_retard' => 'En retard', 'annulee' => 'Annulée',
];

function fmt_amount($n, $currency) {
  return number_format((float) $n, 0, ',', ' ') . ' ' . $currency;
}

$pageTitle = 'Tableau de bord';
$activeNav = 'dashboard';
include __DIR__ . '/includes/layout-head.php';
?>

<div class="admin-stats-grid">
  <div class="admin-stat-tile">
    <span class="admin-stat-value"><?php echo fmt_amount($monthRevenue, DEFAULT_CURRENCY); ?></span>
    <span class="admin-stat-label">Encaissé ce mois</span>
  </div>
  <div class="admin-stat-tile">
    <span class="admin-stat-value"><?php echo $pendingInvoices; ?></span>
    <span class="admin-stat-label">Factures en attente</span>
  </div>
  <div class="admin-stat-tile">
    <span class="admin-stat-value"><?php echo $pendingQuotes; ?></span>
    <span class="admin-stat-label">Devis en attente</span>
  </div>
  <div class="admin-stat-tile">
    <span class="admin-stat-value"><?php echo $clientCount; ?></span>
    <span class="admin-stat-label">Clients</span>
  </div>
</div>

<div class="admin-quick-grid">
  <a href="/admin/devis/nouveau.php" class="admin-quick-tile">+ Nouveau devis</a>
  <a href="/admin/factures/nouveau.php" class="admin-quick-tile">+ Nouvelle facture</a>
  <a href="/admin/clients/nouveau.php" class="admin-quick-tile">+ Nouveau client</a>
  <a href="/admin/clients/" class="admin-quick-tile">Voir les clients</a>
</div>

<div class="admin-card">
  <div class="admin-card-head">
    <h2 class="admin-card-title">Devis récents</h2>
    <a href="/admin/devis/" class="btn-admin btn-admin-ghost btn-admin-sm" style="margin-left:auto;">Tout voir</a>
  </div>
  <?php if (!$recentQuotes) { ?>
    <div class="admin-empty">Aucun devis pour l'instant.</div>
  <?php } else { ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Statut</th><th>Montant</th></tr></thead>
        <tbody>
          <?php foreach ($recentQuotes as $q) { ?>
            <tr>
              <td><a href="/admin/devis/voir.php?id=<?php echo $q['id']; ?>"><?php echo htmlspecialchars($q['number']); ?></a></td>
              <td><?php echo htmlspecialchars($q['client_name']); ?></td>
              <td><?php echo date('d/m/Y', strtotime($q['issue_date'])); ?></td>
              <td><span class="badge badge-<?php echo $q['status']; ?>"><?php echo $statusLabels[$q['status']] ?? $q['status']; ?></span></td>
              <td><?php echo fmt_amount($q['total'], $q['currency']); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<div class="admin-card">
  <div class="admin-card-head">
    <h2 class="admin-card-title">Factures récentes</h2>
    <a href="/admin/factures/" class="btn-admin btn-admin-ghost btn-admin-sm" style="margin-left:auto;">Tout voir</a>
  </div>
  <?php if (!$recentInvoices) { ?>
    <div class="admin-empty">Aucune facture pour l'instant.</div>
  <?php } else { ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Statut</th><th>Montant</th></tr></thead>
        <tbody>
          <?php foreach ($recentInvoices as $inv) { ?>
            <tr>
              <td><a href="/admin/factures/voir.php?id=<?php echo $inv['id']; ?>"><?php echo htmlspecialchars($inv['number']); ?></a></td>
              <td><?php echo htmlspecialchars($inv['client_name']); ?></td>
              <td><?php echo date('d/m/Y', strtotime($inv['issue_date'])); ?></td>
              <td><span class="badge badge-<?php echo $inv['status']; ?>"><?php echo $statusLabels[$inv['status']] ?? $inv['status']; ?></span></td>
              <td><?php echo fmt_amount($inv['total'], $inv['currency']); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<?php include __DIR__ . '/includes/layout-foot.php'; ?>
