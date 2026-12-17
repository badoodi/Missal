<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_login();

$projects = db()->query("
  SELECT p.*, c.name AS client_name,
    (SELECT COUNT(*) FROM mf_project_steps s WHERE s.project_id = p.id) AS steps_count,
    (SELECT COUNT(*) FROM mf_project_steps s WHERE s.project_id = p.id AND s.done = 1) AS steps_done
  FROM mf_projects p JOIN mf_clients c ON c.id = p.client_id
  ORDER BY p.created_at DESC
")->fetchAll();

$pageTitle = 'Projets';
$activeNav = 'projets';
include __DIR__ . '/../includes/layout-head.php';
?>

<div style="display:flex;justify-content:flex-end;margin-bottom:18px;">
  <a href="/projets/nouveau.php" class="btn-admin btn-admin-primary">+ Nouveau projet</a>
</div>

<div class="admin-card">
  <?php if (!$projects) { ?>
    <div class="admin-empty">
      <div class="admin-empty-title">Aucun projet pour l'instant</div>
      <p>Lance ton premier projet pour un client.</p>
    </div>
  <?php } else { ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Titre</th><th>Client</th><th>Type</th><th>Statut</th><th>Progression</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($projects as $p) {
            $progress = $p['steps_count'] > 0 ? (int) round($p['steps_done'] / $p['steps_count'] * 100) : 0;
          ?>
            <tr>
              <td><a href="/projets/voir.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['title']); ?></a></td>
              <td><?php echo htmlspecialchars($p['client_name']); ?></td>
              <td><?php echo htmlspecialchars($p['project_type'] ?? '—'); ?></td>
              <td><span class="badge badge-<?php echo $p['status'] === 'termine' ? 'payee' : ($p['status'] === 'annule' ? 'annulee' : ($p['status'] === 'en_cours' ? 'envoyee' : 'brouillon')); ?>"><?php echo PROJECT_STATUS_LABELS[$p['status']] ?? $p['status']; ?></span></td>
              <td>
                <div class="admin-mini-gauge">
                  <div class="admin-mini-gauge-track"><div class="admin-mini-gauge-fill" style="width:<?php echo $progress; ?>%;"></div></div>
                  <span class="admin-mini-gauge-text"><?php echo $progress; ?>% (<?php echo $p['steps_done']; ?>/<?php echo $p['steps_count']; ?>)</span>
                </div>
              </td>
              <td style="text-align:right;"><a href="/projets/voir.php?id=<?php echo $p['id']; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Voir</a></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
