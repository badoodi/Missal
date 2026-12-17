<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/pdf-document.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT i.*, c.name, c.company, c.email, c.phone FROM mf_invoices i JOIN mf_clients c ON c.id = i.client_id WHERE i.id = ?');
$stmt->execute([$id]);
$invoice = $stmt->fetch();
if (!$invoice) { http_response_code(404); die('Facture introuvable.'); }

$client = ['name' => $invoice['name'], 'company' => $invoice['company'], 'email' => $invoice['email'], 'phone' => $invoice['phone']];

$itemsStmt = db()->prepare('SELECT * FROM mf_invoice_items WHERE invoice_id = ? ORDER BY position ASC');
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

$pdfContent = render_document_pdf('facture', $invoice, $client, $items);

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $invoice['number'] . '.pdf"');
header('Content-Length: ' . strlen($pdfContent));
echo $pdfContent;
