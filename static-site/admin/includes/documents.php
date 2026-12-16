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

function compute_totals(array $items, float $taxRate): array {
  $subtotal = 0.0;
  foreach ($items as $item) $subtotal += $item['line_total'];
  $subtotal = round($subtotal, 2);
  $tax = round($subtotal * ($taxRate / 100), 2);
  return [$subtotal, $tax, round($subtotal + $tax, 2)];
}
