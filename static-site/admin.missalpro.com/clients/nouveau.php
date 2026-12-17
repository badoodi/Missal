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

<?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
<form method="post" novalidate>
  <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
      <div><h2 class="admin-card-title">Identité</h2><p class="admin-card-desc">Nom et entreprise</p></div>
    </div>
    <div class="admin-field">
      <label>Nom complet *</label>
      <input type="text" name="name" required value="<?php echo htmlspecialchars($values['name']); ?>">
    </div>
    <div class="admin-field">
      <label>Entreprise</label>
      <input type="text" name="company" value="<?php echo htmlspecialchars($values['company']); ?>">
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
      <div><h2 class="admin-card-title">Coordonnées</h2><p class="admin-card-desc">Pour le contacter</p></div>
    </div>
    <div class="admin-form-row">
      <div class="admin-field">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($values['email']); ?>">
      </div>
      <div class="admin-field">
        <label>Téléphone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($values['phone']); ?>">
      </div>
    </div>
    <div class="admin-field">
      <label>Adresse</label>
      <input type="text" name="address" value="<?php echo htmlspecialchars($values['address']); ?>">
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 14l2 2 4-4"/></svg></span>
      <div><h2 class="admin-card-title">Notes internes</h2><p class="admin-card-desc">Optionnel</p></div>
    </div>
    <div class="admin-field">
      <textarea name="notes"><?php echo htmlspecialchars($values['notes']); ?></textarea>
    </div>
  </div>

  <div class="admin-form-actions">
    <button type="submit" class="btn-admin btn-admin-primary">Enregistrer le client</button>
    <a href="/clients/" class="btn-admin btn-admin-ghost">Annuler</a>
  </div>
</form>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
