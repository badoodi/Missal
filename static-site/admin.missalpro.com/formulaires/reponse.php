<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM mf_form_responses WHERE id = ?');
$stmt->execute([$id]);
$response = $stmt->fetch();
if (!$response) { http_response_code(404); die('Réponse introuvable.'); }

$formStmt = db()->prepare('SELECT * FROM mf_forms WHERE id = ?');
$formStmt->execute([$response['form_id']]);
$form = $formStmt->fetch();

$answersStmt = db()->prepare(
    'SELECT a.answer_text, q.question_text, q.position
     FROM mf_form_response_answers a
     JOIN mf_form_questions q ON q.id = a.question_id
     WHERE a.response_id = ?
     ORDER BY q.position ASC'
);
$answersStmt->execute([$id]);
$answers = $answersStmt->fetchAll();

$pageTitle = 'Réponse — ' . $form['title'];
$activeNav = 'formulaires';
include __DIR__ . '/../includes/layout-head.php';
?>

<div class="admin-card">
  <div style="margin-bottom:18px;">
    <a href="/formulaires/voir.php?id=<?php echo (int) $form['id']; ?>" style="font-size:13px;color:var(--ink-62);">&larr; Retour au formulaire</a>
  </div>
  <h2 style="margin:0 0 6px;font-size:22px;"><?php echo htmlspecialchars($form['title']); ?></h2>
  <p style="color:var(--ink-62);font-size:13px;margin:0 0 22px;">
    Reçue le <?php echo date('d/m/Y à H:i', strtotime($response['submitted_at'])); ?>
    <?php if ($response['respondent_name']) { ?> — <?php echo htmlspecialchars($response['respondent_name']); ?><?php } ?>
    <?php if ($response['respondent_email']) { ?> (<?php echo htmlspecialchars($response['respondent_email']); ?>)<?php } ?>
  </p>

  <?php foreach ($answers as $a) { ?>
    <div style="padding:14px 0;border-bottom:1px solid rgba(11,13,14,0.07);">
      <div style="font-size:13px;color:var(--ink-62);margin-bottom:4px;"><?php echo htmlspecialchars($a['question_text']); ?></div>
      <div style="font-size:15px;white-space:pre-wrap;"><?php echo htmlspecialchars($a['answer_text'] !== null && $a['answer_text'] !== '' ? $a['answer_text'] : '—'); ?></div>
    </div>
  <?php } ?>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
