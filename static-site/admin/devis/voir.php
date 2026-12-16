<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT q.*, c.name AS client_name, c.company AS client_company, c.email AS client_email FROM quotes q JOIN clients c ON c.id = q.client_id WHERE q.id = ?');
$stmt->execute([$id]);
$quote = $stmt->fetch();
if (!$quote) { http_response_code(404); die('Devis introuvable.'); }

$itemsStmt = db()->prepare('SELECT * FROM quote_items WHERE quote_id = ? ORDER BY position ASC');
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

$statusLabels = ['brouillon' => 'Brouillon', 'envoye' => 'Envoyé', 'accepte' => 'Accepté', 'refuse' => 'Refusé', 'expire' => 'Expiré'];
$notice = $_GET['notice'] ?? '';

$pageTitle = 'Devis ' . $quote['number'];
$activeNav = 'devis';
include __DIR__ . '/../includes/layout-head.php';
?>

<?php if ($notice === 'envoye') { ?><div class="admin-success-box">Devis envoyé par email au client.</div><?php } ?>
<?php if ($notice === 'erreur_envoi') { ?><div class="admin-error-box">Échec de l'envoi — vérifie la clé Resend dans api/config.php.</div><?php } ?>
<?php if ($notice === 'sans_email') { ?><div class="admin-error-box">Ce client n'a pas d'adresse email enregistrée.</div><?php } ?>

<div class="admin-card">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;margin-bottom:22px;">
    <div>
      <h2 style="margin:0 0 6px;font-size:22px;"><?php echo htmlspecialchars($quote['number']); ?></h2>
      <span class="badge badge-<?php echo $quote['status']; ?>"><?php echo $statusLabels[$quote['status']] ?? $quote['status']; ?></span>
      <?php if ($quote['subject']) { ?><div style="color:var(--ink-62);font-size:14px;margin-top:6px;"><?php echo htmlspecialchars($quote['subject']); ?></div><?php } ?>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <a href="/admin/devis/pdf.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost btn-admin-sm" target="_blank">Télécharger PDF</a>
      <?php if (!empty($quote['client_email'])) { ?>
      <form method="post" action="/admin/devis/envoyer.php" style="display:inline;">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button type="submit" class="btn-admin btn-admin-ghost btn-admin-sm">Envoyer par email</button>
      </form>
      <?php } ?>
      <a href="/admin/devis/modifier.php?id=<?php echo $id; ?>" class="btn-admin btn-admin-ghost btn-admin-sm">Modifier</a>
      <?php if (empty($quote['converted_invoice_id'])) { ?>
      <form method="post" action="/admin/devis/convertir.php" style="display:inline;">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Convertir en facture</button>
      </form>
      <?php } else { ?>
        <a href="/admin/factures/voir.php?id=<?php echo $quote['converted_invoice_id']; ?>" class="btn-admin btn-admin-primary btn-admin-sm">Voir la facture</a>
      <?php } ?>
    </div>
  </div>

  <form method="post" action="/admin/devis/statut.php" style="display:flex;gap:10px;align-items:center;margin-bottom:24px;">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <label style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-62);">Statut</label>
    <select name="status" style="width:auto;padding:8px 12px;border-radius:8px;border:1px solid rgba(11,13,14,0.15);">
      <?php foreach ($statusLabels as $val => $label) { ?>
        <option value="<?php echo $val; ?>" <?php echo $quote['status'] === $val ? 'selected' : ''; ?>><?php echo $label; ?></option>
      <?php } ?>
    </select>
    <button type="submit" class="btn-admin btn-admin-ghost btn-admin-sm">Mettre à jour</button>
  </form>

  <div class="admin-form-row" style="margin-bottom:22px;">
    <div>
      <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:4px;">Client</div>
      <div><?php echo htmlspecialchars($quote['client_name']); ?></div>
      <?php if ($quote['client_company']) { ?><div style="color:var(--ink-62);font-size:13px;"><?php echo htmlspecialchars($quote['client_company']); ?></div><?php } ?>
    </div>
    <div>
      <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:4px;">Dates</div>
      <div>Émis le <?php echo date('d/m/Y', strtotime($quote['issue_date'])); ?></div>
      <?php if ($quote['valid_until']) { ?><div style="color:var(--ink-62);font-size:13px;">Valable jusqu'au <?php echo date('d/m/Y', strtotime($quote['valid_until'])); ?></div><?php } ?>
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
            <td><?php echo number_format($it['unit_price'], 0, ',', ' ') . ' ' . $quote['currency']; ?></td>
            <td><?php echo number_format($it['line_total'], 0, ',', ' ') . ' ' . $quote['currency']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <div class="admin-totals">
    <div class="admin-totals-row"><span>Sous-total</span><span><?php echo number_format($quote['subtotal'], 0, ',', ' ') . ' ' . $quote['currency']; ?></span></div>
    <?php if ($quote['discount_amount'] > 0) { ?>
      <div class="admin-totals-row"><span>Remise<?php echo $quote['discount_type'] === 'percent' ? ' (' . rtrim(rtrim(number_format($quote['discount_value'], 2), '0'), '.') . '%)' : ''; ?></span><span>-<?php echo number_format($quote['discount_amount'], 0, ',', ' ') . ' ' . $quote['currency']; ?></span></div>
    <?php } ?>
    <?php if ($quote['apply_tax']) { ?>
      <div class="admin-totals-row"><span>TVA (<?php echo rtrim(rtrim(number_format($quote['tax_rate'], 2), '0'), '.'); ?>%)</span><span><?php echo number_format($quote['tax_amount'], 0, ',', ' ') . ' ' . $quote['currency']; ?></span></div>
    <?php } ?>
    <div class="admin-totals-row total"><span>Total</span><span><?php echo number_format($quote['total'], 0, ',', ' ') . ' ' . $quote['currency']; ?></span></div>
  </div>

  <?php if ($quote['notes']) { ?>
    <div style="margin-top:20px;padding-top:20px;border-top:1px solid rgba(11,13,14,0.1);">
      <div style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-45);margin-bottom:6px;">Notes</div>
      <p style="white-space:pre-wrap;margin:0;"><?php echo htmlspecialchars($quote['notes']); ?></p>
    </div>
  <?php } ?>
</div>

<form method="post" action="/admin/devis/supprimer.php" data-confirm="Supprimer définitivement ce devis ?" style="margin-top:14px;">
  <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
  <input type="hidden" name="id" value="<?php echo $id; ?>">
  <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Supprimer ce devis</button>
</form>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
