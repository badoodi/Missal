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
    $stmt = $pdo->prepare('INSERT INTO mf_forms (title, description, share_code, created_by) VALUES (?, ?, ?, ?)');
    $stmt->execute([$values['title'], $values['description'] ?: null, generate_share_code(), current_user()['id']]);
    $formId = (int) $pdo->lastInsertId();
    save_form_questions($pdo, $formId, $questions);
    $pdo->commit();
    header('Location: /formulaires/voir.php?id=' . $formId);
    exit;
  }
}

$pageTitle = 'Nouveau formulaire';
$activeNav = 'formulaires';
include __DIR__ . '/../includes/layout-head.php';
?>

<script>
window.ADMIN_QUESTION_TYPES = <?php echo json_encode(FORM_QUESTION_TYPE_LABELS, JSON_UNESCAPED_UNICODE); ?>;
window.ADMIN_QUESTION_TYPE_ICONS = <?php echo json_encode(FORM_QUESTION_TYPE_ICONS, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
window.ADMIN_QUESTION_TYPE_PREVIEWS = <?php echo json_encode(FORM_QUESTION_TYPE_PREVIEWS, JSON_UNESCAPED_UNICODE); ?>;
</script>

<?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
<form method="post" novalidate>
  <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l2 2 4-4"/><rect x="3" y="3" width="18" height="18" rx="2"/></svg></span>
      <div><h2 class="admin-card-title">Informations du formulaire</h2><p class="admin-card-desc">Titre et présentation</p></div>
    </div>

    <div class="admin-field">
      <label>Titre du formulaire *</label>
      <input type="text" name="title" required placeholder="Ex. Brief de projet — Identité visuelle" value="<?php echo htmlspecialchars($values['title']); ?>">
    </div>
    <div class="admin-field">
      <label>Description (optionnel)</label>
      <textarea name="description" placeholder="Quelques mots pour présenter le formulaire à ton client."><?php echo htmlspecialchars($values['description']); ?></textarea>
    </div>
  </div>

  <div class="admin-info-callout">
    <span class="admin-info-callout-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M6 9v6"/><path d="M6 9a9 9 0 0 0 9 9"/></svg></span>
    <div>
      <h3 class="admin-info-callout-title">Questions intelligentes</h3>
      <p class="admin-info-callout-desc">Sur une question Oui / Non ou à choix, ajoute des sous-questions qui n'apparaissent que si le client donne la bonne réponse (champ « Afficher seulement si » de chaque question).</p>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h13M8 12h13M8 18h13"/><path d="M3 6h.01M3 12h.01M3 18h.01"/></svg></span>
      <div><h2 class="admin-card-title">Questions</h2><p class="admin-card-desc">Au moins une question est requise</p></div>
    </div>
    <div data-questions>
      <div data-questions-rows></div>
      <button type="button" class="admin-add-row" data-questions-add>+ Ajouter une question</button>
    </div>
  </div>

  <div class="admin-form-actions">
    <button type="submit" class="btn-admin btn-admin-primary">Créer le formulaire</button>
    <a href="/formulaires/" class="btn-admin btn-admin-ghost">Annuler</a>
  </div>
</form>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
