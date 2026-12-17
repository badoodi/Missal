<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/forms.php';
require_login();

$error = '';
$values = ['title' => '', 'description' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $values['title'] = trim($_POST['title'] ?? '');
  $values['description'] = trim($_POST['description'] ?? '');
  $questions = parse_questions_from_post($_POST);

  if ($values['title'] === '') {
    $error = 'Le titre du formulaire est requis.';
  } elseif (!$questions) {
    $error = 'Ajoute au moins une question.';
  } else {
    $pdo = db();
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO forms (title, description, share_code, created_by) VALUES (?, ?, ?, ?)');
    $stmt->execute([$values['title'], $values['description'] ?: null, generate_share_code(), current_user()['id']]);
    $formId = (int) $pdo->lastInsertId();
    save_form_questions($pdo, $formId, $questions);
    $pdo->commit();
    header('Location: /admin/formulaires/voir.php?id=' . $formId);
    exit;
  }
}

$pageTitle = 'Nouveau formulaire';
$activeNav = 'formulaires';
include __DIR__ . '/../includes/layout-head.php';
?>

<script>window.ADMIN_QUESTION_TYPES = <?php echo json_encode(FORM_QUESTION_TYPE_LABELS, JSON_UNESCAPED_UNICODE); ?>;</script>

<div class="admin-card" style="max-width:720px;">
  <?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
  <form method="post" novalidate>
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

    <div class="admin-field">
      <label>Titre du formulaire *</label>
      <input type="text" name="title" required placeholder="Ex. Brief de projet — Identité visuelle" value="<?php echo htmlspecialchars($values['title']); ?>">
    </div>
    <div class="admin-field">
      <label>Description (optionnel)</label>
      <textarea name="description" placeholder="Quelques mots pour présenter le formulaire à ton client."><?php echo htmlspecialchars($values['description']); ?></textarea>
    </div>

    <div class="admin-field">
      <label>Questions</label>
      <div data-questions>
        <div data-questions-rows></div>
        <button type="button" class="admin-add-row" data-questions-add>+ Ajouter une question</button>
      </div>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn-admin btn-admin-primary">Créer le formulaire</button>
      <a href="/admin/formulaires/" class="btn-admin btn-admin-ghost">Annuler</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
