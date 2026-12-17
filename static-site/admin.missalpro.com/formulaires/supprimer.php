<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /formulaires/'); exit; }
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
db()->prepare('DELETE FROM mf_forms WHERE id = ?')->execute([$id]);

header('Location: /formulaires/');
exit;
