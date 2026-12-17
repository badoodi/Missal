<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /devis/'); exit; }
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$allowed = ['brouillon', 'envoye', 'accepte', 'refuse', 'expire'];
if (!in_array($status, $allowed, true)) { header('Location: /devis/voir.php?id=' . $id); exit; }

$stmt = db()->prepare('UPDATE mf_quotes SET status = ? WHERE id = ?');
$stmt->execute([$status, $id]);

header('Location: /devis/voir.php?id=' . $id);
exit;
