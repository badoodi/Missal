<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/pdf-document.php';
require_once __DIR__ . '/../includes/mailer.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /admin/devis/'); exit; }
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT q.*, c.name, c.company, c.email, c.phone FROM quotes q JOIN clients c ON c.id = q.client_id WHERE q.id = ?');
$stmt->execute([$id]);
$quote = $stmt->fetch();
if (!$quote) { http_response_code(404); die('Devis introuvable.'); }
if (empty($quote['email'])) { header('Location: /admin/devis/voir.php?id=' . $id . '&notice=sans_email'); exit; }

$client = ['name' => $quote['name'], 'company' => $quote['company'], 'email' => $quote['email'], 'phone' => $quote['phone']];
$itemsStmt = db()->prepare('SELECT * FROM quote_items WHERE quote_id = ? ORDER BY position ASC');
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

$pdfContent = render_document_pdf('devis', $quote, $client, $items);

$text = "Bonjour " . $quote['name'] . ",\n\nVeuillez trouver ci-joint notre devis " . $quote['number'] . " d'un montant de " .
  number_format((float) $quote['total'], 0, ',', ' ') . " " . $quote['currency'] . ".\n\nCordialement,\n" . COMPANY_NAME;

$result = send_document_email($quote['email'], 'Devis ' . $quote['number'] . ' — ' . COMPANY_NAME, $text, $pdfContent, $quote['number'] . '.pdf');

if ($result['ok'] && $quote['status'] === 'brouillon') {
  db()->prepare('UPDATE quotes SET status = "envoye" WHERE id = ?')->execute([$id]);
}

header('Location: /admin/devis/voir.php?id=' . $id . '&notice=' . ($result['ok'] ? 'envoye' : 'erreur_envoi'));
exit;
