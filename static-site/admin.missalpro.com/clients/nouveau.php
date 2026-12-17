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
    $stmt = db()->prepare('INSERT INTO mf_clients (name, company, email, phone, address, notes, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
      $values['name'], $values['company'] ?: null, $values['email'] ?: null,
      $values['phone'] ?: null, $values['address'] ?: null, $values['notes'] ?: null,
      current_user()['id'],
    ]);
    header('Location: /clients/');
    exit;
  }
}

$pageTitle = 'Nouveau client';
$activeNav = 'clients';
include __DIR__ . '/../includes/layout-head.php';
?>

<div class="admin-card" style="max-width:640px;">
  <div class="admin-card-head">
    <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
    <div><h2 class="admin-card-title">Nouveau client</h2><p class="admin-card-desc">Coordonnées et notes internes</p></div>
  </div>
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
      <a href="/clients/" class="btn-admin btn-admin-ghost">Annuler</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
