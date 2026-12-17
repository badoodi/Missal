<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /devis/'); exit; }
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
db()->prepare('DELETE FROM mf_quotes WHERE id = ?')->execute([$id]);

header('Location: /devis/');
exit;
