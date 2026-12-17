<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/documents.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin();

$settings = get_company_settings();
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  try {
    $uploadsDir = __DIR__ . '/../uploads/company';
    $stampPath = handle_upload('stamp', $uploadsDir, '/uploads/company') ?? ($settings['stamp_path'] ?? null);
    $signaturePath = handle_upload('signature', $uploadsDir, '/uploads/company') ?? ($settings['signature_path'] ?? null);
    $signatureName = trim($_POST['signature_name'] ?? '');
    $paymentInstructions = trim($_POST['payment_instructions'] ?? '');
    $footerMentions = trim($_POST['footer_mentions'] ?? '');

    $stmt = db()->prepare('UPDATE mf_company_settings SET stamp_path=?, signature_path=?, signature_name=?, payment_instructions=?, footer_mentions=? WHERE id=1');
    $stmt->execute([$stampPath, $signaturePath, $signatureName ?: null, $paymentInstructions ?: null, $footerMentions ?: null]);
    $settings = get_company_settings();
    $success = true;
  } catch (RuntimeException $e) {
    $error = $e->getMessage();
  }
}

$pageTitle = 'Paramètres';
$activeNav = 'parametres';
include __DIR__ . '/includes/layout-head.php';
?>

<?php if ($success) { ?><div class="admin-success-box">Paramètres enregistrés.</div><?php } ?>
<?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>

<div class="admin-card" style="max-width:640px;">
  <div class="admin-card-head">
    <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
    <div><h2 class="admin-card-title">Cachet &amp; signature</h2><p class="admin-card-desc">Apposés automatiquement en bas de chaque devis et facture générés en PDF.</p></div>
  </div>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

    <div class="admin-form-row">
      <div class="admin-field">
        <label>Cachet / tampon d'entreprise (PNG transparent recommandé)</label>
        <?php if (!empty($settings['stamp_path'])) { ?>
          <img src="<?php echo htmlspecialchars(public_base_url() . $settings['stamp_path']); ?>" alt="Cachet actuel" style="max-height:80px;margin-bottom:8px;">
        <?php } ?>
        <input type="file" name="stamp" accept="image/png,image/jpeg,image/webp">
      </div>
      <div class="admin-field">
        <label>Signature (photo ou scan)</label>
        <?php if (!empty($settings['signature_path'])) { ?>
          <img src="<?php echo htmlspecialchars(public_base_url() . $settings['signature_path']); ?>" alt="Signature actuelle" style="max-height:80px;margin-bottom:8px;">
        <?php } ?>
        <input type="file" name="signature" accept="image/png,image/jpeg,image/webp">
      </div>
    </div>

    <div class="admin-field">
      <label>Nom affiché sous la signature</label>
      <input type="text" name="signature_name" placeholder="Ex. Badara Diaw" value="<?php echo htmlspecialchars($settings['signature_name'] ?? ''); ?>">
    </div>

    <div class="admin-field">
      <label>Moyens de paiement (affichés sur les factures)</label>
      <textarea name="payment_instructions" placeholder="Wave : +221 77 000 00 00&#10;Orange Money : +221 70 000 00 00&#10;Virement : IBAN SN..."><?php echo htmlspecialchars($settings['payment_instructions'] ?? ''); ?></textarea>
    </div>

    <div class="admin-field">
      <label>Mention de pied de page par défaut</label>
      <textarea name="footer_mentions"><?php echo htmlspecialchars($settings['footer_mentions'] ?? ''); ?></textarea>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn-admin btn-admin-primary">Enregistrer</button>
    </div>
  </form>
</div>

<?php include __DIR__ . '/includes/layout-foot.php'; ?>
