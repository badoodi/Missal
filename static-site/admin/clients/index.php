<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$clients = db()->query("SELECT id, name, company, email, phone, created_at FROM clients ORDER BY name ASC")->fetchAll();

$pageTitle = 'Clients';
$activeNav = 'clients';
include __DIR__ . '/../includes/layout-head.php';
?>

<div style="display:flex;justify-content:flex-end;margin-bottom:18px;">
  <a href="/admin/clients/nouveau.php" class="btn-admin btn-admin-primary">+ Nouveau client</a>
</div>

<div class="admin-card">
  <?php if (!$clients) { ?>
    <div class="admin-empty">
      <div class="admin-empty-title">Aucun client pour l'instant</div>
      <p>Ajoute ta première fiche client pour pouvoir créer des devis et factures.</p>
    </div>
  <?php } else { ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Nom</th><th>Entreprise</th><th>Email</th><th>Téléphone</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($clients as $c) { ?>
            <tr>
              <td><a href="/admin/clients/modifier.php?id=<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></a></td>
              <td><?php echo htmlspecialchars($c['company'] ?? '—'); ?></td>
              <td><?php echo htmlspecialchars($c['email'] ?? '—'); ?></td>
              <td><?php echo htmlspecialchars($c['phone'] ?? '—'); ?></td>
              <td style="text-align:right;">
                <a href="/admin/clients/modifier.php?id=<?php echo $c['id']; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Modifier</a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
