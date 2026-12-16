<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/pdf-document.php';
require_once __DIR__ . '/../includes/mailer.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /admin/factures/'); exit; }
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT i.*, c.name, c.company, c.email, c.phone FROM invoices i JOIN clients c ON c.id = i.client_id WHERE i.id = ?');
$stmt->execute([$id]);
$invoice = $stmt->fetch();
if (!$invoice) { http_response_code(404); die('Facture introuvable.'); }
if (empty($invoice['email'])) { header('Location: /admin/factures/voir.php?id=' . $id . '&notice=sans_email'); exit; }

$client = ['name' => $invoice['name'], 'company' => $invoice['company'], 'email' => $invoice['email'], 'phone' => $invoice['phone']];
$itemsStmt = db()->prepare('SELECT * FROM invoice_items WHERE invoice_id = ? ORDER BY position ASC');
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

$pdfContent = render_document_pdf('facture', $invoice, $client, $items);

$text = "Bonjour " . $invoice['name'] . ",\n\nVeuillez trouver ci-joint notre facture " . $invoice['number'] . " d'un montant de " .
  number_format((float) $invoice['total'], 0, ',', ' ') . " " . $invoice['currency'] .
  ($invoice['due_date'] ? ("\nÉchéance : " . date('d/m/Y', strtotime($invoice['due_date']))) : '') .
  ".\n\nCordialement,\n" . COMPANY_NAME;

$result = send_document_email($invoice['email'], 'Facture ' . $invoice['number'] . ' — ' . COMPANY_NAME, $text, $pdfContent, $invoice['number'] . '.pdf');

if ($result['ok'] && $invoice['status'] === 'brouillon') {
  db()->prepare('UPDATE invoices SET status = "envoyee" WHERE id = ?')->execute([$id]);
}

header('Location: /admin/factures/voir.php?id=' . $id . '&notice=' . ($result['ok'] ? 'envoye' : 'erreur_envoi'));
exit;
