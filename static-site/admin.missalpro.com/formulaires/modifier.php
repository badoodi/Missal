<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/forms.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM mf_forms WHERE id = ?');
$stmt->execute([$id]);
$form = $stmt->fetch();
if (!$form) { http_response_code(404); die('Formulaire introuvable.'); }

$questionsStmt = $pdo->prepare('SELECT * FROM mf_form_questions WHERE form_id = ? ORDER BY position ASC');
$questionsStmt->execute([$id]);
$existingQuestions = $questionsStmt->fetchAll();
// Résout l'id de dépendance vers le texte de la question correspondante (pour pré-remplir le champ libre).
$textById = [];
foreach ($existingQuestions as $q) $textById[$q['id']] = $q['question_text'];

$error = '';
$values = ['title' => $form['title'], 'description' => $form['description']];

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
    $pdo->beginTransaction();
    $upd = $pdo->prepare('UPDATE mf_forms SET title=?, description=? WHERE id=?');
    $upd->execute([$values['title'], $values['description'] ?: null, $id]);
    save_form_questions($pdo, $id, $questions);
    $pdo->commit();
    header('Location: /formulaires/voir.php?id=' . $id);
    exit;
  }
}

$pageTitle = 'Modifier le formulaire';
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
      <input type="text" name="title" required value="<?php echo htmlspecialchars($values['title']); ?>">
    </div>
    <div class="admin-field">
      <label>Description (optionnel)</label>
      <textarea name="description"><?php echo htmlspecialchars($values['description'] ?? ''); ?></textarea>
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
      <div data-questions-rows>
        <?php foreach ($existingQuestions as $qi => $q) { ?>
          <?php $isChoice = in_array($q['type'], ['choix_unique', 'choix_multiple'], true); ?>
          <div class="admin-question-item" data-question-row>
            <span class="admin-question-number" data-question-number></span>
            <div class="admin-question-item-body">
              <input type="text" name="questions[<?php echo $qi; ?>][text]" value="<?php echo htmlspecialchars($q['question_text']); ?>" required>

              <div class="admin-field" style="margin:0 0 12px;">
                <label>Type de réponse</label>
                <div class="admin-type-grid">
                  <?php foreach (FORM_QUESTION_TYPE_LABELS as $val => $label) { ?>
                    <button type="button" class="admin-type-btn <?php echo $q['type'] === $val ? 'active' : ''; ?>" data-type-value="<?php echo $val; ?>">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo FORM_QUESTION_TYPE_ICONS[$val]; ?></svg>
                      <span><?php echo $label; ?></span>
                    </button>
                  <?php } ?>
                </div>
                <input type="hidden" name="questions[<?php echo $qi; ?>][type]" data-question-type-hidden value="<?php echo htmlspecialchars($q['type']); ?>">
              </div>

              <div class="admin-question-options-wrap" data-options-wrap style="<?php echo $isChoice ? 'display:block;' : ''; ?>">
                <textarea name="questions[<?php echo $qi; ?>][options]" placeholder="Une option par ligne" rows="3"><?php echo htmlspecialchars($q['options'] ?? ''); ?></textarea>
              </div>

              <div class="admin-type-preview" data-question-preview>
                <span data-question-preview-icon><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo FORM_QUESTION_TYPE_ICONS[$q['type']] ?? ''; ?></svg></span>
                <span data-question-preview-text><?php echo htmlspecialchars(FORM_QUESTION_TYPE_PREVIEWS[$q['type']] ?? ''); ?></span>
              </div>

              <label class="admin-switch">
                <input type="checkbox" name="questions[<?php echo $qi; ?>][required]" value="1" <?php echo $q['required'] ? 'checked' : ''; ?>>
                <span class="admin-switch-track"></span> Réponse obligatoire
              </label>
              <div class="admin-question-conditional-wrap">
                <label style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.06em;text-transform:uppercase;color:var(--ink-45);display:block;margin-bottom:4px;">Afficher seulement si (texte exact d'une autre question)</label>
                <input type="text" name="questions[<?php echo $qi; ?>][depends_on_text]" value="<?php echo htmlspecialchars($q['show_if_question_id'] ? ($textById[$q['show_if_question_id']] ?? '') : ''); ?>" placeholder="Laisser vide = toujours affichée" style="margin-bottom:6px;">
                <input type="text" name="questions[<?php echo $qi; ?>][depends_on_value]" value="<?php echo htmlspecialchars($q['show_if_value'] ?? ''); ?>" placeholder="Valeur déclenchante (ex: Oui)">
              </div>
            </div>
            <div class="admin-question-actions">
              <button type="button" data-question-up aria-label="Monter">&uarr;</button>
              <button type="button" data-question-down aria-label="Descendre">&darr;</button>
              <button type="button" data-question-remove aria-label="Supprimer">&times;</button>
            </div>
          </div>
        <?php } ?>
      </div>
      <button type="button" class="admin-add-row" data-questions-add>+ Ajouter une question</button>
    </div>
  </div>

  <div class="admin-form-actions">
    <button type="submit" class="btn-admin btn-admin-primary">Enregistrer</button>
    <a href="/formulaires/voir.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost">Annuler</a>
  </div>
</form>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
