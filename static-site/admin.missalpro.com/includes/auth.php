<?php
require_once __DIR__ . '/../../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
  session_name('missal_admin');
  session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
  ]);
  session_start();
}

function current_user(): ?array {
  return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
  return current_user() !== null;
}

function is_admin(): bool {
  $u = current_user();
  return $u !== null && $u['role'] === 'admin';
}

function require_login(): void {
  if (!is_logged_in()) {
    header('Location: /login.php');
    exit;
  }
}

function require_admin(): void {
  require_login();
  if (!is_admin()) {
    http_response_code(403);
    echo "Accès réservé aux administrateurs.";
    exit;
  }
}

function attempt_login(string $email, string $password): bool {
  $stmt = db()->prepare('SELECT id, name, email, password_hash, role, active FROM mf_members WHERE email = ? LIMIT 1');
  $stmt->execute([$email]);
  $row = $stmt->fetch();
  if (!$row || !$row['active'] || !password_verify($password, $row['password_hash'])) {
    return false;
  }
  session_regenerate_id(true);
  $_SESSION['user'] = [
    'id' => (int) $row['id'],
    'name' => $row['name'],
    'email' => $row['email'],
    'role' => $row['role'],
  ];
  return true;
}

function logout(): void {
  $_SESSION = [];
  session_destroy();
}

function csrf_token(): string {
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf'];
}

function csrf_check(): void {
  $token = $_POST['csrf'] ?? '';
  if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
    http_response_code(400);
    echo "Session expirée, merci de réessayer.";
    exit;
  }
}
