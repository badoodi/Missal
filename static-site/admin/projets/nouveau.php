<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/projects.php';
require_login();

$clients = db()->query('SELECT id, name FROM clients ORDER BY name ASC')->fetchAll();
$error = '';

$values = [
  'title' => '', 'client_id' => $_GET['client_id'] ?? '', 'project_type' => '', 'status' => 'a_faire',
  'currency' => DEFAULT_CURRENCY, 'initial_amount' => '', 'discount_type' => 'none', 'discount_value' => 0, 'notes' => '',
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
    $pdo = db();
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO projects (title, client_id, project_type, status, currency, initial_amount, discount_type, discount_value, final_amount, notes, share_code, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
      $values['title'], $values['client_id'], $values['project_type'] ?: null, $values['status'],
      $values['currency'], $values['initial_amount'], $values['discount_type'], $values['discount_value'], $finalAmount,
      $values['notes'] ?: null, generate_share_code(), current_user()['id'],
    ]);
    $projectId = (int) $pdo->lastInsertId();
    save_project_steps($pdo, $projectId, $steps);
    $pdo->commit();
    header('Location: /admin/projets/voir.php?id=' . $projectId);
    exit;
  }
}

$pageTitle = 'Nouveau projet';
$activeNav = 'projets';
include __DIR__ . '/../includes/layout-head.php';
?>

<div class="admin-card" style="max-width:720px;">
  <?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
  <?php if (!$clients) { ?>
    <div class="admin-empty">
      Ajoute d'abord un client avant de créer un projet.<br>
      <a href="/admin/clients/nouveau.php" class="btn-admin btn-admin-primary" style="margin-top:14px;">+ Nouveau client</a>
    </div>
  <?php } else { ?>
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
          <option value="">— Choisir —</option>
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
          <option value="none">Aucune</option>
          <option value="percent">Pourcentage (%)</option>
          <option value="fixed">Montant fixe</option>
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
        <div data-steps-rows></div>
        <button type="button" class="admin-add-row" data-steps-add>+ Ajouter une étape</button>
      </div>
    </div>

    <div class="admin-field">
      <label>Contexte &amp; notes (optionnel)</label>
      <textarea name="notes"><?php echo htmlspecialchars($values['notes']); ?></textarea>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn-admin btn-admin-primary">Créer le projet</button>
      <a href="/admin/projets/" class="btn-admin btn-admin-ghost">Annuler</a>
    </div>
  </form>
  <?php } ?>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
