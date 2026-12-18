<?php
require_once __DIR__ . '/../../lib/fpdf/fpdf.php';
require_once __DIR__ . '/../../lib/phpqrcode/qrlib.php';
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/documents.php';
require_once __DIR__ . '/helpers.php';

/**
 * Génère le PDF d'un devis ou d'une facture.
 * $type: 'devis' | 'facture'
 * $doc: ligne de la table quotes/invoices (array associatif)
 * $client: ligne de la table clients
 * $items: lignes quote_items/invoice_items
 * Retourne le contenu binaire du PDF (string).
 */
function render_document_pdf(string $type, array $doc, array $client, array $items): string {
  $isInvoice = $type === 'facture';
  $isProforma = $isInvoice && !empty($doc['is_proforma']);
  $label = $isProforma ? 'PROFORMA' : ($isInvoice ? 'FACTURE' : 'DEVIS');
  $ink = [11, 13, 14];
  $accent = [10, 90, 112];
  $grey = [120, 120, 120];
  $settings = get_company_settings();

  $pdf = new FPDF('P', 'mm', 'A4');
  $pdf->SetMargins(18, 18, 18);
  $pdf->AddPage();
  $pdf->SetAutoPageBreak(true, 26);

  // ---- En-tête ----
  $logoPath = __DIR__ . '/../../uploads/logo-1785414228721.png';
  if (file_exists($logoPath)) {
    $pdf->Image($logoPath, 18, 16, 36);
  } else {
    $pdf->SetFont('Helvetica', 'B', 14);
    $pdf->SetXY(18, 16);
    $pdf->Cell(60, 8, COMPANY_NAME);
  }

  $pdf->SetFont('Helvetica', 'B', 20);
  $pdf->SetTextColor(...$ink);
  $pdf->SetXY(110, 16);
  $pdf->Cell(82, 10, $label, 0, 2, 'R');
  $pdf->SetFont('Helvetica', '', 10);
  $pdf->SetTextColor(...$grey);
  $pdf->SetX(110);
  $pdf->Cell(82, 6, utf8_to_cp1252('N° ' . $doc['number']), 0, 2, 'R');
  $pdf->SetX(110);
  $pdf->Cell(82, 6, 'Date : ' . date('d/m/Y', strtotime($doc['issue_date'])), 0, 2, 'R');
  $dateField = $isInvoice ? ($doc['due_date'] ?? null) : ($doc['valid_until'] ?? null);
  if ($dateField) {
    $dateLabel = $isInvoice ? 'Échéance : ' : 'Valable jusqu\'au : ';
    $pdf->SetX(110);
    $pdf->Cell(82, 6, utf8_to_cp1252($dateLabel) . date('d/m/Y', strtotime($dateField)), 0, 2, 'R');
  }
  if ($isInvoice && !empty($doc['delivery_date'])) {
    $pdf->SetX(110);
    $pdf->Cell(82, 6, utf8_to_cp1252('Livraison prévue : ') . date('d/m/Y', strtotime($doc['delivery_date'])), 0, 2, 'R');
  }

  $pdf->SetY(50);
  $pdf->SetDrawColor(...$accent);
  $pdf->SetLineWidth(0.6);
  $pdf->Line(18, 50, 192, 50);

  $y = 54;
  if (!empty($doc['subject'])) {
    $pdf->SetY($y);
    $pdf->SetFont('Helvetica', 'I', 10);
    $pdf->SetTextColor(...$ink);
    $pdf->SetX(18);
    $pdf->Cell(174, 6, utf8_to_cp1252($doc['subject']));
    $y += 8;
  }

  // ---- Émetteur / Client ----
  $pdf->SetY($y + 4);
  $pdf->SetFont('Helvetica', 'B', 9);
  $pdf->SetTextColor(...$grey);
  $pdf->SetX(18);
  $pdf->Cell(85, 5, utf8_to_cp1252('DE'));
  $pdf->SetX(110);
  $pdf->Cell(82, 5, utf8_to_cp1252('FACTURÉ À'));
  $pdf->Ln(6);

  $pdf->SetFont('Helvetica', 'B', 11);
  $pdf->SetTextColor(...$ink);
  $pdf->SetX(18);
  $pdf->Cell(85, 6, utf8_to_cp1252(COMPANY_NAME));
  $pdf->SetX(110);
  $pdf->Cell(82, 6, utf8_to_cp1252($client['name']));
  $pdf->Ln(6);

  $pdf->SetFont('Helvetica', '', 9.5);
  $pdf->SetTextColor(60, 60, 60);
  $pdf->SetX(18);
  $pdf->Cell(85, 5, utf8_to_cp1252(COMPANY_ADDRESS));
  $pdf->SetX(110);
  $pdf->Cell(82, 5, utf8_to_cp1252($client['company'] ?? ($client['email'] ?? '')));
  $pdf->Ln(5);
  $pdf->SetX(18);
  $pdf->Cell(85, 5, utf8_to_cp1252(COMPANY_EMAIL));
  $pdf->SetX(110);
  $pdf->Cell(82, 5, utf8_to_cp1252($client['email'] ?? ''));
  $pdf->Ln(5);
  $pdf->SetX(18);
  $pdf->Cell(85, 5, utf8_to_cp1252(COMPANY_PHONE));
  if (!empty($client['phone'])) {
    $pdf->SetX(110);
    $pdf->Cell(82, 5, utf8_to_cp1252($client['phone']));
  }
  $pdf->Ln(14);

  // ---- Tableau des lignes ----
  $pdf->SetFillColor(...$accent);
  $pdf->SetTextColor(255, 255, 255);
  $pdf->SetFont('Helvetica', 'B', 9);
  $pdf->SetX(18);
  $pdf->Cell(92, 9, utf8_to_cp1252('  Description'), 0, 0, 'L', true);
  $pdf->Cell(20, 9, utf8_to_cp1252('Qté'), 0, 0, 'C', true);
  $pdf->Cell(30, 9, utf8_to_cp1252('Prix unit.'), 0, 0, 'R', true);
  $pdf->Cell(32, 9, utf8_to_cp1252('Total  '), 0, 1, 'R', true);

  $pdf->SetTextColor(...$ink);
  $pdf->SetFont('Helvetica', '', 9.5);
  $fill = false;
  foreach ($items as $item) {
    $pdf->SetFillColor(246, 247, 247);
    $pdf->SetX(18);
    $h = 8;
    $pdf->Cell(92, $h, '  ' . utf8_to_cp1252($item['description']), 0, 0, 'L', $fill);
    $pdf->Cell(20, $h, number_format((float) $item['quantity'], 2, ',', ' '), 0, 0, 'C', $fill);
    $pdf->Cell(30, $h, number_format((float) $item['unit_price'], 0, ',', ' '), 0, 0, 'R', $fill);
    $pdf->Cell(32, $h, number_format((float) $item['line_total'], 0, ',', ' ') . '  ', 0, 1, 'R', $fill);
    $fill = !$fill;
  }

  $pdf->Ln(6);

  // ---- Totaux ----
  $pdf->SetX(120);
  $pdf->SetFont('Helvetica', '', 10);
  $pdf->Cell(42, 7, utf8_to_cp1252('Sous-total'));
  $pdf->Cell(30, 7, number_format((float) $doc['subtotal'], 0, ',', ' ') . ' ' . $doc['currency'], 0, 1, 'R');

  if ((float) ($doc['discount_amount'] ?? 0) > 0) {
    $discountLabel = 'Remise';
    if (($doc['discount_type'] ?? 'none') === 'percent') {
      $discountLabel .= ' (' . rtrim(rtrim(number_format((float) $doc['discount_value'], 2), '0'), '.') . '%)';
    }
    $pdf->SetX(120);
    $pdf->Cell(42, 7, utf8_to_cp1252($discountLabel));
    $pdf->Cell(30, 7, '-' . number_format((float) $doc['discount_amount'], 0, ',', ' ') . ' ' . $doc['currency'], 0, 1, 'R');
  }

  if (!empty($doc['apply_tax'])) {
    $pdf->SetX(120);
    $pdf->Cell(42, 7, utf8_to_cp1252('TVA (' . rtrim(rtrim(number_format((float) $doc['tax_rate'], 2), '0'), '.') . '%)'));
    $pdf->Cell(30, 7, number_format((float) $doc['tax_amount'], 0, ',', ' ') . ' ' . $doc['currency'], 0, 1, 'R');
  }

  $pdf->SetFont('Helvetica', 'B', 12);
  $pdf->SetX(120);
  $pdf->Cell(42, 9, 'Total');
  $pdf->Cell(30, 9, number_format((float) $doc['total'], 0, ',', ' ') . ' ' . $doc['currency'], 0, 1, 'R');

  if ($isInvoice && !empty($doc['deposit_percent'])) {
    $depositAmount = round((float) $doc['total'] * ((float) $doc['deposit_percent'] / 100), 2);
    $pdf->SetFont('Helvetica', '', 10);
    $pdf->SetX(120);
    $pdf->Cell(42, 7, utf8_to_cp1252('Acompte (' . rtrim(rtrim(number_format((float) $doc['deposit_percent'], 2), '0'), '.') . '%)'));
    $pdf->Cell(30, 7, number_format($depositAmount, 0, ',', ' ') . ' ' . $doc['currency'], 0, 1, 'R');
    $pdf->SetX(120);
    $pdf->Cell(42, 7, utf8_to_cp1252('Reliquat à la livraison'));
    $pdf->Cell(30, 7, number_format((float) $doc['total'] - $depositAmount, 0, ',', ' ') . ' ' . $doc['currency'], 0, 1, 'R');
  }

  if ($isInvoice && (float) $doc['paid_amount'] > 0) {
    $pdf->SetFont('Helvetica', '', 10);
    $pdf->SetX(120);
    $pdf->Cell(42, 7, utf8_to_cp1252('Déjà payé'));
    $pdf->Cell(30, 7, number_format((float) $doc['paid_amount'], 0, ',', ' ') . ' ' . $doc['currency'], 0, 1, 'R');
    $pdf->SetFont('Helvetica', 'B', 10);
    $pdf->SetX(120);
    $pdf->Cell(42, 7, utf8_to_cp1252('Solde restant'));
    $pdf->Cell(30, 7, number_format((float) $doc['total'] - (float) $doc['paid_amount'], 0, ',', ' ') . ' ' . $doc['currency'], 0, 1, 'R');
  }

  // ---- Modalités de paiement (factures uniquement) ----
  if ($isInvoice && !empty($settings['payment_instructions'])) {
    $pdf->Ln(8);
    $pdf->SetFont('Helvetica', 'B', 9);
    $pdf->SetTextColor(...$ink);
    $pdf->SetX(18);
    $pdf->Cell(0, 6, utf8_to_cp1252('Modalités de paiement'));
    $pdf->Ln(6);
    $pdf->SetFont('Helvetica', '', 9.5);
    $pdf->SetTextColor(60, 60, 60);
    $pdf->SetX(18);
    $pdf->MultiCell(174, 5, utf8_to_cp1252($settings['payment_instructions']));
  }

  // ---- Notes ----
  $noteText = $doc['notes'] ?: ($settings['footer_mentions'] ?? '');
  if (!empty($noteText)) {
    $pdf->Ln(8);
    $pdf->SetFont('Helvetica', 'B', 9);
    $pdf->SetTextColor(...$ink);
    $pdf->SetX(18);
    $pdf->Cell(0, 6, utf8_to_cp1252('Notes'));
    $pdf->Ln(6);
    $pdf->SetFont('Helvetica', '', 9.5);
    $pdf->SetTextColor(60, 60, 60);
    $pdf->SetX(18);
    $pdf->MultiCell(174, 5, utf8_to_cp1252($noteText));
  }

  // ---- QR d'authenticité + cachet + signature ----
  // Image() ne déclenche pas le saut de page automatique : on vérifie la place à la main.
  if ($pdf->GetY() > 297 - 55) {
    $pdf->AddPage();
  }
  $pdf->Ln(10);
  $blockY = $pdf->GetY();

  if (!empty($doc['verification_token'])) {
    $verifyUrl = public_base_url() . '/verifier.php?type=' . urlencode($type) . '&number=' . urlencode($doc['number']) . '&token=' . urlencode($doc['verification_token']);
    $qrTmpFile = tempnam(sys_get_temp_dir(), 'qr') . '.png';
    QRcode::png($verifyUrl, $qrTmpFile, QR_ECLEVEL_M, 4, 1);
    $pdf->Image($qrTmpFile, 18, $blockY, 22, 22);
    @unlink($qrTmpFile);
    $pdf->SetFont('Helvetica', '', 7);
    $pdf->SetTextColor(...$grey);
    $pdf->SetXY(18, $blockY + 23);
    $pdf->MultiCell(45, 3.5, utf8_to_cp1252("Scannez pour vérifier l'authenticité du document"));
  }

  if (!empty($settings['stamp_path']) && file_exists(__DIR__ . '/../..' . $settings['stamp_path'])) {
    $pdf->Image(__DIR__ . '/../..' . $settings['stamp_path'], 130, $blockY, 28);
  }
  if (!empty($settings['signature_path']) && file_exists(__DIR__ . '/../..' . $settings['signature_path'])) {
    $pdf->Image(__DIR__ . '/../..' . $settings['signature_path'], 162, $blockY + 2, 30);
  }
  if (!empty($settings['signature_name'])) {
    $pdf->SetFont('Helvetica', '', 8.5);
    $pdf->SetTextColor(...$ink);
    $pdf->SetXY(130, $blockY + 24);
    $pdf->Cell(62, 5, utf8_to_cp1252($settings['signature_name']), 0, 0, 'C');
  }

  // ---- Pied de page ----
  // Auto page break off : le positionnement du footer (Y négatif, ~proche du bas)
  // se trouve juste dans la marge de déclenchement du saut de page automatique.
  $pdf->SetAutoPageBreak(false);
  $pdf->SetY(-24);
  $pdf->SetDrawColor(220, 220, 220);
  $pdf->Line(18, $pdf->GetY(), 192, $pdf->GetY());
  $pdf->SetY(-20);
  $pdf->SetFont('Helvetica', '', 8);
  $pdf->SetTextColor(...$grey);
  $pdf->SetX(18);
  $pdf->Cell(0, 5, utf8_to_cp1252(COMPANY_NAME . ' — ' . COMPANY_ADDRESS . ' — ' . COMPANY_EMAIL . ' — ' . COMPANY_PHONE), 0, 0, 'C');

  return $pdf->Output('S');
}

// FPDF (cœur Helvetica) attend du Windows-1252 ; le site est en UTF-8.
function utf8_to_cp1252(string $s): string {
  $converted = @iconv('UTF-8', 'CP1252//TRANSLIT', $s);
  return $converted !== false ? $converted : $s;
}
