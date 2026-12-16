<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /admin/devis/'); exit; }
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
db()->prepare('DELETE FROM quotes WHERE id = ?')->execute([$id]);

header('Location: /admin/devis/');
exit;
