<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$error = '';
$values = ['name' => '', 'email' => '', 'role' => 'membre'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $values['name'] = trim($_POST['name'] ?? '');
  $values['email'] = trim($_POST['email'] ?? '');
  $values['role'] = ($_POST['role'] ?? 'membre') === 'admin' ? 'admin' : 'membre';
  $password = $_POST['password'] ?? '';

  if ($values['name'] === '' || $values['email'] === '' || $password === '') {
    $error = 'Tous les champs sont requis.';
  } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
    $error = 'Adresse email invalide.';
  } elseif (strlen($password) < 8) {
    $error = 'Le mot de passe doit contenir au moins 8 caractères.';
  } else {
    try {
      $stmt = db()->prepare('INSERT INTO mf_members (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
      $stmt->execute([$values['name'], $values['email'], password_hash($password, PASSWORD_DEFAULT), $values['role']]);
      header('Location: /membres/');
      exit;
    } catch (PDOException $e) {
      $error = 'Un compte existe déjà avec cet email.';
    }
  }
}

$pageTitle = 'Nouveau membre';
$activeNav = 'membres';
include __DIR__ . '/../includes/layout-head.php';
?>

<?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
<form method="post" novalidate>
  <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
      <div><h2 class="admin-card-title">Identité</h2><p class="admin-card-desc">Nom et email</p></div>
    </div>
    <div class="admin-field">
      <label>Nom complet</label>
      <input type="text" name="name" required value="<?php echo htmlspecialchars($values['name']); ?>">
    </div>
    <div class="admin-field">
      <label>Email</label>
      <input type="email" name="email" required value="<?php echo htmlspecialchars($values['email']); ?>">
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
      <div><h2 class="admin-card-title">Accès</h2><p class="admin-card-desc">Mot de passe et rôle</p></div>
    </div>
    <div class="admin-field">
      <label>Mot de passe (8 caractères min.)</label>
      <input type="password" name="password" required minlength="8">
    </div>
    <div class="admin-field">
      <label>Rôle</label>
      <select name="role">
        <option value="membre" <?php echo $values['role'] === 'membre' ? 'selected' : ''; ?>>Membre</option>
        <option value="admin" <?php echo $values['role'] === 'admin' ? 'selected' : ''; ?>>Administrateur</option>
      </select>
    </div>
  </div>

  <div class="admin-form-actions">
    <button type="submit" class="btn-admin btn-admin-primary">Créer le compte</button>
    <a href="/membres/" class="btn-admin btn-admin-ghost">Annuler</a>
  </div>
</form>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
