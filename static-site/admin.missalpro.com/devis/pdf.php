<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/pdf-document.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT q.*, c.name, c.company, c.email, c.phone FROM mf_quotes q JOIN mf_clients c ON c.id = q.client_id WHERE q.id = ?');
$stmt->execute([$id]);
$quote = $stmt->fetch();
if (!$quote) { http_response_code(404); die('Devis introuvable.'); }

$client = ['name' => $quote['name'], 'company' => $quote['company'], 'email' => $quote['email'], 'phone' => $quote['phone']];

$itemsStmt = db()->prepare('SELECT * FROM mf_quote_items WHERE quote_id = ? ORDER BY position ASC');
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

$pdfContent = render_document_pdf('devis', $quote, $client, $items);

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $quote['number'] . '.pdf"');
header('Content-Length: ' . strlen($pdfContent));
echo $pdfContent;
