<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/documents.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin();

$settings = get_company_settings();
$error = '';
$success = false;

function handle_upload(string $field, string $destDir): ?string {
  if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
    return null;
  }
  if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
    throw new RuntimeException("Erreur lors de l'envoi du fichier.");
  }
  $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
  $mime = mime_content_type($_FILES[$field]['tmp_name']);
  if (!isset($allowed[$mime])) {
    throw new RuntimeException('Format non supporté (PNG, JPG ou WEBP uniquement).');
  }
  if ($_FILES[$field]['size'] > 4 * 1024 * 1024) {
    throw new RuntimeException('Fichier trop volumineux (4 Mo max).');
  }
  $filename = $field . '-' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
  $destPath = $destDir . '/' . $filename;
  if (!move_uploaded_file($_FILES[$field]['tmp_name'], $destPath)) {
    throw new RuntimeException("Impossible d'enregistrer le fichier.");
  }
  return '/uploads/company/' . $filename;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  try {
    $uploadsDir = __DIR__ . '/../uploads/company';
    $stampPath = handle_upload('stamp', $uploadsDir) ?? ($settings['stamp_path'] ?? null);
    $signaturePath = handle_upload('signature', $uploadsDir) ?? ($settings['signature_path'] ?? null);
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
    <h2 class="admin-card-title">Cachet &amp; signature</h2>
  </div>
  <p class="admin-card-desc" style="margin-bottom:18px;">Apposés automatiquement en bas de chaque devis et facture générés en PDF.</p>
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
