<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM mf_members WHERE id = ?');
$stmt->execute([$id]);
$member = $stmt->fetch();
if (!$member) { http_response_code(404); die('Membre introuvable.'); }

$error = '';
$values = ['name' => $member['name'], 'email' => $member['email'], 'role' => $member['role'], 'active' => (bool) $member['active']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $values['name'] = trim($_POST['name'] ?? '');
  $values['email'] = trim($_POST['email'] ?? '');
  $values['role'] = ($_POST['role'] ?? 'membre') === 'admin' ? 'admin' : 'membre';
  $values['active'] = isset($_POST['active']);
  $newPassword = $_POST['password'] ?? '';

  // Empêche de se retrouver sans aucun administrateur actif.
  $activeAdminCount = (int) db()->query("SELECT COUNT(*) FROM mf_members WHERE role = 'admin' AND active = 1")->fetchColumn();
  $wasActiveAdmin = $member['role'] === 'admin' && $member['active'];
  $willStillBeActiveAdmin = $values['role'] === 'admin' && $values['active'];
  if ($wasActiveAdmin && !$willStillBeActiveAdmin && $activeAdminCount <= 1) {
    $error = "Impossible : c'est le dernier administrateur actif.";
  } elseif ($values['name'] === '' || $values['email'] === '') {
    $error = 'Le nom et l\'email sont requis.';
  } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
    $error = 'Adresse email invalide.';
  } elseif ($newPassword !== '' && strlen($newPassword) < 8) {
    $error = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
  } else {
    if ($newPassword !== '') {
      $stmt = db()->prepare('UPDATE mf_members SET name=?, email=?, role=?, active=?, password_hash=? WHERE id=?');
      $stmt->execute([$values['name'], $values['email'], $values['role'], $values['active'] ? 1 : 0, password_hash($newPassword, PASSWORD_DEFAULT), $id]);
    } else {
      $stmt = db()->prepare('UPDATE mf_members SET name=?, email=?, role=?, active=? WHERE id=?');
      $stmt->execute([$values['name'], $values['email'], $values['role'], $values['active'] ? 1 : 0, $id]);
    }
    header('Location: /membres/');
    exit;
  }
}

$pageTitle = 'Modifier le membre';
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
      <div><h2 class="admin-card-title">Accès</h2><p class="admin-card-desc">Mot de passe, rôle et statut</p></div>
    </div>
    <div class="admin-field">
      <label>Nouveau mot de passe (laisser vide pour ne pas changer)</label>
      <input type="password" name="password" minlength="8">
    </div>
    <div class="admin-field">
      <label>Rôle</label>
      <select name="role">
        <option value="membre" <?php echo $values['role'] === 'membre' ? 'selected' : ''; ?>>Membre</option>
        <option value="admin" <?php echo $values['role'] === 'admin' ? 'selected' : ''; ?>>Administrateur</option>
      </select>
    </div>
    <label class="admin-switch">
      <input type="checkbox" name="active" <?php echo $values['active'] ? 'checked' : ''; ?>>
      <span class="admin-switch-track"></span>
      Compte actif
    </label>
  </div>

  <div class="admin-form-actions">
    <button type="submit" class="btn-admin btn-admin-primary">Enregistrer</button>
    <a href="/membres/" class="btn-admin btn-admin-ghost">Annuler</a>
  </div>
</form>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
