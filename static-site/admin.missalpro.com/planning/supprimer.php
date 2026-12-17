<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /planning/');
  exit;
}
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
$date = $_POST['date'] ?? '';
db()->prepare('DELETE FROM mf_events WHERE id = ?')->execute([$id]);

$redirect = '/planning/';
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
  $redirect .= '?date=' . urlencode($date);
}
header('Location: ' . $redirect);
exit;
