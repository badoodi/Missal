<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/numbering.php';
require_once __DIR__ . '/../includes/documents.php';
require_login();

$clients = db()->query('SELECT id, name FROM clients ORDER BY name ASC')->fetchAll();
$error = '';

$values = [
  'client_id' => $_GET['client_id'] ?? '',
  'subject' => '',
  'is_proforma' => false,
  'issue_date' => date('Y-m-d'),
  'due_date' => date('Y-m-d', strtotime('+15 days')),
  'currency' => DEFAULT_CURRENCY,
  'apply_tax' => true,
  'tax_rate' => DEFAULT_TAX_RATE,
  'discount_type' => 'none',
  'discount_value' => 0,
  'deposit_percent' => '',
  'notes' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $values['client_id'] = $_POST['client_id'] ?? '';
  $values['subject'] = trim($_POST['subject'] ?? '');
  $values['is_proforma'] = isset($_POST['is_proforma']);
  $values['issue_date'] = $_POST['issue_date'] ?? $values['issue_date'];
  $values['due_date'] = $_POST['due_date'] ?? '';
  $values['currency'] = trim($_POST['currency'] ?? DEFAULT_CURRENCY);
  $values['apply_tax'] = isset($_POST['apply_tax']);
  $values['tax_rate'] = (float) ($_POST['tax_rate'] ?? DEFAULT_TAX_RATE);
  $values['discount_type'] = in_array($_POST['discount_type'] ?? 'none', ['none', 'percent', 'fixed'], true) ? $_POST['discount_type'] : 'none';
  $values['discount_value'] = (float) ($_POST['discount_value'] ?? 0);
  $values['deposit_percent'] = trim($_POST['deposit_percent'] ?? '');
  $values['notes'] = trim($_POST['notes'] ?? '');
  $items = parse_items_from_post($_POST);

  if (!$values['client_id']) {
    $error = 'Merci de sélectionner un client.';
  } elseif (!$items) {
    $error = 'Ajoute au moins une ligne avec une description, une quantité et un prix.';
  } else {
    [$subtotal, $discountAmount, $tax, $total] = compute_totals($items, $values['tax_rate'], $values['apply_tax'], $values['discount_type'], $values['discount_value']);
    $number = next_document_number($values['is_proforma'] ? 'proforma' : 'facture');
    $depositPercent = $values['deposit_percent'] !== '' ? (float) $values['deposit_percent'] : null;
    $pdo = db();
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO invoices (number, client_id, subject, is_proforma, status, issue_date, due_date, currency, apply_tax, tax_rate, discount_type, discount_value, discount_amount, subtotal, tax_amount, total, deposit_percent, notes, verification_token, created_by) VALUES (?, ?, ?, ?, "brouillon", ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
      $number, $values['client_id'], $values['subject'] ?: null, $values['is_proforma'] ? 1 : 0, $values['issue_date'], $values['due_date'] ?: null,
      $values['currency'], $values['apply_tax'] ? 1 : 0, $values['tax_rate'], $values['discount_type'], $values['discount_value'],
      $discountAmount, $subtotal, $tax, $total, $depositPercent, $values['notes'] ?: null, generate_verification_token(),
      current_user()['id'],
    ]);
    $invoiceId = (int) $pdo->lastInsertId();
    $itemStmt = $pdo->prepare('INSERT INTO invoice_items (invoice_id, position, description, quantity, unit_price, line_total) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($items as $i => $item) {
      $itemStmt->execute([$invoiceId, $i, $item['description'], $item['quantity'], $item['unit_price'], $item['line_total']]);
    }
    $pdo->commit();
    header('Location: /admin/factures/voir.php?id=' . $invoiceId);
    exit;
  }
}

$pageTitle = 'Nouvelle facture';
$activeNav = 'factures';
include __DIR__ . '/../includes/layout-head.php';
?>

<div class="admin-card" style="max-width:780px;">
  <?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
  <?php if (!$clients) { ?>
    <div class="admin-empty">
      Ajoute d'abord un client avant de créer une facture.<br>
      <a href="/admin/clients/nouveau.php" class="btn-admin btn-admin-primary" style="margin-top:14px;">+ Nouveau client</a>
    </div>
  <?php } else { ?>
  <form method="post" novalidate>
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

    <label style="display:flex;align-items:center;gap:8px;font-size:14px;margin-bottom:18px;">
      <input type="checkbox" name="is_proforma" <?php echo $values['is_proforma'] ? 'checked' : ''; ?> style="width:auto;">
      Facture Proforma (document non définitif, sans valeur comptable)
    </label>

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
        <label>Devise</label>
        <input type="text" name="currency" value="<?php echo htmlspecialchars($values['currency']); ?>">
      </div>
    </div>

    <div class="admin-field">
      <label>Objet de la facture</label>
      <input type="text" name="subject" placeholder="Ex. Création d'identité visuelle complète" value="<?php echo htmlspecialchars($values['subject']); ?>">
    </div>

    <div class="admin-form-row">
      <div class="admin-field">
        <label>Date d'émission</label>
        <input type="date" name="issue_date" value="<?php echo htmlspecialchars($values['issue_date']); ?>">
      </div>
      <div class="admin-field">
        <label>Échéance</label>
        <input type="date" name="due_date" value="<?php echo htmlspecialchars($values['due_date']); ?>">
      </div>
    </div>

    <div class="admin-field">
      <label>Prestations</label>
      <div data-lineitems data-currency="<?php echo htmlspecialchars($values['currency']); ?>">
        <div data-lineitems-rows></div>
        <button type="button" class="admin-line-add" data-lineitems-add>+ Ajouter une ligne</button>
      </div>
    </div>

    <div class="admin-form-row">
      <div class="admin-field">
        <label>Remise</label>
        <select name="discount_type" data-discounttype>
          <option value="none">Aucune</option>
          <option value="percent">Pourcentage (%)</option>
          <option value="fixed">Montant fixe</option>
        </select>
      </div>
      <div class="admin-field" data-discountvalue-wrap style="display:none;">
        <label>Valeur de la remise</label>
        <input type="number" step="0.01" min="0" name="discount_value" data-discountvalue value="<?php echo htmlspecialchars((string) $values['discount_value']); ?>">
      </div>
    </div>

    <label style="display:flex;align-items:center;gap:8px;font-size:14px;margin-bottom:16px;">
      <input type="checkbox" name="apply_tax" data-applytax <?php echo $values['apply_tax'] ? 'checked' : ''; ?> style="width:auto;">
      Appliquer la TVA
    </label>
    <div class="admin-field" data-taxrate-row style="max-width:160px;">
      <label>TVA (%)</label>
      <input type="number" step="0.01" min="0" name="tax_rate" data-taxrate value="<?php echo htmlspecialchars((string) $values['tax_rate']); ?>">
    </div>

    <div class="admin-totals">
      <div class="admin-totals-row"><span>Sous-total</span><span data-total-subtotal>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="admin-totals-row" data-total-discount-row style="display:none;"><span>Remise</span><span data-total-discount>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="admin-totals-row" data-total-tax-row><span>TVA</span><span data-total-tax>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="admin-totals-row total"><span>Total</span><span data-total-grand>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
    </div>

    <div class="admin-field" style="margin-top:18px;max-width:260px;">
      <label>Acompte demandé (%, optionnel)</label>
      <input type="number" step="0.01" min="0" max="100" name="deposit_percent" value="<?php echo htmlspecialchars($values['deposit_percent']); ?>" placeholder="Ex. 50">
    </div>

    <div class="admin-field">
      <label>Notes</label>
      <textarea name="notes"><?php echo htmlspecialchars($values['notes']); ?></textarea>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn-admin btn-admin-primary">Créer la facture</button>
      <a href="/admin/factures/" class="btn-admin btn-admin-ghost">Annuler</a>
    </div>
  </form>
  <?php } ?>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
