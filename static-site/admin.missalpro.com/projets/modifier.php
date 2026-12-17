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
include __DIR__ . '/../includes/layout-head.php';
?>

<div class="admin-card" style="max-width:720px;">
  <?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
  <form method="post" novalidate>
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

    <div class="admin-field">
      <label>Titre du projet *</label>
      <input type="text" name="title" required value="<?php echo htmlspecialchars($values['title']); ?>">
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
        <label>Type de projet</label>
        <select name="project_type">
          <option value="">— Aucun —</option>
          <?php foreach (PROJECT_TYPES as $t) { ?>
            <option value="<?php echo htmlspecialchars($t); ?>" <?php echo $values['project_type'] === $t ? 'selected' : ''; ?>><?php echo htmlspecialchars($t); ?></option>
          <?php } ?>
        </select>
      </div>
    </div>

    <div class="admin-field">
      <label>Statut</label>
      <select name="status">
        <?php foreach (PROJECT_STATUS_LABELS as $val => $label) { ?>
          <option value="<?php echo $val; ?>" <?php echo $values['status'] === $val ? 'selected' : ''; ?>><?php echo $label; ?></option>
        <?php } ?>
      </select>
    </div>

    <div class="admin-form-row">
      <div class="admin-field">
        <label>Devise</label>
        <input type="text" name="currency" value="<?php echo htmlspecialchars($values['currency']); ?>">
      </div>
      <div class="admin-field">
        <label>Montant initial</label>
        <input type="number" step="0.01" min="0" name="initial_amount" value="<?php echo htmlspecialchars((string) $values['initial_amount']); ?>">
      </div>
    </div>

    <div class="admin-form-row">
      <div class="admin-field">
        <label>Remise</label>
        <select name="discount_type">
          <option value="none" <?php echo $values['discount_type'] === 'none' ? 'selected' : ''; ?>>Aucune</option>
          <option value="percent" <?php echo $values['discount_type'] === 'percent' ? 'selected' : ''; ?>>Pourcentage (%)</option>
          <option value="fixed" <?php echo $values['discount_type'] === 'fixed' ? 'selected' : ''; ?>>Montant fixe</option>
        </select>
      </div>
      <div class="admin-field">
        <label>Valeur de la remise</label>
        <input type="number" step="0.01" min="0" name="discount_value" value="<?php echo htmlspecialchars((string) $values['discount_value']); ?>">
      </div>
    </div>

    <div class="admin-field">
      <label>Étapes du projet</label>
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

    <div class="admin-field">
      <label>Contexte &amp; notes</label>
      <textarea name="notes"><?php echo htmlspecialchars($values['notes'] ?? ''); ?></textarea>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn-admin btn-admin-primary">Enregistrer</button>
      <a href="/projets/voir.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost">Annuler</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
