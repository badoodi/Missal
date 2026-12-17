<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();

$pdo = db();

$monthRevenue = (float) $pdo->query("SELECT COALESCE(SUM(paid_amount),0) FROM invoices WHERE status IN ('payee','partiellement_payee') AND DATE_FORMAT(issue_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')")->fetchColumn();
$pendingInvoices = (int) $pdo->query("SELECT COUNT(*) FROM invoices WHERE status IN ('envoyee','en_retard','partiellement_payee')")->fetchColumn();
$pendingQuotes = (int) $pdo->query("SELECT COUNT(*) FROM quotes WHERE status = 'envoye'")->fetchColumn();
$clientCount = (int) $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$activeProjects = (int) $pdo->query("SELECT COUNT(*) FROM projects WHERE status IN ('a_faire','en_cours')")->fetchColumn();

$recentQuotes = $pdo->query("SELECT q.id, q.number, q.status, q.total, q.currency, q.issue_date, c.name AS client_name FROM quotes q JOIN clients c ON c.id = q.client_id ORDER BY q.created_at DESC LIMIT 5")->fetchAll();
$recentInvoices = $pdo->query("SELECT i.id, i.number, i.status, i.total, i.currency, i.issue_date, c.name AS client_name FROM invoices i JOIN clients c ON c.id = i.client_id ORDER BY i.created_at DESC LIMIT 5")->fetchAll();
$recentProjects = $pdo->query("
  SELECT p.id, p.title, p.status, c.name AS client_name,
    (SELECT COUNT(*) FROM project_steps WHERE project_id = p.id) AS steps_total,
    (SELECT COUNT(*) FROM project_steps WHERE project_id = p.id AND done = 1) AS steps_done
  FROM projects p JOIN clients c ON c.id = p.client_id ORDER BY p.created_at DESC LIMIT 5
")->fetchAll();
$recentForms = $pdo->query("
  SELECT f.id, f.title, (SELECT COUNT(*) FROM form_responses WHERE form_id = f.id) AS response_count
  FROM forms f ORDER BY f.created_at DESC LIMIT 5
")->fetchAll();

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
  <div class="admin-stat-tile">
    <span class="admin-stat-value"><?php echo $activeProjects; ?></span>
    <span class="admin-stat-label">Projets en cours</span>
  </div>
</div>

<div class="admin-quick-grid">
  <a href="/admin/devis/nouveau.php" class="admin-quick-tile">+ Nouveau devis</a>
  <a href="/admin/factures/nouveau.php" class="admin-quick-tile">+ Nouvelle facture</a>
  <a href="/admin/clients/nouveau.php" class="admin-quick-tile">+ Nouveau client</a>
  <a href="/admin/projets/nouveau.php" class="admin-quick-tile">+ Nouveau projet</a>
  <a href="/admin/formulaires/nouveau.php" class="admin-quick-tile">+ Nouveau formulaire</a>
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

<div class="admin-card">
  <div class="admin-card-head">
    <h2 class="admin-card-title">Projets récents</h2>
    <a href="/admin/projets/" class="btn-admin btn-admin-ghost btn-admin-sm" style="margin-left:auto;">Tout voir</a>
  </div>
  <?php if (!$recentProjects) { ?>
    <div class="admin-empty">Aucun projet pour l'instant.</div>
  <?php } else { ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Projet</th><th>Client</th><th>Statut</th><th>Étapes</th></tr></thead>
        <tbody>
          <?php foreach ($recentProjects as $p) {
            $badgeClass = $p['status'] === 'termine' ? 'payee' : ($p['status'] === 'annule' ? 'annulee' : ($p['status'] === 'en_cours' ? 'envoyee' : 'brouillon'));
          ?>
            <tr>
              <td><a href="/admin/projets/voir.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['title']); ?></a></td>
              <td><?php echo htmlspecialchars($p['client_name']); ?></td>
              <td><span class="badge badge-<?php echo $badgeClass; ?>"><?php echo PROJECT_STATUS_LABELS[$p['status']] ?? $p['status']; ?></span></td>
              <td><?php echo (int) $p['steps_done']; ?>/<?php echo (int) $p['steps_total']; ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<div class="admin-card">
  <div class="admin-card-head">
    <h2 class="admin-card-title">Formulaires récents</h2>
    <a href="/admin/formulaires/" class="btn-admin btn-admin-ghost btn-admin-sm" style="margin-left:auto;">Tout voir</a>
  </div>
  <?php if (!$recentForms) { ?>
    <div class="admin-empty">Aucun formulaire pour l'instant.</div>
  <?php } else { ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Formulaire</th><th>Réponses</th></tr></thead>
        <tbody>
          <?php foreach ($recentForms as $f) { ?>
            <tr>
              <td><a href="/admin/formulaires/voir.php?id=<?php echo $f['id']; ?>"><?php echo htmlspecialchars($f['title']); ?></a></td>
              <td><?php echo (int) $f['response_count']; ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<?php include __DIR__ . '/includes/layout-foot.php'; ?>
