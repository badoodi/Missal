<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /factures/'); exit; }
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$allowed = ['brouillon', 'envoyee', 'payee', 'partiellement_payee', 'en_retard', 'annulee'];
if (!in_array($status, $allowed, true)) { header('Location: /factures/voir.php?id=' . $id); exit; }

db()->prepare('UPDATE mf_invoices SET status = ? WHERE id = ?')->execute([$status, $id]);

header('Location: /factures/voir.php?id=' . $id);
exit;
