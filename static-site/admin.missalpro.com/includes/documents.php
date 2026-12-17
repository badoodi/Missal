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
