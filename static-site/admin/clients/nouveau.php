<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$error = '';
$values = ['name' => '', 'company' => '', 'email' => '', 'phone' => '', 'address' => '', 'notes' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  foreach ($values as $k => $v) $values[$k] = trim($_POST[$k] ?? '');

  if ($values['name'] === '') {
    $error = 'Le nom du client est requis.';
  } else {
    $stmt = db()->prepare('INSERT INTO clients (name, company, email, phone, address, notes, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
      $values['name'], $values['company'] ?: null, $values['email'] ?: null,
      $values['phone'] ?: null, $values['address'] ?: null, $values['notes'] ?: null,
      current_user()['id'],
    ]);
    header('Location: /admin/clients/');
    exit;
  }
}

$pageTitle = 'Nouveau client';
$activeNav = 'clients';
include __DIR__ . '/../includes/layout-head.php';
?>

<div class="admin-card" style="max-width:640px;">
  <?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
  <form method="post" novalidate>
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <div class="admin-field">
      <label>Nom complet *</label>
      <input type="text" name="name" required value="<?php echo htmlspecialchars($values['name']); ?>">
    </div>
    <div class="admin-form-row">
      <div class="admin-field">
        <label>Entreprise</label>
        <input type="text" name="company" value="<?php echo htmlspecialchars($values['company']); ?>">
      </div>
      <div class="admin-field">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($values['email']); ?>">
      </div>
    </div>
    <div class="admin-form-row">
      <div class="admin-field">
        <label>Téléphone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($values['phone']); ?>">
      </div>
      <div class="admin-field">
        <label>Adresse</label>
        <input type="text" name="address" value="<?php echo htmlspecialchars($values['address']); ?>">
      </div>
    </div>
    <div class="admin-field">
      <label>Notes internes</label>
      <textarea name="notes"><?php echo htmlspecialchars($values['notes']); ?></textarea>
    </div>
    <div class="admin-form-actions">
      <button type="submit" class="btn-admin btn-admin-primary">Enregistrer le client</button>
      <a href="/admin/clients/" class="btn-admin btn-admin-ghost">Annuler</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
