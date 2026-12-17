<?php
require_once __DIR__ . '/includes/db.php';

$code = $_GET['code'] ?? '';
$project = null;
$steps = [];
if ($code !== '') {
  $stmt = db()->prepare('SELECT p.title, p.project_type, p.status, c.name AS client_name FROM mf_projects p JOIN mf_clients c ON c.id = p.client_id WHERE p.share_code = ? LIMIT 1');
  $stmt->execute([$code]);
  $project = $stmt->fetch();
  if ($project) {
    $pStmt = db()->prepare('SELECT ps.* FROM mf_projects p JOIN mf_project_steps ps ON ps.project_id = p.id WHERE p.share_code = ? ORDER BY ps.position ASC');
    $pStmt->execute([$code]);
    $steps = $pStmt->fetchAll();
  }
}

$total = count($steps);
$done = count(array_filter($steps, fn($s) => (int) $s['done'] === 1));
$progress = $total > 0 ? (int) round($done / $total * 100) : 0;
$circumference = 2 * M_PI * 36;
$offset = $circumference * (1 - $progress / 100);

$statusLabels = ['a_faire' => 'À faire', 'en_cours' => 'En cours', 'termine' => 'Terminé', 'annule' => 'Annulé'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Suivi de projet — Missal Studio</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@200;300;400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Saira+Semi+Condensed:wght@100;200;300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
<style>
  body.suivi-body { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
  .suivi-card { width: 100%; max-width: 480px; background: #fff; border-radius: 16px; padding: 36px 32px; }
  .suivi-logo { font-family: var(--f-saira); font-size: 16px; letter-spacing: 0.08em; display: block; margin-bottom: 26px; opacity: 0.6; }
  .suivi-head { display: flex; align-items: center; gap: 20px; margin-bottom: 28px; }
  .suivi-step { display: flex; align-items: flex-start; gap: 12px; padding: 12px 0; border-bottom: 1px solid rgba(11,13,14,0.08); }
  .suivi-step:last-child { border-bottom: none; }
  .suivi-step-icon { width: 22px; height: 22px; border-radius: 50%; flex-shrink: 0; margin-top: 2px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #fff; }
  .progress-ring-wrap { position: relative; width: 84px; height: 84px; flex-shrink: 0; }
  .progress-ring-wrap svg { transform: rotate(-90deg); }
  .progress-ring-value { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-family: var(--f-saira); font-size: 18px; font-weight: 400; }
  .badge { display: inline-flex; align-items: center; font-family: var(--f-mono); font-size: 10px; letter-spacing: 0.06em; text-transform: uppercase; padding: 5px 11px; border-radius: 999px; }
  .badge-brouillon { background: rgba(11,13,14,0.08); color: var(--ink-62); }
  .badge-envoyee { background: rgba(10,90,112,0.12); color: var(--accent); }
  .badge-payee { background: rgba(43,138,62,0.12); color: #2b8a3e; }
  .badge-annulee { background: rgba(176,58,46,0.1); color: var(--error); }
</style>
</head>
<body class="suivi-body">
  <div class="suivi-card">
    <span class="suivi-logo">MISSAL STUDIO</span>
    <?php if ($project) { ?>
      <div class="suivi-head">
        <div class="progress-ring-wrap">
          <svg width="84" height="84" viewBox="0 0 84 84">
            <circle cx="42" cy="42" r="36" fill="none" stroke="rgba(11,13,14,0.1)" stroke-width="8"></circle>
            <circle cx="42" cy="42" r="36" fill="none" stroke="#0a5a70" stroke-width="8"
              stroke-dasharray="<?php echo $circumference; ?>" stroke-dashoffset="<?php echo $offset; ?>" stroke-linecap="round"></circle>
          </svg>
          <div class="progress-ring-value"><?php echo $progress; ?>%</div>
        </div>
        <div>
          <h1 style="font-size:19px;margin:0 0 4px;"><?php echo htmlspecialchars($project['title']); ?></h1>
          <p style="font-size:13px;color:var(--ink-62);margin:0;"><?php echo htmlspecialchars($project['client_name']); ?><?php echo $project['project_type'] ? ' — ' . htmlspecialchars($project['project_type']) : ''; ?></p>
          <span class="badge badge-<?php echo $project['status'] === 'termine' ? 'payee' : ($project['status'] === 'annule' ? 'annulee' : ($project['status'] === 'en_cours' ? 'envoyee' : 'brouillon')); ?>" style="margin-top:6px;display:inline-block;"><?php echo $statusLabels[$project['status']] ?? $project['status']; ?></span>
        </div>
      </div>
      <?php if ($steps) { ?>
        <div>
          <?php foreach ($steps as $s) { ?>
            <div class="suivi-step">
              <span class="suivi-step-icon" style="background:<?php echo $s['done'] ? '#2b8a3e' : 'rgba(11,13,14,0.2)'; ?>;"><?php echo $s['done'] ? '✓' : ''; ?></span>
              <div>
                <div style="font-size:14px;<?php echo $s['done'] ? '' : 'color:var(--ink-62);'; ?>"><?php echo htmlspecialchars($s['title']); ?></div>
                <?php if ($s['description']) { ?><div style="font-size:12px;color:var(--ink-45);"><?php echo htmlspecialchars($s['description']); ?></div><?php } ?>
              </div>
            </div>
          <?php } ?>
        </div>
      <?php } else { ?>
        <p style="color:var(--ink-45);font-size:13px;">Aucune étape définie pour l'instant.</p>
      <?php } ?>
    <?php } else { ?>
      <h1 style="font-size:19px;margin:0 0 6px;">Projet introuvable</h1>
      <p style="font-size:13px;color:var(--ink-62);margin:0;">Ce lien de suivi n'est pas valide.</p>
    <?php } ?>
  </div>
</body>
</html>
