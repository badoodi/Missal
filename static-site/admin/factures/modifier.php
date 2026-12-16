<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/documents.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM invoices WHERE id = ?');
$stmt->execute([$id]);
$invoice = $stmt->fetch();
if (!$invoice) { http_response_code(404); die('Facture introuvable.'); }

$clients = $pdo->query('SELECT id, name FROM clients ORDER BY name ASC')->fetchAll();
$itemsStmt = $pdo->prepare('SELECT * FROM invoice_items WHERE invoice_id = ? ORDER BY position ASC');
$itemsStmt->execute([$id]);
$existingItems = $itemsStmt->fetchAll();

$error = '';
$values = [
  'client_id' => $invoice['client_id'], 'issue_date' => $invoice['issue_date'], 'due_date' => $invoice['due_date'],
  'currency' => $invoice['currency'], 'tax_rate' => $invoice['tax_rate'], 'notes' => $invoice['notes'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $values['client_id'] = $_POST['client_id'] ?? '';
  $values['issue_date'] = $_POST['issue_date'] ?? $values['issue_date'];
  $values['due_date'] = $_POST['due_date'] ?? '';
  $values['currency'] = trim($_POST['currency'] ?? DEFAULT_CURRENCY);
  $values['tax_rate'] = (float) ($_POST['tax_rate'] ?? DEFAULT_TAX_RATE);
  $values['notes'] = trim($_POST['notes'] ?? '');
  $items = parse_items_from_post($_POST);

  if (!$values['client_id']) {
    $error = 'Merci de sélectionner un client.';
  } elseif (!$items) {
    $error = 'Ajoute au moins une ligne valide.';
  } else {
    [$subtotal, $tax, $total] = compute_totals($items, $values['tax_rate']);
    $pdo->beginTransaction();
    $upd = $pdo->prepare('UPDATE invoices SET client_id=?, issue_date=?, due_date=?, currency=?, tax_rate=?, subtotal=?, tax_amount=?, total=?, notes=? WHERE id=?');
    $upd->execute([
      $values['client_id'], $values['issue_date'], $values['due_date'] ?: null,
      $values['currency'], $values['tax_rate'], $subtotal, $tax, $total, $values['notes'] ?: null, $id,
    ]);
    $pdo->prepare('DELETE FROM invoice_items WHERE invoice_id = ?')->execute([$id]);
    $itemStmt = $pdo->prepare('INSERT INTO invoice_items (invoice_id, position, description, quantity, unit_price, line_total) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($items as $i => $item) {
      $itemStmt->execute([$id, $i, $item['description'], $item['quantity'], $item['unit_price'], $item['line_total']]);
    }
    $pdo->commit();
    header('Location: /admin/factures/voir.php?id=' . $id);
    exit;
  }
}

$pageTitle = 'Modifier la facture';
$activeNav = 'factures';
include __DIR__ . '/../includes/layout-head.php';
?>

<div class="admin-card" style="max-width:780px;">
  <?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
  <form method="post" novalidate>
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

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
        <label>Devise</label>
        <input type="text" name="currency" value="<?php echo htmlspecialchars($values['currency']); ?>">
      </div>
    </div>

    <div class="admin-form-row">
      <div class="admin-field">
        <label>Date d'émission</label>
        <input type="date" name="issue_date" value="<?php echo htmlspecialchars($values['issue_date']); ?>">
      </div>
      <div class="admin-field">
        <label>Échéance</label>
        <input type="date" name="due_date" value="<?php echo htmlspecialchars($values['due_date'] ?? ''); ?>">
      </div>
    </div>

    <div class="admin-field" style="max-width:160px;">
      <label>TVA (%)</label>
      <input type="number" step="0.01" min="0" name="tax_rate" data-taxrate value="<?php echo htmlspecialchars((string) $values['tax_rate']); ?>">
    </div>

    <div class="admin-field">
      <label>Prestations</label>
      <div data-lineitems data-currency="<?php echo htmlspecialchars($values['currency']); ?>">
        <div data-lineitems-rows>
          <?php foreach ($existingItems as $idx => $it) { ?>
            <div class="admin-line-item" data-row="1">
              <input type="text" name="items[<?php echo $idx; ?>][description]" value="<?php echo htmlspecialchars($it['description']); ?>" required>
              <input type="number" step="0.01" min="0" name="items[<?php echo $idx; ?>][quantity]" value="<?php echo htmlspecialchars($it['quantity']); ?>" required>
              <input type="number" step="0.01" min="0" name="items[<?php echo $idx; ?>][unit_price]" value="<?php echo htmlspecialchars($it['unit_price']); ?>" required>
              <span data-row-total><?php echo number_format($it['line_total'], 0, ',', ' ') . ' ' . htmlspecialchars($values['currency']); ?></span>
              <button type="button" class="admin-line-remove" data-row-remove aria-label="Supprimer">&times;</button>
            </div>
          <?php } ?>
        </div>
        <button type="button" class="admin-line-add" data-lineitems-add>+ Ajouter une ligne</button>
      </div>
    </div>

    <div class="admin-totals">
      <div class="admin-totals-row"><span>Sous-total</span><span data-total-subtotal>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="admin-totals-row"><span>TVA</span><span data-total-tax>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="admin-totals-row total"><span>Total</span><span data-total-grand>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
    </div>

    <div class="admin-field" style="margin-top:18px;">
      <label>Notes</label>
      <textarea name="notes"><?php echo htmlspecialchars($values['notes'] ?? ''); ?></textarea>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn-admin btn-admin-primary">Enregistrer</button>
      <a href="/admin/factures/voir.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost">Annuler</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
