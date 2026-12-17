<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();

$pdo = db();

$monthRevenue = (float) $pdo->query("SELECT COALESCE(SUM(paid_amount),0) FROM mf_invoices WHERE status IN ('payee','partiellement_payee') AND DATE_FORMAT(issue_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')")->fetchColumn();
$pendingInvoices = (int) $pdo->query("SELECT COUNT(*) FROM mf_invoices WHERE status IN ('envoyee','en_retard','partiellement_payee')")->fetchColumn();
$pendingQuotes = (int) $pdo->query("SELECT COUNT(*) FROM mf_quotes WHERE status = 'envoye'")->fetchColumn();
$clientCount = (int) $pdo->query("SELECT COUNT(*) FROM mf_clients")->fetchColumn();
$activeProjects = (int) $pdo->query("SELECT COUNT(*) FROM mf_projects WHERE status IN ('a_faire','en_cours')")->fetchColumn();

$recentQuotes = $pdo->query("SELECT q.id, q.number, q.status, q.total, q.currency, q.issue_date, c.name AS client_name FROM mf_quotes q JOIN mf_clients c ON c.id = q.client_id ORDER BY q.created_at DESC LIMIT 5")->fetchAll();
$recentInvoices = $pdo->query("SELECT i.id, i.number, i.status, i.total, i.currency, i.issue_date, c.name AS client_name FROM mf_invoices i JOIN mf_clients c ON c.id = i.client_id ORDER BY i.created_at DESC LIMIT 5")->fetchAll();
$recentProjects = $pdo->query("
  SELECT p.id, p.title, p.status, c.name AS client_name,
    (SELECT COUNT(*) FROM mf_project_steps WHERE project_id = p.id) AS steps_total,
    (SELECT COUNT(*) FROM mf_project_steps WHERE project_id = p.id AND done = 1) AS steps_done
  FROM mf_projects p JOIN mf_clients c ON c.id = p.client_id ORDER BY p.created_at DESC LIMIT 5
")->fetchAll();
$recentForms = $pdo->query("
  SELECT f.id, f.title, (SELECT COUNT(*) FROM mf_form_responses WHERE form_id = f.id) AS response_count
  FROM mf_forms f ORDER BY f.created_at DESC LIMIT 5
")->fetchAll();

$statusLabels = [
  'brouillon' => 'Brouillon', 'envoye' => 'Envoyé', 'envoyee' => 'Envoyée', 'accepte' => 'Accepté',
  'refuse' => 'Refusé', 'expire' => 'Expiré', 'payee' => 'Payée', 'partiellement_payee' => 'Partiel',
  'en_retard' => 'En retard', 'annulee' => 'Annulée',
];

function fmt_amount($n, $currency) {
  return number_format((float) $n, 0, ',', ' ') . ' ' . $currency;
}

$moisFr = [1=>'Janvier',2=>'Février',3=>'Mars',4=>'Avril',5=>'Mai',6=>'Juin',7=>'Juillet',8=>'Août',9=>'Septembre',10=>'Octobre',11=>'Novembre',12=>'Décembre'];
$currentMonthLabel = $moisFr[(int) date('n')];

$pageTitle = 'Tableau de bord';
$activeNav = 'dashboard';
include __DIR__ . '/includes/layout-head.php';
?>

<div class="admin-finance-hero">
  <span class="admin-finance-eyebrow">» Finances · <?php echo htmlspecialchars($currentMonthLabel); ?></span>
  <span class="admin-finance-label">Encaissé ce mois</span>
  <span class="admin-finance-value"><?php echo fmt_amount($monthRevenue, DEFAULT_CURRENCY); ?></span>
  <div class="admin-finance-actions">
    <a href="/finances.php" class="btn-admin btn-admin-primary">Voir les finances</a>
    <a href="/factures/" class="btn-admin btn-admin-ghost">Factures</a>
  </div>
</div>

<div class="admin-stats-grid">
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
  <a href="/planning/" class="admin-quick-tile">
    <span class="admin-quick-tile-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
    + Planifier un événement
  </a>
  <a href="/devis/nouveau.php" class="admin-quick-tile admin-quick-tile-dark">
    <span class="admin-quick-tile-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 13h6M9 17h6"/></svg></span>
    + Nouveau devis
  </a>
  <a href="/factures/nouveau.php" class="admin-quick-tile">
    <span class="admin-quick-tile-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span>
    + Nouvelle facture
  </a>
  <a href="/clients/nouveau.php" class="admin-quick-tile admin-quick-tile-dark">
    <span class="admin-quick-tile-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
    + Nouveau client
  </a>
  <a href="/projets/nouveau.php" class="admin-quick-tile">
    <span class="admin-quick-tile-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></span>
    + Nouveau projet
  </a>
  <a href="/formulaires/nouveau.php" class="admin-quick-tile admin-quick-tile-dark">
    <span class="admin-quick-tile-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l2 2 4-4"/><rect x="3" y="3" width="18" height="18" rx="2"/></svg></span>
    + Nouveau formulaire
  </a>
  <a href="/clients/" class="admin-quick-tile">
    <span class="admin-quick-tile-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
    Voir les clients
  </a>
</div>

<?php if ($recentProjects) { ?>
<div class="admin-card">
  <div class="admin-card-head">
    <h2 class="admin-card-title">Avancement des projets récents</h2>
    <a href="/projets/" class="btn-admin btn-admin-ghost btn-admin-sm" style="margin-left:auto;">Tout voir</a>
  </div>
  <div class="admin-gauge-list">
    <?php
    $gaugeColors = ['var(--accent)', 'var(--ink)', '#3d7d8f'];
    foreach ($recentProjects as $gi => $p) {
      $pct = (int) $p['steps_total'] > 0 ? (int) round($p['steps_done'] / $p['steps_total'] * 100) : 0;
      $color = $gaugeColors[$gi % count($gaugeColors)];
    ?>
      <div class="admin-gauge">
        <div class="admin-gauge-head">
          <span class="admin-gauge-dot" style="background:<?php echo $color; ?>;"></span>
          <span class="admin-gauge-label"><?php echo htmlspecialchars($p['title']); ?></span>
          <span class="admin-gauge-sub">(<?php echo htmlspecialchars($p['client_name']); ?>)</span>
          <span class="admin-gauge-amount"><?php echo (int) $p['steps_done']; ?>/<?php echo (int) $p['steps_total']; ?> étapes <span class="admin-pill admin-pill-accent"><?php echo $pct; ?>%</span></span>
        </div>
        <div class="admin-gauge-bar-track"><div class="admin-gauge-bar-fill" style="width:<?php echo $pct; ?>%;background:<?php echo $color; ?>;"></div></div>
      </div>
    <?php } ?>
  </div>
</div>
<?php } ?>

<div class="admin-card">
  <div class="admin-card-head">
    <h2 class="admin-card-title">Devis récents</h2>
    <a href="/devis/" class="btn-admin btn-admin-ghost btn-admin-sm" style="margin-left:auto;">Tout voir</a>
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
              <td><a href="/devis/voir.php?id=<?php echo $q['id']; ?>"><?php echo htmlspecialchars($q['number']); ?></a></td>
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
    <a href="/factures/" class="btn-admin btn-admin-ghost btn-admin-sm" style="margin-left:auto;">Tout voir</a>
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
              <td><a href="/factures/voir.php?id=<?php echo $inv['id']; ?>"><?php echo htmlspecialchars($inv['number']); ?></a></td>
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
    <h2 class="admin-card-title">Formulaires récents</h2>
    <a href="/formulaires/" class="btn-admin btn-admin-ghost btn-admin-sm" style="margin-left:auto;">Tout voir</a>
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
              <td><a href="/formulaires/voir.php?id=<?php echo $f['id']; ?>"><?php echo htmlspecialchars($f['title']); ?></a></td>
              <td><?php echo (int) $f['response_count']; ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<?php include __DIR__ . '/includes/layout-foot.php'; ?>
