<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/projects.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM mf_projects WHERE id = ?');
$stmt->execute([$id]);
$project = $stmt->fetch();
if (!$project) { http_response_code(404); die('Projet introuvable.'); }

$clients = $pdo->query('SELECT id, name FROM mf_clients ORDER BY name ASC')->fetchAll();
$stepsStmt = $pdo->prepare('SELECT * FROM mf_project_steps WHERE project_id = ? ORDER BY position ASC');
$stepsStmt->execute([$id]);
$existingSteps = $stepsStmt->fetchAll();

$error = '';
$values = [
  'title' => $project['title'], 'client_id' => $project['client_id'], 'project_type' => $project['project_type'],
  'status' => $project['status'], 'currency' => $project['currency'], 'initial_amount' => $project['initial_amount'],
  'discount_type' => $project['discount_type'], 'discount_value' => $project['discount_value'], 'notes' => $project['notes'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $values['title'] = trim($_POST['title'] ?? '');
  $values['client_id'] = $_POST['client_id'] ?? '';
  $values['project_type'] = trim($_POST['project_type'] ?? '');
  $values['status'] = in_array($_POST['status'] ?? '', array_keys(PROJECT_STATUS_LABELS), true) ? $_POST['status'] : 'a_faire';
  $values['currency'] = trim($_POST['currency'] ?? DEFAULT_CURRENCY);
  $values['initial_amount'] = (float) ($_POST['initial_amount'] ?? 0);
  $values['discount_type'] = in_array($_POST['discount_type'] ?? 'none', ['none', 'percent', 'fixed'], true) ? $_POST['discount_type'] : 'none';
  $values['discount_value'] = (float) ($_POST['discount_value'] ?? 0);
  $values['notes'] = trim($_POST['notes'] ?? '');
  $steps = parse_steps_from_post($_POST);

  if ($values['title'] === '' || !$values['client_id']) {
    $error = 'Le titre et le client sont requis.';
  } else {
    [$discountAmount, $finalAmount] = compute_discounted_amount($values['initial_amount'], $values['discount_type'], $values['discount_value']);
    $pdo->beginTransaction();
    $upd = $pdo->prepare('UPDATE mf_projects SET title=?, client_id=?, project_type=?, status=?, currency=?, initial_amount=?, discount_type=?, discount_value=?, final_amount=?, notes=? WHERE id=?');
    $upd->execute([
      $values['title'], $values['client_id'], $values['project_type'] ?: null, $values['status'],
      $values['currency'], $values['initial_amount'], $values['discount_type'], $values['discount_value'], $finalAmount,
      $values['notes'] ?: null, $id,
    ]);
    save_project_steps($pdo, $id, $steps);
    $pdo->commit();
    header('Location: /projets/voir.php?id=' . $id);
    exit;
  }
}

$pageTitle = 'Modifier le projet';
$activeNav = 'projets';
$predefinedTypes = array_diff(PROJECT_TYPES, ['Autre']);
$isCustomType = $values['project_type'] !== '' && !in_array($values['project_type'], $predefinedTypes, true);
$currencies = ['FCFA', 'USD', 'EUR'];
include __DIR__ . '/../includes/layout-head.php';
?>

<?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
<form method="post" novalidate>
  <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></span>
      <div><h2 class="admin-card-title">Titre &amp; Type</h2><p class="admin-card-desc">L'essentiel pour démarrer</p></div>
    </div>

    <div class="admin-field">
      <label>Titre du projet *</label>
      <input type="text" name="title" required value="<?php echo htmlspecialchars($values['title']); ?>">
    </div>

    <div class="admin-field">
      <label>Type de projet</label>
      <div class="admin-choice-group" data-choice-group>
        <?php foreach ($predefinedTypes as $t) { ?>
          <button type="button" class="admin-choice-btn <?php echo !$isCustomType && $values['project_type'] === $t ? 'active' : ''; ?>" data-choice-value="<?php echo htmlspecialchars($t); ?>"><?php echo htmlspecialchars($t); ?></button>
        <?php } ?>
        <button type="button" class="admin-choice-btn admin-choice-btn-dashed <?php echo $isCustomType ? 'active' : ''; ?>" data-choice-custom>+ Autre</button>
      </div>
      <input type="text" class="admin-choice-custom" data-choice-custom-input placeholder="Préciser le type de projet" value="<?php echo $isCustomType ? htmlspecialchars($values['project_type']) : ''; ?>" <?php echo $isCustomType ? '' : 'hidden'; ?>>
      <input type="hidden" name="project_type" data-choice-hidden value="<?php echo htmlspecialchars($values['project_type']); ?>">
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
      <div><h2 class="admin-card-title">Client &amp; Statut</h2><p class="admin-card-desc">Qui, et où en est le projet</p></div>
    </div>

    <div class="admin-form-row">
      <div class="admin-field">
        <label>Client *</label>
        <select name="client_id" required>
          <?php foreach ($clients as $c) { ?>
            <option value="<?php echo $c['id']; ?>" <?php echo (string) $values['client_id'] === (string) $c['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['name']); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="admin-field">
        <label>Statut</label>
        <select name="status">
          <?php foreach (PROJECT_STATUS_LABELS as $val => $label) { ?>
            <option value="<?php echo $val; ?>" <?php echo $values['status'] === $val ? 'selected' : ''; ?>><?php echo $label; ?></option>
          <?php } ?>
        </select>
      </div>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span>
      <div><h2 class="admin-card-title">Tarification</h2><p class="admin-card-desc">Montant et réduction éventuelle</p></div>
    </div>

    <div class="admin-field">
      <label>Devise du projet</label>
      <div class="admin-choice-group" data-choice-group>
        <?php foreach ($currencies as $cur) { ?>
          <button type="button" class="admin-choice-btn <?php echo $values['currency'] === $cur ? 'active' : ''; ?>" data-choice-value="<?php echo htmlspecialchars($cur); ?>"><?php echo htmlspecialchars($cur); ?></button>
        <?php } ?>
      </div>
      <input type="hidden" name="currency" data-choice-hidden value="<?php echo htmlspecialchars($values['currency']); ?>">
    </div>

    <div class="admin-field">
      <label>Montant initial</label>
      <input type="number" step="0.01" min="0" name="initial_amount" data-project-initial value="<?php echo htmlspecialchars((string) $values['initial_amount']); ?>">
    </div>

    <div class="admin-subpanel">
      <label class="admin-switch" style="margin-bottom:14px;">
        <input type="checkbox" data-discount-toggle <?php echo $values['discount_type'] !== 'none' ? 'checked' : ''; ?>>
        <span class="admin-switch-track"></span>
        Appliquer une remise / réduction
      </label>
      <div class="admin-row-inline" data-project-discount-fields style="<?php echo $values['discount_type'] === 'none' ? 'display:none;' : ''; ?>">
        <div class="admin-field">
          <label>Type de remise</label>
          <select data-project-discount-choice>
            <option value="percent" <?php echo $values['discount_type'] === 'percent' ? 'selected' : ''; ?>>Pourcentage (%)</option>
            <option value="fixed" <?php echo $values['discount_type'] === 'fixed' ? 'selected' : ''; ?>>Montant fixe</option>
          </select>
        </div>
        <div class="admin-field">
          <label>Valeur de la remise</label>
          <input type="number" step="0.01" min="0" name="discount_value" data-project-discount-value value="<?php echo htmlspecialchars((string) $values['discount_value']); ?>">
        </div>
      </div>
      <input type="hidden" name="discount_type" data-project-discount-type value="<?php echo htmlspecialchars($values['discount_type']); ?>">
    </div>

    <div class="admin-total-box">
      <div class="row"><span>Montant initial</span><span data-project-total-initial>0 FCFA</span></div>
      <div class="row final"><span>Prix final</span><span data-project-total-final>0 FCFA</span></div>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 13h6M9 17h6"/></svg></span>
      <div><h2 class="admin-card-title">Contexte &amp; Notes</h2><p class="admin-card-desc">Optionnel</p></div>
    </div>
    <div class="admin-field">
      <textarea name="notes" placeholder="Brief du client, contraintes, palette souhaitée…"><?php echo htmlspecialchars($values['notes'] ?? ''); ?></textarea>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/></svg></span>
      <div><h2 class="admin-card-title">Étapes du projet</h2><p class="admin-card-desc">Vous les définissez — c'est ce que le client suivra (en lecture seule)</p></div>
    </div>
    <div data-steps>
      <div data-steps-rows>
        <?php foreach ($existingSteps as $si => $s) { ?>
          <div class="admin-step-item" data-step-row>
            <span class="admin-step-number" data-step-number></span>
            <div class="admin-step-item-body">
              <input type="text" name="steps[<?php echo $si; ?>][title]" value="<?php echo htmlspecialchars($s['title']); ?>" required>
              <input type="text" name="steps[<?php echo $si; ?>][description]" value="<?php echo htmlspecialchars($s['description'] ?? ''); ?>" placeholder="Description (optionnel)">
              <label class="admin-step-done-toggle"><input type="checkbox" name="steps[<?php echo $si; ?>][done]" value="1" style="width:auto;" <?php echo $s['done'] ? 'checked' : ''; ?>> Étape terminée</label>
            </div>
            <div class="admin-step-actions">
              <button type="button" data-step-up aria-label="Monter">&uarr;</button>
              <button type="button" data-step-down aria-label="Descendre">&darr;</button>
              <button type="button" data-step-remove aria-label="Supprimer">&times;</button>
            </div>
          </div>
        <?php } ?>
      </div>
      <button type="button" class="admin-add-row" data-steps-add>+ Ajouter une étape</button>
    </div>
  </div>

  <div class="admin-form-actions">
    <button type="submit" class="btn-admin btn-admin-primary">Enregistrer</button>
    <a href="/projets/voir.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost">Annuler</a>
  </div>
</form>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
