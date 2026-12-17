<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM forms WHERE id = ?');
$stmt->execute([$id]);
$form = $stmt->fetch();
if (!$form) { http_response_code(404); die('Formulaire introuvable.'); }

$questionsStmt = db()->prepare('SELECT * FROM form_questions WHERE form_id = ? ORDER BY position ASC');
$questionsStmt->execute([$id]);
$questions = $questionsStmt->fetchAll();

$responsesStmt = db()->prepare('SELECT * FROM form_responses WHERE form_id = ? ORDER BY submitted_at DESC');
$responsesStmt->execute([$id]);
$responses = $responsesStmt->fetchAll();

$shareUrl = site_base_url() . '/formulaire.php?code=' . urlencode($form['share_code']);

$pageTitle = $form['title'];
$activeNav = 'formulaires';
include __DIR__ . '/../includes/layout-head.php';
?>

<div class="admin-card">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;margin-bottom:22px;">
    <div>
      <h2 style="margin:0 0 6px;font-size:22px;"><?php echo htmlspecialchars($form['title']); ?></h2>
      <?php if ($form['description']) { ?><p style="color:var(--ink-62);font-size:14px;margin:0;"><?php echo htmlspecialchars($form['description']); ?></p><?php } ?>
    </div>
    <a href="/admin/formulaires/modifier.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Modifier</a>
  </div>

  <div style="margin-bottom:22px;">
    <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:8px;">Lien à partager (sans connexion)</div>
    <div class="admin-share-link">
      <input type="text" readonly value="<?php echo htmlspecialchars($shareUrl); ?>" onclick="this.select();">
      <button type="button" class="btn-admin btn-admin-ghost btn-admin-sm" onclick="navigator.clipboard.writeText(this.previousElementSibling.value); this.textContent='Copié !';">Copier</button>
    </div>
  </div>

  <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:8px;">Questions (<?php echo count($questions); ?>)</div>
  <?php foreach ($questions as $q) { ?>
    <div style="padding:8px 0;border-bottom:1px solid rgba(11,13,14,0.07);font-size:14px;">
      <?php echo htmlspecialchars($q['question_text']); ?>
      <span style="color:var(--ink-45);font-size:12px;"> — <?php echo FORM_QUESTION_TYPE_LABELS[$q['type']] ?? $q['type']; ?><?php echo $q['required'] ? '' : ', optionnelle'; ?></span>
    </div>
  <?php } ?>
</div>

<div class="admin-card">
  <h2 class="admin-card-title" style="margin-bottom:14px;">Réponses reçues (<?php echo count($responses); ?>)</h2>
  <?php if (!$responses) { ?>
    <div class="admin-empty">Aucune réponse pour l'instant.</div>
  <?php } else { ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Date</th><th>Nom</th><th>Email</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($responses as $r) { ?>
            <tr>
              <td><?php echo date('d/m/Y H:i', strtotime($r['submitted_at'])); ?></td>
              <td><?php echo htmlspecialchars($r['respondent_name'] ?? '—'); ?></td>
              <td><?php echo htmlspecialchars($r['respondent_email'] ?? '—'); ?></td>
              <td style="text-align:right;"><a href="/admin/formulaires/reponse.php?id=<?php echo $r['id']; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Voir</a></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<form method="post" action="/admin/formulaires/supprimer.php" data-confirm="Supprimer définitivement ce formulaire et ses réponses ?" style="margin-top:14px;">
  <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
  <input type="hidden" name="id" value="<?php echo $id; ?>">
  <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Supprimer ce formulaire</button>
</form>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
