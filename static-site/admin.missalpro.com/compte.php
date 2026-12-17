<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();

$me = current_user();
$stmt = db()->prepare('SELECT * FROM mf_members WHERE id = ?');
$stmt->execute([$me['id']]);
$member = $stmt->fetch();
if (!$member) { http_response_code(404); die('Compte introuvable.'); }

$tab = ($_GET['tab'] ?? 'profil') === 'securite' ? 'securite' : 'profil';
$errorProfil = '';
$errorSecurite = '';
$successProfil = false;
$successSecurite = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $action = $_POST['action'] ?? '';

  if ($action === 'profil') {
    $tab = 'profil';
    $name = trim($_POST['name'] ?? '');
    $headline = trim($_POST['headline'] ?? '');
    $email = trim($_POST['email'] ?? '');

    try {
      if ($name === '' || $email === '') {
        throw new RuntimeException("Le nom et l'email sont requis.");
      }
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Adresse email invalide.');
      }
      $dupe = db()->prepare('SELECT COUNT(*) FROM mf_members WHERE email = ? AND id != ?');
      $dupe->execute([$email, $member['id']]);
      if ((int) $dupe->fetchColumn() > 0) {
        throw new RuntimeException('Un autre compte utilise déjà cet email.');
      }

      $avatarPath = handle_upload('avatar', __DIR__ . '/../uploads/avatars', '/uploads/avatars') ?? $member['avatar_path'];

      $upd = db()->prepare('UPDATE mf_members SET name=?, headline=?, email=?, avatar_path=? WHERE id=?');
      $upd->execute([$name, $headline ?: null, $email, $avatarPath, $member['id']]);

      $_SESSION['user']['name'] = $name;
      $_SESSION['user']['email'] = $email;
      $member = array_merge($member, ['name' => $name, 'headline' => $headline ?: null, 'email' => $email, 'avatar_path' => $avatarPath]);
      $successProfil = true;
    } catch (RuntimeException $e) {
      $errorProfil = $e->getMessage();
    }
  } elseif ($action === 'securite') {
    $tab = 'securite';
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!password_verify($current, $member['password_hash'])) {
      $errorSecurite = 'Mot de passe actuel incorrect.';
    } elseif (strlen($new) < 8) {
      $errorSecurite = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
    } elseif ($new !== $confirm) {
      $errorSecurite = 'La confirmation ne correspond pas au nouveau mot de passe.';
    } else {
      db()->prepare('UPDATE mf_members SET password_hash=? WHERE id=?')->execute([password_hash($new, PASSWORD_DEFAULT), $member['id']]);
      $successSecurite = true;
    }
  }
}

$nameParts = preg_split('/\s+/', trim($member['name']));
$initials = mb_strtoupper(mb_substr($nameParts[0] ?? '', 0, 1) . mb_substr(end($nameParts), 0, 1));

$pageTitle = 'Mon compte';
$activeNav = 'compte';
include __DIR__ . '/includes/layout-head.php';
?>

<div class="admin-card">
  <div class="admin-profile-header">
    <div class="admin-profile-avatar-wrap">
      <div class="admin-profile-avatar">
        <?php if ($member['avatar_path']) { ?>
          <img src="<?php echo htmlspecialchars(public_base_url() . $member['avatar_path']); ?>" alt="">
        <?php } else { ?>
          <?php echo htmlspecialchars($initials); ?>
        <?php } ?>
      </div>
    </div>
    <div>
      <h2 class="admin-profile-name"><?php echo htmlspecialchars($member['name']); ?></h2>
      <?php if ($member['headline']) { ?><p class="admin-profile-headline"><?php echo htmlspecialchars($member['headline']); ?></p><?php } ?>
      <p class="admin-profile-headline"><?php echo htmlspecialchars($member['email']); ?></p>
    </div>
  </div>

  <div class="admin-tabs">
    <a href="/compte.php?tab=profil" class="admin-tab <?php echo $tab === 'profil' ? 'active' : ''; ?>">Profil</a>
    <a href="/compte.php?tab=securite" class="admin-tab <?php echo $tab === 'securite' ? 'active' : ''; ?>">Sécurité</a>
  </div>
</div>

<?php if ($tab === 'profil') { ?>
  <?php if ($successProfil) { ?><div class="admin-success-box">Profil mis à jour.</div><?php } ?>
  <?php if ($errorProfil) { ?><div class="admin-error-box"><?php echo htmlspecialchars($errorProfil); ?></div><?php } ?>
  <form method="post" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <input type="hidden" name="action" value="profil">

    <div class="admin-card">
      <div class="admin-card-head">
        <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg></span>
        <div><h2 class="admin-card-title">Photo de profil</h2><p class="admin-card-desc">PNG, JPG ou WEBP, 4 Mo max</p></div>
      </div>
      <div class="admin-field">
        <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp">
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-head">
        <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
        <div><h2 class="admin-card-title">Identité</h2><p class="admin-card-desc">Nom et fonction affichés dans l'équipe</p></div>
      </div>
      <div class="admin-field">
        <label>Nom complet</label>
        <input type="text" name="name" required value="<?php echo htmlspecialchars($member['name']); ?>">
      </div>
      <div class="admin-field">
        <label>Fonction (optionnel)</label>
        <input type="text" name="headline" placeholder="Ex. Designer &amp; créatif" value="<?php echo htmlspecialchars($member['headline'] ?? ''); ?>">
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-head">
        <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
        <div><h2 class="admin-card-title">Email</h2><p class="admin-card-desc">Pour se connecter</p></div>
      </div>
      <div class="admin-field">
        <input type="email" name="email" required value="<?php echo htmlspecialchars($member['email']); ?>">
      </div>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn-admin btn-admin-primary">Enregistrer</button>
    </div>
  </form>
<?php } else { ?>
  <?php if ($successSecurite) { ?><div class="admin-success-box">Mot de passe mis à jour.</div><?php } ?>
  <?php if ($errorSecurite) { ?><div class="admin-error-box"><?php echo htmlspecialchars($errorSecurite); ?></div><?php } ?>
  <form method="post" novalidate>
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <input type="hidden" name="action" value="securite">

    <div class="admin-card">
      <div class="admin-card-head">
        <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
        <div><h2 class="admin-card-title">Mot de passe</h2><p class="admin-card-desc">Déconnecte tes autres sessions</p></div>
      </div>
      <div class="admin-field">
        <label>Mot de passe actuel</label>
        <input type="password" name="current_password" required>
      </div>
      <div class="admin-form-row">
        <div class="admin-field">
          <label>Nouveau mot de passe</label>
          <input type="password" name="new_password" required minlength="8">
        </div>
        <div class="admin-field">
          <label>Confirmer</label>
          <input type="password" name="confirm_password" required minlength="8">
        </div>
      </div>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn-admin btn-admin-primary">Changer le mot de passe</button>
    </div>
  </form>
<?php } ?>

<?php include __DIR__ . '/includes/layout-foot.php'; ?>
