<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/forms.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM forms WHERE id = ?');
$stmt->execute([$id]);
$form = $stmt->fetch();
if (!$form) { http_response_code(404); die('Formulaire introuvable.'); }

$questionsStmt = $pdo->prepare('SELECT * FROM form_questions WHERE form_id = ? ORDER BY position ASC');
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
    $upd = $pdo->prepare('UPDATE forms SET title=?, description=? WHERE id=?');
    $upd->execute([$values['title'], $values['description'] ?: null, $id]);
    save_form_questions($pdo, $id, $questions);
    $pdo->commit();
    header('Location: /admin/formulaires/voir.php?id=' . $id);
    exit;
  }
}

$pageTitle = 'Modifier le formulaire';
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
      <input type="text" name="title" required value="<?php echo htmlspecialchars($values['title']); ?>">
    </div>
    <div class="admin-field">
      <label>Description (optionnel)</label>
      <textarea name="description"><?php echo htmlspecialchars($values['description'] ?? ''); ?></textarea>
    </div>

    <div class="admin-field">
      <label>Questions</label>
      <div data-questions>
        <div data-questions-rows>
          <?php foreach ($existingQuestions as $qi => $q) { ?>
            <?php $isChoice = in_array($q['type'], ['choix_unique', 'choix_multiple'], true); ?>
            <div class="admin-question-item" data-question-row>
              <span class="admin-question-number" data-question-number></span>
              <div class="admin-question-item-body">
                <input type="text" name="questions[<?php echo $qi; ?>][text]" value="<?php echo htmlspecialchars($q['question_text']); ?>" required>
                <select name="questions[<?php echo $qi; ?>][type]" data-question-type>
                  <?php foreach (FORM_QUESTION_TYPE_LABELS as $val => $label) { ?>
                    <option value="<?php echo $val; ?>" <?php echo $q['type'] === $val ? 'selected' : ''; ?>><?php echo $label; ?></option>
                  <?php } ?>
                </select>
                <div class="admin-question-options-wrap" data-options-wrap style="<?php echo $isChoice ? 'display:block;' : ''; ?>">
                  <textarea name="questions[<?php echo $qi; ?>][options]" placeholder="Une option par ligne" rows="3"><?php echo htmlspecialchars($q['options'] ?? ''); ?></textarea>
                </div>
                <label style="display:flex;align-items:center;gap:6px;font-size:12px;">
                  <input type="checkbox" name="questions[<?php echo $qi; ?>][required]" value="1" style="width:auto;" <?php echo $q['required'] ? 'checked' : ''; ?>> Réponse obligatoire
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
      <a href="/admin/formulaires/voir.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost">Annuler</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
