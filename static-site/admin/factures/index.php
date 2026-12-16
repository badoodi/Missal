<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$invoices = db()->query("SELECT i.id, i.number, i.status, i.total, i.currency, i.issue_date, c.name AS client_name FROM invoices i JOIN clients c ON c.id = i.client_id ORDER BY i.created_at DESC")->fetchAll();

$statusLabels = ['brouillon' => 'Brouillon', 'envoyee' => 'Envoyée', 'payee' => 'Payée', 'partiellement_payee' => 'Partiel', 'en_retard' => 'En retard', 'annulee' => 'Annulée'];

$pageTitle = 'Factures';
$activeNav = 'factures';
include __DIR__ . '/../includes/layout-head.php';
?>

<div style="display:flex;justify-content:flex-end;margin-bottom:18px;">
  <a href="/admin/factures/nouveau.php" class="btn-admin btn-admin-primary">+ Nouvelle facture</a>
</div>

<div class="admin-card">
  <?php if (!$invoices) { ?>
    <div class="admin-empty">
      <div class="admin-empty-title">Aucune facture pour l'instant</div>
      <p>Crée une facture directement, ou convertis un devis accepté.</p>
    </div>
  <?php } else { ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Statut</th><th>Montant</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($invoices as $inv) { ?>
            <tr>
              <td><a href="/admin/factures/voir.php?id=<?php echo $inv['id']; ?>"><?php echo htmlspecialchars($inv['number']); ?></a></td>
              <td><?php echo htmlspecialchars($inv['client_name']); ?></td>
              <td><?php echo date('d/m/Y', strtotime($inv['issue_date'])); ?></td>
              <td><span class="badge badge-<?php echo $inv['status']; ?>"><?php echo $statusLabels[$inv['status']] ?? $inv['status']; ?></span></td>
              <td><?php echo number_format($inv['total'], 0, ',', ' ') . ' ' . $inv['currency']; ?></td>
              <td style="text-align:right;"><a href="/admin/factures/voir.php?id=<?php echo $inv['id']; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Voir</a></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
