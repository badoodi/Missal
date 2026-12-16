<?php
require_once __DIR__ . '/../../lib/fpdf/fpdf.php';
require_once __DIR__ . '/config.php';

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
  $label = $isInvoice ? 'FACTURE' : 'DEVIS';
  $ink = [11, 13, 14];
  $accent = [10, 90, 112];
  $grey = [120, 120, 120];

  $pdf = new FPDF('P', 'mm', 'A4');
  $pdf->SetMargins(18, 18, 18);
  $pdf->AddPage();
  $pdf->SetAutoPageBreak(true, 22);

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

  $pdf->SetY(50);
  $pdf->SetDrawColor(...$accent);
  $pdf->SetLineWidth(0.6);
  $pdf->Line(18, 50, 192, 50);

  // ---- Émetteur / Client ----
  $pdf->SetY(58);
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
  $pdf->SetFillColor(...$ink);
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
  $pdf->SetX(120);
  $pdf->Cell(42, 7, utf8_to_cp1252('TVA (' . rtrim(rtrim(number_format((float) $doc['tax_rate'], 2), '0'), '.') . '%)'));
  $pdf->Cell(30, 7, number_format((float) $doc['tax_amount'], 0, ',', ' ') . ' ' . $doc['currency'], 0, 1, 'R');
  $pdf->SetFont('Helvetica', 'B', 12);
  $pdf->SetX(120);
  $pdf->Cell(42, 9, 'Total');
  $pdf->Cell(30, 9, number_format((float) $doc['total'], 0, ',', ' ') . ' ' . $doc['currency'], 0, 1, 'R');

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

  // ---- Notes ----
  if (!empty($doc['notes'])) {
    $pdf->Ln(10);
    $pdf->SetFont('Helvetica', 'B', 9);
    $pdf->SetX(18);
    $pdf->Cell(0, 6, utf8_to_cp1252('Notes'));
    $pdf->Ln(6);
    $pdf->SetFont('Helvetica', '', 9.5);
    $pdf->SetX(18);
    $pdf->MultiCell(174, 5, utf8_to_cp1252($doc['notes']));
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
