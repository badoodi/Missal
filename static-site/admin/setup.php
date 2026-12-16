<?php
// Page de configuration initiale : crée le tout premier compte administrateur.
// Se désactive automatiquement dès qu'un compte existe (voir garde ci-dessous),
// donc pas besoin de la supprimer après usage — mais tu peux le faire par sécurité.
require_once __DIR__ . '/includes/auth.php';

$hasMembers = (int) db()->query('SELECT COUNT(*) FROM members')->fetchColumn() > 0;
if ($hasMembers) {
  header('Location: /admin/login.php');
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $passwordConfirm = $_POST['password_confirm'] ?? '';

  if ($name === '' || $email === '' || $password === '') {
    $error = 'Tous les champs sont requis.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Adresse email invalide.';
  } elseif (strlen($password) < 8) {
    $error = 'Le mot de passe doit contenir au moins 8 caractères.';
  } elseif ($password !== $passwordConfirm) {
    $error = 'Les deux mots de passe ne correspondent pas.';
  } else {
    $stmt = db()->prepare('INSERT INTO members (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'admin']);
    header('Location: /admin/login.php');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Configuration initiale — Missal Studio</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@200;300;400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Saira+Semi+Condensed:wght@100;200;300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
<link rel="stylesheet" href="/admin/assets/admin.css">
<style>
  body.login-body { background: var(--ink); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
  .login-card { width: 100%; max-width: 420px; background: #fff; border-radius: 16px; padding: 36px 32px; }
  .login-logo { font-family: var(--f-saira); font-size: 20px; letter-spacing: 0.08em; display: block; margin-bottom: 8px; }
  .login-logo span { font-weight: 200; opacity: 0.5; margin-left: 4px; }
  .login-sub { font-size: 13px; color: var(--ink-62); margin: 0 0 24px; }
</style>
</head>
<body class="login-body">
  <div class="login-card">
    <span class="login-logo">MISSAL <span>Studio</span></span>
    <p class="login-sub">Premier démarrage — crée le compte administrateur principal.</p>
    <?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
    <form method="post" novalidate>
      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
      <div class="admin-field">
        <label>Nom complet</label>
        <input type="text" name="name" required autofocus value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
      </div>
      <div class="admin-field">
        <label>Email</label>
        <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      </div>
      <div class="admin-field">
        <label>Mot de passe (8 caractères min.)</label>
        <input type="password" name="password" required minlength="8">
      </div>
      <div class="admin-field">
        <label>Confirmer le mot de passe</label>
        <input type="password" name="password_confirm" required minlength="8">
      </div>
      <button type="submit" class="btn-admin btn-admin-primary" style="width:100%;">Créer le compte administrateur</button>
    </form>
  </div>
</body>
</html>
