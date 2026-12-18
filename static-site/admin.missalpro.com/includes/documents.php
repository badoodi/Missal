<?php
// Aide partagée pour le traitement des lignes de devis/factures.

function parse_items_from_post(array $post): array {
  $items = [];
  foreach ($post['items'] ?? [] as $raw) {
    $desc = trim($raw['description'] ?? '');
    $qty = (float) ($raw['quantity'] ?? 0);
    $price = (float) ($raw['unit_price'] ?? 0);
    if ($desc === '' || $qty <= 0) continue;
    $items[] = [
      'description' => $desc,
      'quantity' => $qty,
      'unit_price' => $price,
      'line_total' => round($qty * $price, 2),
    ];
  }
  return $items;
}

/**
 * Calcule sous-total, remise, TVA et total.
 * $discountType: 'none' | 'percent' | 'fixed'
 * Retourne [subtotal, discountAmount, taxAmount, total].
 */
function compute_totals(array $items, float $taxRate, bool $applyTax, string $discountType, float $discountValue): array {
  $subtotal = 0.0;
  foreach ($items as $item) $subtotal += $item['line_total'];
  $subtotal = round($subtotal, 2);

  $discountAmount = 0.0;
  if ($discountType === 'percent') {
    $discountAmount = round($subtotal * (min(max($discountValue, 0), 100) / 100), 2);
  } elseif ($discountType === 'fixed') {
    $discountAmount = round(min(max($discountValue, 0), $subtotal), 2);
  }

  $taxableBase = $subtotal - $discountAmount;
  $tax = $applyTax ? round($taxableBase * ($taxRate / 100), 2) : 0.0;
  $total = round($taxableBase + $tax, 2);

  return [$subtotal, $discountAmount, $tax, $total];
}

function generate_verification_token(): string {
  return bin2hex(random_bytes(16));
}

function get_company_settings(): array {
  $row = db()->query('SELECT * FROM mf_company_settings WHERE id = 1')->fetch();
  return $row ?: [];
}

// Traite les champs "Cachet & Signature officielle" (et, pour les factures,
// "Moyen & Numéro de règlement") soumis depuis le formulaire d'un devis/facture,
// et met à jour les paramètres d'entreprise partagés (mêmes données que la page
// Paramètres). Ne modifie que ce qui a réellement été envoyé : un cachet/signature
// non touchés ne sont jamais effacés.
function update_company_branding_from_post(bool $withPaymentInstructions = false): void {
  require_once __DIR__ . '/helpers.php';
  $settings = get_company_settings();
  $uploadsDir = __DIR__ . '/../../uploads/company';

  $stampPath = handle_upload('stamp', $uploadsDir, '/uploads/company') ?? ($settings['stamp_path'] ?? null);

  $signaturePath = $settings['signature_path'] ?? null;
  if (!empty($_POST['clear_signature'])) {
    $signaturePath = null;
  } elseif (!empty($_POST['signature_data'])) {
    $newSignature = save_signature_png($_POST['signature_data'], $uploadsDir, '/uploads/company');
    if ($newSignature) {
      $signaturePath = $newSignature;
    }
  }

  $paymentInstructions = $settings['payment_instructions'] ?? null;
  if ($withPaymentInstructions && array_key_exists('payment_instructions', $_POST)) {
    $paymentInstructions = trim($_POST['payment_instructions']) ?: null;
  }

  $stmt = db()->prepare('UPDATE mf_company_settings SET stamp_path=?, signature_path=?, payment_instructions=? WHERE id=1');
  $stmt->execute([$stampPath, $signaturePath, $paymentInstructions]);
}
