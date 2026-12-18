<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/documents.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM mf_invoices WHERE id = ?');
$stmt->execute([$id]);
$invoice = $stmt->fetch();
if (!$invoice) { http_response_code(404); die('Facture introuvable.'); }

$clients = $pdo->query('SELECT id, name FROM mf_clients ORDER BY name ASC')->fetchAll();
$companySettings = get_company_settings();
$itemsStmt = $pdo->prepare('SELECT * FROM mf_invoice_items WHERE invoice_id = ? ORDER BY position ASC');
$itemsStmt->execute([$id]);
$existingItems = $itemsStmt->fetchAll();

$error = '';
$values = [
  'client_id' => $invoice['client_id'], 'subject' => $invoice['subject'], 'is_proforma' => (bool) $invoice['is_proforma'],
  'issue_date' => $invoice['issue_date'], 'due_date' => $invoice['due_date'], 'delivery_date' => $invoice['delivery_date'],
  'currency' => $invoice['currency'], 'apply_tax' => (bool) $invoice['apply_tax'], 'tax_rate' => $invoice['tax_rate'],
  'discount_type' => $invoice['discount_type'], 'discount_value' => $invoice['discount_value'],
  'deposit_percent' => $invoice['deposit_percent'], 'notes' => $invoice['notes'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  try {
    update_company_branding_from_post(true);
  } catch (RuntimeException $e) {
    $error = $e->getMessage();
  }
  $companySettings = get_company_settings();
  $values['client_id'] = $_POST['client_id'] ?? '';
  $values['subject'] = trim($_POST['subject'] ?? '');
  $values['is_proforma'] = isset($_POST['is_proforma']);
  $values['issue_date'] = $_POST['issue_date'] ?? $values['issue_date'];
  $values['due_date'] = $_POST['due_date'] ?? '';
  $values['delivery_date'] = $_POST['delivery_date'] ?? '';
  $values['currency'] = trim($_POST['currency'] ?? DEFAULT_CURRENCY);
  $values['apply_tax'] = isset($_POST['apply_tax']);
  $values['tax_rate'] = (float) ($_POST['tax_rate'] ?? DEFAULT_TAX_RATE);
  $values['discount_type'] = in_array($_POST['discount_type'] ?? 'none', ['none', 'percent', 'fixed'], true) ? $_POST['discount_type'] : 'none';
  $values['discount_value'] = (float) ($_POST['discount_value'] ?? 0);
  $values['deposit_percent'] = isset($_POST['has_deposit']) ? trim($_POST['deposit_percent'] ?? '') : '';
  $values['notes'] = trim($_POST['notes'] ?? '');
  $items = parse_items_from_post($_POST);

  if ($error) {
    // Erreur de cachet/signature déjà posée plus haut.
  } elseif (!$values['client_id']) {
    $error = 'Merci de sélectionner un client.';
  } elseif (!$items) {
    $error = 'Ajoute au moins une ligne valide.';
  } else {
    [$subtotal, $discountAmount, $tax, $total] = compute_totals($items, $values['tax_rate'], $values['apply_tax'], $values['discount_type'], $values['discount_value']);
    $depositPercent = $values['deposit_percent'] !== '' ? (float) $values['deposit_percent'] : null;
    $pdo->beginTransaction();
    $upd = $pdo->prepare('UPDATE mf_invoices SET client_id=?, subject=?, is_proforma=?, issue_date=?, due_date=?, delivery_date=?, currency=?, apply_tax=?, tax_rate=?, discount_type=?, discount_value=?, discount_amount=?, subtotal=?, tax_amount=?, total=?, deposit_percent=?, notes=? WHERE id=?');
    $upd->execute([
      $values['client_id'], $values['subject'] ?: null, $values['is_proforma'] ? 1 : 0, $values['issue_date'], $values['due_date'] ?: null,
      $values['delivery_date'] ?: null, $values['currency'], $values['apply_tax'] ? 1 : 0, $values['tax_rate'], $values['discount_type'], $values['discount_value'],
      $discountAmount, $subtotal, $tax, $total, $depositPercent, $values['notes'] ?: null, $id,
    ]);
    $pdo->prepare('DELETE FROM mf_invoice_items WHERE invoice_id = ?')->execute([$id]);
    $itemStmt = $pdo->prepare('INSERT INTO mf_invoice_items (invoice_id, position, description, quantity, unit_price, line_total) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($items as $i => $item) {
      $itemStmt->execute([$id, $i, $item['description'], $item['quantity'], $item['unit_price'], $item['line_total']]);
    }
    $pdo->commit();
    header('Location: /factures/voir.php?id=' . $id);
    exit;
  }
}

$pageTitle = 'Modifier la facture';
$activeNav = 'factures';
include __DIR__ . '/../includes/layout-head.php';
?>

<?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
<form method="post" novalidate id="docForm" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 13h6M9 17h6"/></svg></span>
      <div><h2 class="admin-card-title">Type de document</h2><p class="admin-card-desc">Facture définitive ou proforma</p></div>
    </div>
    <label class="admin-switch">
      <input type="checkbox" name="is_proforma" <?php echo $values['is_proforma'] ? 'checked' : ''; ?>>
      <span class="admin-switch-track"></span>
      Facture Proforma (document non définitif, sans valeur comptable)
    </label>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
      <div><h2 class="admin-card-title">Client &amp; Objet</h2><p class="admin-card-desc">Destinataire de la facture</p></div>
    </div>

    <div class="admin-field">
      <label>Client *</label>
      <select name="client_id" required>
        <?php foreach ($clients as $c) { ?>
          <option value="<?php echo $c['id']; ?>" <?php echo (string) $values['client_id'] === (string) $c['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['name']); ?></option>
        <?php } ?>
      </select>
    </div>

    <div class="admin-field">
      <label>Objet de la facture</label>
      <input type="text" name="subject" value="<?php echo htmlspecialchars($values['subject'] ?? ''); ?>">
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
      <div><h2 class="admin-card-title">Dates &amp; Devise</h2><p class="admin-card-desc">Émission, échéance et monnaie</p></div>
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
    <div class="admin-field" style="max-width:200px;">
      <label>Devise</label>
      <input type="text" name="currency" value="<?php echo htmlspecialchars($values['currency']); ?>">
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h13M8 12h13M8 18h13"/><path d="M3 6h.01M3 12h.01M3 18h.01"/></svg></span>
      <div><h2 class="admin-card-title">Prestations</h2><p class="admin-card-desc">Le détail facturé au client</p></div>
    </div>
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

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg></span>
      <div><h2 class="admin-card-title">TVA &amp; Remise</h2><p class="admin-card-desc">Totaux calculés automatiquement</p></div>
    </div>

    <div class="admin-subpanel">
      <label class="admin-switch" style="margin-bottom:14px;">
        <input type="checkbox" data-discount-toggle <?php echo $values['discount_type'] !== 'none' ? 'checked' : ''; ?>>
        <span class="admin-switch-track"></span>
        Appliquer une remise / réduction
      </label>
      <div class="admin-row-inline" data-discount-fields style="<?php echo $values['discount_type'] === 'none' ? 'display:none;' : ''; ?>">
        <div class="admin-field">
          <label>Type de remise</label>
          <select data-discount-choice>
            <option value="percent" <?php echo $values['discount_type'] === 'percent' ? 'selected' : ''; ?>>Pourcentage (%)</option>
            <option value="fixed" <?php echo $values['discount_type'] === 'fixed' ? 'selected' : ''; ?>>Montant fixe</option>
          </select>
        </div>
        <div class="admin-field">
          <label>Valeur de la remise</label>
          <input type="number" step="0.01" min="0" name="discount_value" data-discountvalue value="<?php echo htmlspecialchars((string) $values['discount_value']); ?>">
        </div>
      </div>
      <input type="hidden" name="discount_type" data-discounttype value="<?php echo htmlspecialchars($values['discount_type']); ?>">
    </div>

    <div class="admin-subpanel">
      <div class="admin-row-inline">
        <label class="admin-switch">
          <input type="checkbox" name="apply_tax" data-applytax <?php echo $values['apply_tax'] ? 'checked' : ''; ?>>
          <span class="admin-switch-track"></span>
          Appliquer la TVA
        </label>
        <div class="admin-field" data-taxrate-row style="<?php echo $values['apply_tax'] ? '' : 'display:none;'; ?>">
          <label>TVA (%)</label>
          <input type="number" step="0.01" min="0" name="tax_rate" data-taxrate value="<?php echo htmlspecialchars((string) $values['tax_rate']); ?>">
        </div>
    </div>
    </div>

    <div class="admin-totals">
      <div class="admin-totals-row"><span>Sous-total</span><span data-total-subtotal>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="admin-totals-row" data-total-discount-row style="<?php echo $values['discount_type'] === 'none' ? 'display:none;' : ''; ?>"><span>Remise</span><span data-total-discount>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="admin-totals-row" data-total-tax-row style="<?php echo $values['apply_tax'] ? '' : 'display:none;'; ?>"><span>TVA</span><span data-total-tax>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="admin-totals-row total"><span>Total</span><span data-total-grand>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M8.5 13.5 7 22l5-3 5 3-1.5-8.5"/></svg></span>
      <div><h2 class="admin-card-title">Cachet &amp; Signature officielle</h2><p class="admin-card-desc">Ajoutez votre cachet et signez directement à la main ou à la souris. Ils seront automatiquement apposés au bas de ce document et enregistrés pour vos prochains documents.</p></div>
    </div>

    <div class="admin-subpanel">
      <label class="admin-subpanel-label">Cachet / tampon d'entreprise</label>
      <div class="admin-stamp-row">
        <?php if (!empty($companySettings['stamp_path'])) { ?>
          <img class="admin-stamp-preview" src="<?php echo htmlspecialchars(public_base_url() . $companySettings['stamp_path']); ?>" alt="Cachet actuel">
        <?php } else { ?>
          <div class="admin-stamp-placeholder"><?php echo htmlspecialchars(mb_strtoupper(mb_substr(COMPANY_NAME, 0, 1))); ?></div>
        <?php } ?>
        <label class="btn-admin btn-admin-ghost btn-admin-sm admin-upload-btn">
          Ajouter une photo
          <input type="file" name="stamp" accept="image/png,image/jpeg,image/webp" data-stamp-input>
        </label>
        <span class="admin-stamp-filename" data-stamp-filename></span>
      </div>
      <p class="admin-stamp-hint">Format PNG transparent recommandé.</p>
    </div>

    <div class="admin-subpanel">
      <div class="admin-signature-head">
        <label style="margin:0;">Signature manuscrite (dessinez ici)</label>
        <span class="admin-signature-hint">Signez avec votre souris ou votre doigt</span>
      </div>
      <canvas class="admin-signature-pad" data-signature-pad width="600" height="160"></canvas>
      <?php if (!empty($companySettings['signature_path'])) { ?>
        <img data-signature-existing src="<?php echo htmlspecialchars(public_base_url() . $companySettings['signature_path']); ?>" alt="" style="display:none;">
      <?php } ?>
      <input type="hidden" name="signature_data" data-signature-data value="">
      <input type="hidden" name="clear_signature" data-clear-signature value="">
      <div class="admin-signature-foot">
        <span class="admin-signature-status <?php echo !empty($companySettings['signature_path']) ? 'admin-signature-status-active' : 'admin-signature-status-empty'; ?>" data-signature-status>
          <?php echo !empty($companySettings['signature_path']) ? '✓ Signature active' : 'Aucune signature enregistrée'; ?>
        </span>
        <button type="button" class="btn-admin btn-admin-ghost btn-admin-sm" data-signature-clear>Effacer la signature</button>
      </div>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 14l2 2 4-4"/></svg></span>
      <div><h2 class="admin-card-title">Modalités de règlement</h2><p class="admin-card-desc">Acompte, paiement et notes</p></div>
    </div>

    <div class="admin-field" style="max-width:260px;">
      <label>Date de livraison du projet</label>
      <input type="date" name="delivery_date" value="<?php echo htmlspecialchars($values['delivery_date'] ?? ''); ?>">
    </div>

    <div class="admin-subpanel">
      <label class="admin-switch" style="margin-bottom:0;">
        <input type="checkbox" name="has_deposit" data-deposit-toggle <?php echo ($values['deposit_percent'] ?? '') !== '' ? 'checked' : ''; ?>>
        <span class="admin-switch-track"></span>
        Paiement avec acompte
      </label>
      <p class="admin-stamp-hint" style="margin:4px 0 12px;">Acompte à la commande, reliquat à la livraison.</p>
      <div class="admin-field" data-deposit-fields style="max-width:260px;<?php echo ($values['deposit_percent'] ?? '') === '' ? 'display:none;' : ''; ?>">
        <label>Acompte demandé (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="deposit_percent" data-deposit-value value="<?php echo htmlspecialchars($values['deposit_percent'] ?? ''); ?>" placeholder="Ex. 50">
      </div>
    </div>

    <div class="admin-field">
      <label>Moyen &amp; Numéro de règlement</label>
      <textarea name="payment_instructions" placeholder="Ex. Wave : +221 77 000 00 00 · Orange Money : +221 70 000 00 00"><?php echo htmlspecialchars($companySettings['payment_instructions'] ?? ''); ?></textarea>
    </div>

    <div class="admin-field">
      <label>Conditions &amp; mentions (bas du document)</label>
      <textarea name="notes"><?php echo htmlspecialchars($values['notes'] ?? ''); ?></textarea>
    </div>
  </div>

  <div class="admin-form-actions">
    <button type="submit" class="btn-admin btn-admin-primary">Enregistrer</button>
    <a href="/factures/voir.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost">Annuler</a>
  </div>
</form>

<div class="admin-doc-preview-card">
  <h2 class="admin-card-title" style="margin-bottom:4px;">Aperçu en direct</h2>
  <p class="admin-card-desc" style="margin-bottom:18px;">Le document se met à jour à chaque saisie.</p>
  <div class="admin-doc-preview-page" data-doc-preview>
    <div class="admin-doc-preview-top">
      <div class="admin-doc-preview-brand">
        <img class="admin-doc-preview-logo" src="<?php echo htmlspecialchars(public_base_url() . '/uploads/logo-1785414228721.png'); ?>" alt="<?php echo htmlspecialchars(COMPANY_NAME); ?>">
      </div>
      <div class="admin-doc-preview-label" data-preview-label><?php echo $values['is_proforma'] ? 'PROFORMA' : 'FACTURE'; ?></div>
    </div>
    <div class="admin-doc-preview-metarow">
      <div>
        <div class="admin-doc-preview-eyebrow">Facturé à</div>
        <div class="admin-doc-preview-client" data-preview-client>—</div>
      </div>
      <div class="admin-doc-preview-metaright">
        <div>Date : <span data-preview-date><?php echo date('d/m/Y'); ?></span></div>
      </div>
    </div>
    <div class="admin-doc-preview-subject" data-preview-subject></div>
    <table class="admin-doc-preview-table">
      <thead><tr><th>Description</th><th>Qté</th><th>Prix</th><th>Total</th></tr></thead>
      <tbody data-preview-items>
        <tr class="admin-doc-preview-empty-row"><td colspan="4">Ajoute une prestation…</td></tr>
      </tbody>
    </table>
    <div class="admin-doc-preview-totals">
      <div class="row"><span>Sous-total</span><span data-preview-subtotal>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="row" data-preview-discount-row style="display:none;"><span>Remise</span><span data-preview-discount>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="row" data-preview-tax-row><span>TVA</span><span data-preview-tax>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
      <div class="row total"><span>Total</span><span data-preview-total>0 <?php echo htmlspecialchars($values['currency']); ?></span></div>
    </div>
    <div class="admin-doc-preview-notes" data-preview-notes></div>
  </div>
  <div class="admin-doc-preview-actions">
    <button type="submit" form="docForm" class="btn-admin btn-admin-primary">Enregistrer</button>
  </div>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
