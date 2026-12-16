<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$members = db()->query('SELECT id, name, email, role, active, created_at FROM members ORDER BY created_at ASC')->fetchAll();

$pageTitle = 'Membres';
$activeNav = 'membres';
include __DIR__ . '/../includes/layout-head.php';
?>

<div style="display:flex;justify-content:flex-end;margin-bottom:18px;">
  <a href="/admin/membres/nouveau.php" class="btn-admin btn-admin-primary">+ Nouveau membre</a>
</div>

<div class="admin-card">
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($members as $m) { ?>
          <tr>
            <td><?php echo htmlspecialchars($m['name']); ?></td>
            <td><?php echo htmlspecialchars($m['email']); ?></td>
            <td><?php echo $m['role'] === 'admin' ? 'Administrateur' : 'Membre'; ?></td>
            <td><span class="badge <?php echo $m['active'] ? 'badge-accepte' : 'badge-refuse'; ?>"><?php echo $m['active'] ? 'Actif' : 'Désactivé'; ?></span></td>
            <td style="text-align:right;"><a href="/admin/membres/modifier.php?id=<?php echo $m['id']; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Modifier</a></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
