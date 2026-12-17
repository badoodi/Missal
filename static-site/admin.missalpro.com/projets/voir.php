<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT p.*, c.name AS client_name FROM mf_projects p JOIN mf_clients c ON c.id = p.client_id WHERE p.id = ?');
$stmt->execute([$id]);
$project = $stmt->fetch();
if (!$project) { http_response_code(404); die('Projet introuvable.'); }

$stepsStmt = db()->prepare('SELECT * FROM mf_project_steps WHERE project_id = ? ORDER BY position ASC');
$stepsStmt->execute([$id]);
$steps = $stepsStmt->fetchAll();
$total = count($steps);
$done = count(array_filter($steps, fn($s) => (int) $s['done'] === 1));
$progress = $total > 0 ? (int) round($done / $total * 100) : 0;

$shareUrl = public_base_url() . '/suivi.php?code=' . urlencode($project['share_code']);

$pageTitle = 'Projet ' . $project['title'];
$activeNav = 'projets';
include __DIR__ . '/../includes/layout-head.php';
?>

<div class="admin-card">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;margin-bottom:22px;">
    <div>
      <h2 style="margin:0 0 6px;font-size:22px;"><?php echo htmlspecialchars($project['title']); ?></h2>
      <span class="badge badge-<?php echo $project['status'] === 'termine' ? 'payee' : ($project['status'] === 'annule' ? 'annulee' : ($project['status'] === 'en_cours' ? 'envoyee' : 'brouillon')); ?>"><?php echo PROJECT_STATUS_LABELS[$project['status']] ?? $project['status']; ?></span>
      <?php if ($project['project_type']) { ?><span style="color:var(--ink-62);font-size:13px;margin-left:8px;"><?php echo htmlspecialchars($project['project_type']); ?></span><?php } ?>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <a href="/projets/modifier.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Modifier</a>
    </div>
  </div>

  <div class="admin-form-row" style="margin-bottom:22px;">
    <div>
      <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:4px;">Client</div>
      <div><?php echo htmlspecialchars($project['client_name']); ?></div>
    </div>
    <div>
      <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:4px;">Tarif</div>
      <div><?php echo number_format($project['final_amount'], 0, ',', ' ') . ' ' . $project['currency']; ?><?php echo ($project['discount_type'] !== 'none' && (float) $project['initial_amount'] !== (float) $project['final_amount']) ? ' (remise appliquée)' : ''; ?></div>
    </div>
  </div>

  <div style="margin-bottom:22px;">
    <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:8px;">Lien de suivi client (sans connexion)</div>
    <div class="admin-share-link">
      <input type="text" readonly value="<?php echo htmlspecialchars($shareUrl); ?>" onclick="this.select();">
      <button type="button" class="btn-admin btn-admin-ghost btn-admin-sm" onclick="navigator.clipboard.writeText(this.previousElementSibling.value); this.textContent='Copié !';">Copier</button>
    </div>
  </div>

  <?php if ($project['notes']) { ?>
    <div style="margin-bottom:22px;">
      <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:6px;">Contexte &amp; notes</div>
      <p style="white-space:pre-wrap;margin:0;"><?php echo htmlspecialchars($project['notes']); ?></p>
    </div>
  <?php } ?>

  <div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
      <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);">Étapes</div>
      <span class="admin-pill admin-pill-accent" style="margin-left:0;"><?php echo $progress; ?>%</span>
    </div>
    <div class="admin-gauge-bar-track" style="margin-bottom:16px;"><div class="admin-gauge-bar-fill" style="width:<?php echo $progress; ?>%;background:var(--accent);"></div></div>
    <?php if (!$steps) { ?>
      <p style="color:var(--ink-45);">Aucune étape définie.</p>
    <?php } ?>
    <?php foreach ($steps as $s) { ?>
      <form method="post" action="/projets/etape-toggle.php" style="display:flex;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:1px solid rgba(11,13,14,0.07);">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
        <input type="hidden" name="project_id" value="<?php echo $id; ?>">
        <input type="hidden" name="step_id" value="<?php echo $s['id']; ?>">
        <button type="submit" style="width:22px;height:22px;border-radius:50%;flex-shrink:0;margin-top:2px;border:1px solid <?php echo $s['done'] ? 'var(--accent)' : 'rgba(11,13,14,0.25)'; ?>;background:<?php echo $s['done'] ? 'var(--accent)' : 'transparent'; ?>;color:#fff;cursor:pointer;font-size:12px;line-height:1;">
          <?php echo $s['done'] ? '✓' : ''; ?>
        </button>
        <div>
          <div style="font-size:14px;<?php echo $s['done'] ? 'color:var(--ink-45);text-decoration:line-through;' : ''; ?>"><?php echo htmlspecialchars($s['title']); ?></div>
          <?php if ($s['description']) { ?><div style="font-size:12px;color:var(--ink-62);"><?php echo htmlspecialchars($s['description']); ?></div><?php } ?>
        </div>
      </form>
    <?php } ?>
  </div>
</div>

<form method="post" action="/projets/supprimer.php" data-confirm="Supprimer définitivement ce projet ?" style="margin-top:14px;">
  <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
  <input type="hidden" name="id" value="<?php echo $id; ?>">
  <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Supprimer ce projet</button>
</form>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
