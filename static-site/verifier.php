<?php
require_once __DIR__ . '/includes/db.php';

$type = $_GET['type'] ?? '';
$number = $_GET['number'] ?? '';
$token = $_GET['token'] ?? '';

$doc = null;
$clientName = null;
if (in_array($type, ['devis', 'facture'], true) && $number !== '' && $token !== '') {
  $table = $type === 'devis' ? 'mf_quotes' : 'mf_invoices';
  $stmt = db()->prepare("SELECT d.number, d.status, d.total, d.currency, d.issue_date, c.name AS client_name FROM {$table} d JOIN mf_clients c ON c.id = d.client_id WHERE d.number = ? AND d.verification_token = ? LIMIT 1");
  $stmt->execute([$number, $token]);
  $doc = $stmt->fetch();
}

$statusLabels = [
  'brouillon' => 'Brouillon', 'envoye' => 'Envoyé', 'envoyee' => 'Envoyée', 'accepte' => 'Accepté',
  'refuse' => 'Refusé', 'expire' => 'Expiré', 'payee' => 'Payée', 'partiellement_payee' => 'Partiellement payée',
  'en_retard' => 'En retard', 'annulee' => 'Annulée',
];
$title = "Vérification d'authenticité — Missal Studio";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($title); ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@200;300;400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Saira+Semi+Condensed:wght@100;200;300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
<style>
  body.verify-body { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
  .verify-card { width: 100%; max-width: 440px; background: #fff; border-radius: 16px; padding: 36px 32px; text-align: center; }
  .verify-icon { width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; font-size: 26px; }
  .verify-ok { background: rgba(43,138,62,0.12); color: #2b8a3e; }
  .verify-ko { background: rgba(176,58,46,0.1); color: var(--error); }
  .verify-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(11,13,14,0.08); font-size: 14px; text-align: left; }
  .verify-row:last-child { border-bottom: none; }
  .verify-logo { font-family: var(--f-saira); font-size: 16px; letter-spacing: 0.08em; display: block; margin-bottom: 22px; opacity: 0.6; }
</style>
</head>
<body class="verify-body">
  <div class="verify-card">
    <span class="verify-logo">MISSAL STUDIO</span>
    <?php if ($doc) { ?>
      <div class="verify-icon verify-ok">✓</div>
      <h1 style="font-size:19px;margin:0 0 6px;">Document authentique</h1>
      <p style="font-size:13px;color:var(--ink-62);margin:0 0 22px;">Ce <?php echo $type === 'devis' ? 'devis' : 'facture'; ?> a bien été émis par Missal Studio.</p>
      <div class="verify-row"><span>Numéro</span><strong><?php echo htmlspecialchars($doc['number']); ?></strong></div>
      <div class="verify-row"><span>Client</span><span><?php echo htmlspecialchars($doc['client_name']); ?></span></div>
      <div class="verify-row"><span>Date</span><span><?php echo date('d/m/Y', strtotime($doc['issue_date'])); ?></span></div>
      <div class="verify-row"><span>Montant</span><span><?php echo number_format((float) $doc['total'], 0, ',', ' ') . ' ' . $doc['currency']; ?></span></div>
      <div class="verify-row"><span>Statut</span><span><?php echo $statusLabels[$doc['status']] ?? $doc['status']; ?></span></div>
    <?php } else { ?>
      <div class="verify-icon verify-ko">!</div>
      <h1 style="font-size:19px;margin:0 0 6px;">Document non reconnu</h1>
      <p style="font-size:13px;color:var(--ink-62);margin:0;">Le lien de vérification est invalide ou le document n'existe pas dans nos systèmes.</p>
    <?php } ?>
  </div>
</body>
</html>
