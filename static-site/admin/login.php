<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
  header('Location: /admin/');
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  if ($email === '' || $password === '') {
    $error = "Merci de renseigner l'email et le mot de passe.";
  } elseif (attempt_login($email, $password)) {
    header('Location: /admin/');
    exit;
  } else {
    $error = "Identifiants incorrects.";
  }
}

$hasMembers = (int) db()->query('SELECT COUNT(*) FROM members')->fetchColumn() > 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Connexion — Missal Studio</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@200;300;400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Saira+Semi+Condensed:wght@100;200;300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
<link rel="stylesheet" href="/admin/assets/admin.css">
<style>
  body.login-body { background: var(--ink); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
  .login-card { width: 100%; max-width: 380px; background: #fff; border-radius: 16px; padding: 36px 32px; }
  .login-logo { font-family: var(--f-saira); font-size: 20px; letter-spacing: 0.08em; display: block; margin-bottom: 26px; }
  .login-logo span { font-weight: 200; opacity: 0.5; margin-left: 4px; }
</style>
</head>
<body class="login-body">
  <div class="login-card">
    <span class="login-logo">MISSAL <span>Studio</span></span>
    <?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
    <?php if (!$hasMembers) { ?>
      <div class="admin-success-box">Aucun compte n'existe encore. <a href="/admin/setup.php" style="text-decoration:underline;">Créer le premier compte administrateur →</a></div>
    <?php } ?>
    <form method="post" novalidate>
      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
      <div class="admin-field">
        <label>Email</label>
        <input type="email" name="email" required autofocus>
      </div>
      <div class="admin-field">
        <label>Mot de passe</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn-admin btn-admin-primary" style="width:100%;">Se connecter</button>
    </form>
  </div>
</body>
</html>
