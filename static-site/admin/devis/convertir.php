<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/numbering.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /admin/devis/'); exit; }
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
$pdo = db();

$stmt = $pdo->prepare('SELECT * FROM quotes WHERE id = ?');
$stmt->execute([$id]);
$quote = $stmt->fetch();
if (!$quote) { http_response_code(404); die('Devis introuvable.'); }
if ($quote['converted_invoice_id']) { header('Location: /admin/factures/voir.php?id=' . $quote['converted_invoice_id']); exit; }

$itemsStmt = $pdo->prepare('SELECT * FROM quote_items WHERE quote_id = ? ORDER BY position ASC');
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

$number = next_document_number('facture');
$issueDate = date('Y-m-d');
$dueDate = date('Y-m-d', strtotime('+15 days'));

$pdo->beginTransaction();
$ins = $pdo->prepare('INSERT INTO invoices (number, client_id, quote_id, status, issue_date, due_date, currency, tax_rate, subtotal, tax_amount, total, notes, created_by) VALUES (?, ?, ?, "brouillon", ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$ins->execute([
  $number, $quote['client_id'], $id, $issueDate, $dueDate, $quote['currency'],
  $quote['tax_rate'], $quote['subtotal'], $quote['tax_amount'], $quote['total'],
  $quote['notes'], current_user()['id'],
]);
$invoiceId = (int) $pdo->lastInsertId();

$itemStmt = $pdo->prepare('INSERT INTO invoice_items (invoice_id, position, description, quantity, unit_price, line_total) VALUES (?, ?, ?, ?, ?, ?)');
foreach ($items as $i => $item) {
  $itemStmt->execute([$invoiceId, $i, $item['description'], $item['quantity'], $item['unit_price'], $item['line_total']]);
}

$upd = $pdo->prepare('UPDATE quotes SET converted_invoice_id = ?, status = "accepte" WHERE id = ?');
$upd->execute([$invoiceId, $id]);

$pdo->commit();

header('Location: /admin/factures/voir.php?id=' . $invoiceId);
exit;
