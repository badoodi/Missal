<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$quotes = db()->query("SELECT q.id, q.number, q.status, q.total, q.currency, q.issue_date, c.name AS client_name FROM quotes q JOIN clients c ON c.id = q.client_id ORDER BY q.created_at DESC")->fetchAll();

$statusLabels = ['brouillon' => 'Brouillon', 'envoye' => 'Envoyé', 'accepte' => 'Accepté', 'refuse' => 'Refusé', 'expire' => 'Expiré'];

$pageTitle = 'Devis';
$activeNav = 'devis';
include __DIR__ . '/../includes/layout-head.php';
?>

<div style="display:flex;justify-content:flex-end;margin-bottom:18px;">
  <a href="/admin/devis/nouveau.php" class="btn-admin btn-admin-primary">+ Nouveau devis</a>
</div>

<div class="admin-card">
  <?php if (!$quotes) { ?>
    <div class="admin-empty">
      <div class="admin-empty-title">Aucun devis pour l'instant</div>
      <p>Crée ton premier devis pour un client.</p>
    </div>
  <?php } else { ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Statut</th><th>Montant</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($quotes as $q) { ?>
            <tr>
              <td><a href="/admin/devis/voir.php?id=<?php echo $q['id']; ?>"><?php echo htmlspecialchars($q['number']); ?></a></td>
              <td><?php echo htmlspecialchars($q['client_name']); ?></td>
              <td><?php echo date('d/m/Y', strtotime($q['issue_date'])); ?></td>
              <td><span class="badge badge-<?php echo $q['status']; ?>"><?php echo $statusLabels[$q['status']] ?? $q['status']; ?></span></td>
              <td><?php echo number_format($q['total'], 0, ',', ' ') . ' ' . $q['currency']; ?></td>
              <td style="text-align:right;"><a href="/admin/devis/voir.php?id=<?php echo $q['id']; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Voir</a></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
