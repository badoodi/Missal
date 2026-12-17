<?php
require_once __DIR__ . '/includes/db.php';

$code = $_GET['code'] ?? ($_POST['code'] ?? '');
$form = null;
$questions = [];
if ($code !== '') {
  $stmt = db()->prepare('SELECT * FROM mf_forms WHERE share_code = ? LIMIT 1');
  $stmt->execute([$code]);
  $form = $stmt->fetch();
  if ($form) {
    $qStmt = db()->prepare('SELECT * FROM mf_form_questions WHERE form_id = ? ORDER BY position ASC');
    $qStmt->execute([$form['id']]);
    $questions = $qStmt->fetchAll();
  }
}

$submitted = false;
$error = '';

if ($form && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $respondentName = trim($_POST['respondent_name'] ?? '');
  $respondentEmail = trim($_POST['respondent_email'] ?? '');
  $answersPost = $_POST['answers'] ?? [];

  $hasAnyAnswer = false;
  foreach ($questions as $q) {
    $val = $answersPost[$q['id']] ?? '';
    if (is_array($val) ? $val : trim((string) $val) !== '') { $hasAnyAnswer = true; }
  }

  if (!$hasAnyAnswer) {
    $error = 'Merci de répondre à au moins une question avant d\'envoyer.';
  } else {
    $pdo = db();
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO mf_form_responses (form_id, respondent_name, respondent_email) VALUES (?, ?, ?)');
    $stmt->execute([$form['id'], $respondentName ?: null, $respondentEmail ?: null]);
    $responseId = (int) $pdo->lastInsertId();

    $ansStmt = $pdo->prepare('INSERT INTO mf_form_response_answers (response_id, question_id, answer_text) VALUES (?, ?, ?)');
    foreach ($questions as $q) {
      $val = $answersPost[$q['id']] ?? '';
      $text = is_array($val) ? implode(', ', array_map('trim', $val)) : trim((string) $val);
      $ansStmt->execute([$responseId, $q['id'], $text !== '' ? $text : null]);
    }
    $pdo->commit();
    $submitted = true;
  }
}

$typeLabels = [
  'texte_court' => 'Texte court',
  'texte_long' => 'Texte long',
  'choix_unique' => 'Choix unique',
  'choix_multiple' => 'Choix multiple',
  'oui_non' => 'Oui / Non',
  'nombre' => 'Nombre',
  'date' => 'Date',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $form ? htmlspecialchars($form['title']) : 'Formulaire'; ?> — Missal Studio</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@200;300;400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Saira+Semi+Condensed:wght@100;200;300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
<style>
  body.form-body { min-height: 100vh; padding: 40px 20px; display: flex; justify-content: center; }
  .form-card { width: 100%; max-width: 620px; background: #fff; border-radius: 16px; padding: 40px 36px; align-self: flex-start; }
  .form-logo { font-family: var(--f-saira); font-size: 16px; letter-spacing: 0.08em; display: block; margin-bottom: 22px; opacity: 0.6; }
  .form-q { padding: 18px 0; border-bottom: 1px solid rgba(11,13,14,0.08); }
  .form-q:last-of-type { border-bottom: none; }
  .form-q label.form-q-label { display: block; font-size: 15px; margin-bottom: 10px; }
  .form-q .req { color: var(--error); }
  .form-input, .form-textarea { width: 100%; padding: 11px 13px; border: 1px solid rgba(11,13,14,0.16); border-radius: 8px; font-family: var(--f-archivo); font-size: 14px; background: #fff; }
  .form-textarea { min-height: 90px; resize: vertical; }
  .form-choice-row { display: flex; align-items: center; gap: 8px; padding: 5px 0; font-size: 14px; }
  .form-field-wrap { display: none; }
  .form-field-wrap.is-visible { display: block; }
  .form-submit-row { margin-top: 26px; }
  .form-btn { font-family: var(--f-mono); font-size: 12px; letter-spacing: 0.06em; text-transform: uppercase; background: #0a5a70; color: #fff; border: none; border-radius: 999px; padding: 13px 28px; cursor: pointer; }
  .form-error { background: rgba(176,58,46,0.08); color: var(--error); border-radius: 8px; padding: 12px 14px; font-size: 13px; margin-bottom: 18px; }
  .form-meta-field { margin-bottom: 16px; }
</style>
</head>
<body class="form-body">
  <div class="form-card">
    <span class="form-logo">MISSAL STUDIO</span>

    <?php if (!$form) { ?>
      <h1 style="font-size:19px;margin:0 0 6px;">Formulaire introuvable</h1>
      <p style="font-size:13px;color:var(--ink-62);margin:0;">Ce lien n'est pas valide.</p>

    <?php } elseif ($submitted) { ?>
      <h1 style="font-size:19px;margin:0 0 6px;">Merci !</h1>
      <p style="font-size:13px;color:var(--ink-62);margin:0;">Ta réponse a bien été envoyée.</p>

    <?php } else { ?>
      <h1 style="font-size:19px;margin:0 0 6px;"><?php echo htmlspecialchars($form['title']); ?></h1>
      <?php if ($form['description']) { ?><p style="font-size:13px;color:var(--ink-62);margin:0 0 24px;"><?php echo nl2br(htmlspecialchars($form['description'])); ?></p><?php } ?>

      <?php if ($error) { ?><div class="form-error"><?php echo htmlspecialchars($error); ?></div><?php } ?>

      <form method="post" id="public-form">
        <input type="hidden" name="code" value="<?php echo htmlspecialchars($code); ?>">

        <div class="form-meta-field">
          <label class="form-q-label">Ton nom</label>
          <input type="text" name="respondent_name" class="form-input" value="<?php echo htmlspecialchars($_POST['respondent_name'] ?? ''); ?>">
        </div>
        <div class="form-meta-field">
          <label class="form-q-label">Ton email</label>
          <input type="email" name="respondent_email" class="form-input" value="<?php echo htmlspecialchars($_POST['respondent_email'] ?? ''); ?>">
        </div>

        <?php foreach ($questions as $q) {
          $qid = (int) $q['id'];
          $options = $q['options'] ? array_filter(array_map('trim', explode("\n", $q['options']))) : [];
          $hasDep = !empty($q['show_if_question_id']);
        ?>
          <div class="form-field-wrap<?php echo $hasDep ? '' : ' is-visible'; ?>" data-field data-qid="<?php echo $qid; ?>" data-depends-id="<?php echo $hasDep ? (int) $q['show_if_question_id'] : ''; ?>" data-depends-value="<?php echo htmlspecialchars($q['show_if_value'] ?? ''); ?>" data-required="<?php echo $q['required'] ? '1' : '0'; ?>">
            <div class="form-q">
              <label class="form-q-label"><?php echo htmlspecialchars($q['question_text']); ?><?php echo $q['required'] ? ' <span class="req">*</span>' : ''; ?></label>

              <?php if ($q['type'] === 'texte_long') { ?>
                <textarea class="form-textarea" name="answers[<?php echo $qid; ?>]" data-input></textarea>
              <?php } elseif ($q['type'] === 'choix_unique') { ?>
                <?php foreach ($options as $opt) { ?>
                  <div class="form-choice-row"><input type="radio" name="answers[<?php echo $qid; ?>]" value="<?php echo htmlspecialchars($opt); ?>" data-input> <label><?php echo htmlspecialchars($opt); ?></label></div>
                <?php } ?>
              <?php } elseif ($q['type'] === 'choix_multiple') { ?>
                <?php foreach ($options as $opt) { ?>
                  <div class="form-choice-row"><input type="checkbox" name="answers[<?php echo $qid; ?>][]" value="<?php echo htmlspecialchars($opt); ?>" data-input> <label><?php echo htmlspecialchars($opt); ?></label></div>
                <?php } ?>
              <?php } elseif ($q['type'] === 'oui_non') { ?>
                <div class="form-choice-row"><input type="radio" name="answers[<?php echo $qid; ?>]" value="Oui" data-input> <label>Oui</label></div>
                <div class="form-choice-row"><input type="radio" name="answers[<?php echo $qid; ?>]" value="Non" data-input> <label>Non</label></div>
              <?php } elseif ($q['type'] === 'nombre') { ?>
                <input type="number" class="form-input" name="answers[<?php echo $qid; ?>]" data-input>
              <?php } elseif ($q['type'] === 'date') { ?>
                <input type="date" class="form-input" name="answers[<?php echo $qid; ?>]" data-input>
              <?php } else { ?>
                <input type="text" class="form-input" name="answers[<?php echo $qid; ?>]" data-input>
              <?php } ?>
            </div>
          </div>
        <?php } ?>

        <div class="form-submit-row">
          <button type="submit" class="form-btn">Envoyer</button>
        </div>
      </form>

      <script>
      (function () {
        var form = document.getElementById('public-form');
        if (!form) return;
        var fields = Array.prototype.slice.call(form.querySelectorAll('[data-field]'));

        function valuesFor(qid) {
          var inputs = form.querySelectorAll('[name="answers[' + qid + ']"], [name="answers[' + qid + '][]"]');
          var vals = [];
          inputs.forEach(function (el) {
            if (el.type === 'radio' || el.type === 'checkbox') {
              if (el.checked) vals.push(el.value.trim());
            } else if (el.value.trim() !== '') {
              vals.push(el.value.trim());
            }
          });
          return vals;
        }

        function update() {
          fields.forEach(function (field) {
            var dependsId = field.getAttribute('data-depends-id');
            if (!dependsId) { field.classList.add('is-visible'); return; }
            var expected = field.getAttribute('data-depends-value') || '';
            var visible = valuesFor(dependsId).indexOf(expected) !== -1;
            field.classList.toggle('is-visible', visible);
            var reqInputs = field.querySelectorAll('[data-input]');
            reqInputs.forEach(function (el) {
              if (!visible) { el.removeAttribute('required'); }
              else if (field.getAttribute('data-required') === '1' && el.type !== 'checkbox') { el.setAttribute('required', 'required'); }
            });
          });
        }

        form.addEventListener('input', update);
        form.addEventListener('change', update);
        update();
      })();
      </script>
    <?php } ?>
  </div>
</body>
</html>
