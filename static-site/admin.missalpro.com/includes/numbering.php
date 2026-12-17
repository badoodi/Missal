<?php
require_once __DIR__ . '/../../includes/db.php';

// Génère le prochain numéro séquentiel pour un type de document donné
// ("devis" ou "facture"), par année. Ex: DEV-2026-0001, FAC-2026-0001.
function next_document_number(string $docType): string {
  $prefixes = ['devis' => 'DEV', 'facture' => 'FAC', 'proforma' => 'PRO'];
  $prefix = $prefixes[$docType] ?? strtoupper(substr($docType, 0, 3));
  $year = (int) date('Y');

  $pdo = db();
  $pdo->beginTransaction();
  try {
    $stmt = $pdo->prepare('SELECT last_number FROM mf_document_counters WHERE doc_type = ? AND year = ? FOR UPDATE');
    $stmt->execute([$docType, $year]);
    $row = $stmt->fetch();
    $next = ($row['last_number'] ?? 0) + 1;

    if ($row) {
      $upd = $pdo->prepare('UPDATE mf_document_counters SET last_number = ? WHERE doc_type = ? AND year = ?');
      $upd->execute([$next, $docType, $year]);
    } else {
      $ins = $pdo->prepare('INSERT INTO mf_document_counters (doc_type, year, last_number) VALUES (?, ?, ?)');
      $ins->execute([$docType, $year, $next]);
    }
    $pdo->commit();
  } catch (Exception $e) {
    $pdo->rollBack();
    throw $e;
  }

  return sprintf('%s-%d-%04d', $prefix, $year, $next);
}
