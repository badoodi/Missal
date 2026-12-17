<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$forms = db()->query("
  SELECT f.*, (SELECT COUNT(*) FROM form_responses r WHERE r.form_id = f.id) AS response_count
  FROM forms f ORDER BY f.created_at DESC
")->fetchAll();

$pageTitle = 'Formulaires';
$activeNav = 'formulaires';
include __DIR__ . '/../includes/layout-head.php';
?>

<div style="display:flex;justify-content:flex-end;margin-bottom:18px;">
  <a href="/admin/formulaires/nouveau.php" class="btn-admin btn-admin-primary">+ Nouveau formulaire</a>
</div>

<div class="admin-card">
  <?php if (!$forms) { ?>
    <div class="admin-empty">
      <div class="admin-empty-title">Aucun formulaire pour l'instant</div>
      <p>Crée un formulaire pour récolter des informations auprès de tes clients.</p>
    </div>
  <?php } else { ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Titre</th><th>Réponses</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($forms as $f) { ?>
            <tr>
              <td><a href="/admin/formulaires/voir.php?id=<?php echo $f['id']; ?>"><?php echo htmlspecialchars($f['title']); ?></a></td>
              <td><?php echo $f['response_count']; ?></td>
              <td style="text-align:right;"><a href="/admin/formulaires/voir.php?id=<?php echo $f['id']; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Voir</a></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
