<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /factures/'); exit; }
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
$amount = (float) ($_POST['amount'] ?? 0);
$paidAt = $_POST['paid_at'] ?? date('Y-m-d');
$method = trim($_POST['method'] ?? '');
$notes = trim($_POST['notes'] ?? '');

$pdo = db();
$stmt = $pdo->prepare('SELECT total, paid_amount FROM mf_invoices WHERE id = ?');
$stmt->execute([$id]);
$invoice = $stmt->fetch();
if (!$invoice) { http_response_code(404); die('Facture introuvable.'); }

$balance = (float) $invoice['total'] - (float) $invoice['paid_amount'];
if ($amount <= 0 || $amount > $balance + 0.01) {
  header('Location: /factures/voir.php?id=' . $id . '&notice=montant_invalide');
  exit;
}

$pdo->beginTransaction();
$ins = $pdo->prepare('INSERT INTO mf_invoice_payments (invoice_id, amount, paid_at, method, notes, created_by) VALUES (?, ?, ?, ?, ?, ?)');
$ins->execute([$id, $amount, $paidAt, $method ?: null, $notes ?: null, current_user()['id']]);

$newPaid = round((float) $invoice['paid_amount'] + $amount, 2);
$newStatus = $newPaid >= (float) $invoice['total'] - 0.01 ? 'payee' : 'partiellement_payee';
$upd = $pdo->prepare('UPDATE mf_invoices SET paid_amount = ?, status = ? WHERE id = ?');
$upd->execute([$newPaid, $newStatus, $id]);
$pdo->commit();

header('Location: /factures/voir.php?id=' . $id);
exit;
