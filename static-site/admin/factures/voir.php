<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT i.*, c.name AS client_name, c.company AS client_company, c.email AS client_email FROM invoices i JOIN clients c ON c.id = i.client_id WHERE i.id = ?');
$stmt->execute([$id]);
$invoice = $stmt->fetch();
if (!$invoice) { http_response_code(404); die('Facture introuvable.'); }

$itemsStmt = db()->prepare('SELECT * FROM invoice_items WHERE invoice_id = ? ORDER BY position ASC');
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

$paymentsStmt = db()->prepare('SELECT * FROM invoice_payments WHERE invoice_id = ? ORDER BY paid_at DESC');
$paymentsStmt->execute([$id]);
$payments = $paymentsStmt->fetchAll();

$statusLabels = ['brouillon' => 'Brouillon', 'envoyee' => 'Envoyée', 'payee' => 'Payée', 'partiellement_payee' => 'Partiel', 'en_retard' => 'En retard', 'annulee' => 'Annulée'];
$notice = $_GET['notice'] ?? '';
$balance = (float) $invoice['total'] - (float) $invoice['paid_amount'];

$pageTitle = 'Facture ' . $invoice['number'];
$activeNav = 'factures';
include __DIR__ . '/../includes/layout-head.php';
?>

<?php if ($notice === 'envoye') { ?><div class="admin-success-box">Facture envoyée par email au client.</div><?php } ?>
<?php if ($notice === 'erreur_envoi') { ?><div class="admin-error-box">Échec de l'envoi — vérifie la clé Resend dans api/config.php.</div><?php } ?>
<?php if ($notice === 'sans_email') { ?><div class="admin-error-box">Ce client n'a pas d'adresse email enregistrée.</div><?php } ?>
<?php if ($notice === 'montant_invalide') { ?><div class="admin-error-box">Montant invalide (supérieur au solde restant ou nul).</div><?php } ?>

<div class="admin-card">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;margin-bottom:22px;">
    <div>
      <h2 style="margin:0 0 6px;font-size:22px;"><?php echo htmlspecialchars($invoice['number']); ?><?php echo $invoice['is_proforma'] ? ' <span style="font-size:13px;font-weight:400;color:var(--ink-45);">(Proforma)</span>' : ''; ?></h2>
      <span class="badge badge-<?php echo $invoice['status']; ?>"><?php echo $statusLabels[$invoice['status']] ?? $invoice['status']; ?></span>
      <?php if ($invoice['quote_id']) { ?>
        <a href="/admin/devis/voir.php?id=<?php echo $invoice['quote_id']; ?>" style="font-size:12px;color:var(--ink-62);margin-left:10px;">Issu du devis →</a>
      <?php } ?>
      <?php if ($invoice['subject']) { ?><div style="color:var(--ink-62);font-size:14px;margin-top:6px;"><?php echo htmlspecialchars($invoice['subject']); ?></div><?php } ?>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <a href="/admin/factures/pdf.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost btn-admin-sm" target="_blank">Télécharger PDF</a>
      <?php if (!empty($invoice['client_email'])) { ?>
      <form method="post" action="/admin/factures/envoyer.php" style="display:inline;">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button type="submit" class="btn-admin btn-admin-ghost btn-admin-sm">Envoyer par email</button>
      </form>
      <?php } ?>
      <a href="/admin/factures/modifier.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Modifier</a>
    </div>
  </div>

  <form method="post" action="/admin/factures/statut.php" style="display:flex;gap:10px;align-items:center;margin-bottom:24px;">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <label style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-62);">Statut</label>
    <select name="status" style="width:auto;padding:8px 12px;border-radius:8px;border:1px solid rgba(11,13,14,0.15);">
      <?php foreach ($statusLabels as $val => $label) { ?>
        <option value="<?php echo $val; ?>" <?php echo $invoice['status'] === $val ? 'selected' : ''; ?>><?php echo $label; ?></option>
      <?php } ?>
    </select>
    <button type="submit" class="btn-admin btn-admin-ghost btn-admin-sm">Mettre à jour</button>
  </form>

  <div class="admin-form-row" style="margin-bottom:22px;">
    <div>
      <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:4px;">Client</div>
      <div><?php echo htmlspecialchars($invoice['client_name']); ?></div>
      <?php if ($invoice['client_company']) { ?><div style="color:var(--ink-62);font-size:13px;"><?php echo htmlspecialchars($invoice['client_company']); ?></div><?php } ?>
    </div>
    <div>
      <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:4px;">Dates</div>
      <div>Émise le <?php echo date('d/m/Y', strtotime($invoice['issue_date'])); ?></div>
      <?php if ($invoice['due_date']) { ?><div style="color:var(--ink-62);font-size:13px;">Échéance <?php echo date('d/m/Y', strtotime($invoice['due_date'])); ?></div><?php } ?>
    </div>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>Description</th><th>Qté</th><th>Prix unitaire</th><th>Total</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it) { ?>
          <tr>
            <td><?php echo htmlspecialchars($it['description']); ?></td>
            <td><?php echo number_format($it['quantity'], 2, ',', ' '); ?></td>
            <td><?php echo number_format($it['unit_price'], 0, ',', ' ') . ' ' . $invoice['currency']; ?></td>
            <td><?php echo number_format($it['line_total'], 0, ',', ' ') . ' ' . $invoice['currency']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <div class="admin-totals">
    <div class="admin-totals-row"><span>Sous-total</span><span><?php echo number_format($invoice['subtotal'], 0, ',', ' ') . ' ' . $invoice['currency']; ?></span></div>
    <?php if ($invoice['discount_amount'] > 0) { ?>
      <div class="admin-totals-row"><span>Remise<?php echo $invoice['discount_type'] === 'percent' ? ' (' . rtrim(rtrim(number_format($invoice['discount_value'], 2), '0'), '.') . '%)' : ''; ?></span><span>-<?php echo number_format($invoice['discount_amount'], 0, ',', ' ') . ' ' . $invoice['currency']; ?></span></div>
    <?php } ?>
    <?php if ($invoice['apply_tax']) { ?>
      <div class="admin-totals-row"><span>TVA (<?php echo rtrim(rtrim(number_format($invoice['tax_rate'], 2), '0'), '.'); ?>%)</span><span><?php echo number_format($invoice['tax_amount'], 0, ',', ' ') . ' ' . $invoice['currency']; ?></span></div>
    <?php } ?>
    <div class="admin-totals-row total"><span>Total</span><span><?php echo number_format($invoice['total'], 0, ',', ' ') . ' ' . $invoice['currency']; ?></span></div>
    <?php if ($invoice['deposit_percent']) {
      $depositAmount = round((float) $invoice['total'] * ((float) $invoice['deposit_percent'] / 100), 2);
    ?>
      <div class="admin-totals-row"><span>Acompte demandé (<?php echo rtrim(rtrim(number_format($invoice['deposit_percent'], 2), '0'), '.'); ?>%)</span><span><?php echo number_format($depositAmount, 0, ',', ' ') . ' ' . $invoice['currency']; ?></span></div>
      <div class="admin-totals-row"><span>Reliquat à la livraison</span><span><?php echo number_format((float) $invoice['total'] - $depositAmount, 0, ',', ' ') . ' ' . $invoice['currency']; ?></span></div>
    <?php } ?>
    <?php if ((float) $invoice['paid_amount'] > 0) { ?>
      <div class="admin-totals-row"><span>Déjà payé</span><span><?php echo number_format($invoice['paid_amount'], 0, ',', ' ') . ' ' . $invoice['currency']; ?></span></div>
      <div class="admin-totals-row total"><span>Solde restant</span><span><?php echo number_format($balance, 0, ',', ' ') . ' ' . $invoice['currency']; ?></span></div>
    <?php } ?>
  </div>

  <?php if ($invoice['notes']) { ?>
    <div style="margin-top:20px;padding-top:20px;border-top:1px solid rgba(11,13,14,0.1);">
      <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:6px;">Notes</div>
      <p style="white-space:pre-wrap;margin:0;"><?php echo htmlspecialchars($invoice['notes']); ?></p>
    </div>
  <?php } ?>
</div>

<?php if ($balance > 0) { ?>
<div class="admin-card">
  <h2 class="admin-card-title" style="margin-bottom:14px;">Enregistrer un paiement</h2>
  <form method="post" action="/admin/factures/paiement.php">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <div class="admin-form-row">
      <div class="admin-field">
        <label>Montant (solde : <?php echo number_format($balance, 0, ',', ' ') . ' ' . $invoice['currency']; ?>)</label>
        <input type="number" step="0.01" min="0.01" max="<?php echo $balance; ?>" name="amount" required>
      </div>
      <div class="admin-field">
        <label>Date</label>
        <input type="date" name="paid_at" value="<?php echo date('Y-m-d'); ?>" required>
      </div>
    </div>
    <div class="admin-form-row">
      <div class="admin-field">
        <label>Moyen de paiement</label>
        <input type="text" name="method" placeholder="Wave, Orange Money, virement...">
      </div>
      <div class="admin-field">
        <label>Note (optionnel)</label>
        <input type="text" name="notes">
      </div>
    </div>
    <button type="submit" class="btn-admin btn-admin-primary">Enregistrer le paiement</button>
  </form>
</div>
<?php } ?>

<?php if ($payments) { ?>
<div class="admin-card">
  <h2 class="admin-card-title" style="margin-bottom:14px;">Historique des paiements</h2>
  <?php foreach ($payments as $p) { ?>
    <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(11,13,14,0.07);font-size:14px;">
      <span><?php echo date('d/m/Y', strtotime($p['paid_at'])); ?><?php echo $p['method'] ? ' — ' . htmlspecialchars($p['method']) : ''; ?></span>
      <span><?php echo number_format($p['amount'], 0, ',', ' ') . ' ' . $invoice['currency']; ?></span>
    </div>
  <?php } ?>
</div>
<?php } ?>

<form method="post" action="/admin/factures/supprimer.php" data-confirm="Supprimer définitivement cette facture ?" style="margin-top:14px;">
  <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
  <input type="hidden" name="id" value="<?php echo $id; ?>">
  <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Supprimer cette facture</button>
</form>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
