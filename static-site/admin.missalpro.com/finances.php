<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();

$pdo = db();

$periode = $_GET['periode'] ?? 'mois';
if (!in_array($periode, ['jour', 'semaine', 'mois', 'annee'], true)) { $periode = 'mois'; }

$moisCourt = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
$moisLong = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

// Construit les N derniers buckets (jour/semaine/mois/année), chacun avec ses bornes de dates,
// une étiquette courte (pour le graphique) et une étiquette longue (pour la ligne "mois en cours").
function build_buckets(string $periode): array {
  global $moisCourt, $moisLong;
  $buckets = [];
  $now = new DateTimeImmutable('now');
  if ($periode === 'jour') {
    for ($i = 6; $i >= 0; $i--) {
      $d = $now->modify("-$i day");
      $buckets[] = ['start' => $d->format('Y-m-d 00:00:00'), 'end' => $d->format('Y-m-d 23:59:59'), 'short' => $d->format('d/m'), 'long' => $d->format('d/m/Y')];
    }
    $windowLabel = '7 derniers jours';
  } elseif ($periode === 'semaine') {
    $monday = $now->modify('monday this week');
    for ($i = 5; $i >= 0; $i--) {
      $start = $monday->modify("-$i week");
      $end = $start->modify('+6 day');
      $buckets[] = ['start' => $start->format('Y-m-d 00:00:00'), 'end' => $end->format('Y-m-d 23:59:59'), 'short' => $start->format('d/m'), 'long' => 'Semaine du ' . $start->format('d/m/Y')];
    }
    $windowLabel = '6 dernières semaines';
  } elseif ($periode === 'annee') {
    for ($i = 4; $i >= 0; $i--) {
      $y = (int) $now->format('Y') - $i;
      $buckets[] = ['start' => "$y-01-01 00:00:00", 'end' => "$y-12-31 23:59:59", 'short' => (string) $y, 'long' => (string) $y];
    }
    $windowLabel = '5 dernières années';
  } else {
    for ($i = 5; $i >= 0; $i--) {
      $d = $now->modify("-$i month");
      $start = $d->format('Y-m-01 00:00:00');
      $end = (new DateTimeImmutable($start))->modify('last day of this month')->format('Y-m-d 23:59:59');
      $buckets[] = ['start' => $start, 'end' => $end, 'short' => $moisCourt[(int) $d->format('n') - 1], 'long' => $moisLong[(int) $d->format('n') - 1] . ' ' . $d->format('Y')];
    }
    $windowLabel = '6 derniers mois';
  }
  return [$buckets, $windowLabel];
}

[$buckets, $windowLabel] = build_buckets($periode);

$sumStmt = $pdo->prepare('SELECT COALESCE(SUM(amount),0) FROM mf_invoice_payments WHERE paid_at BETWEEN ? AND ?');
$cntStmt = $pdo->prepare('SELECT COUNT(DISTINCT invoice_id) FROM mf_invoice_payments WHERE paid_at BETWEEN ? AND ?');
foreach ($buckets as $i => $b) {
  $sumStmt->execute([$b['start'], $b['end']]);
  $buckets[$i]['total'] = (float) $sumStmt->fetchColumn();
}

$windowTotal = array_sum(array_column($buckets, 'total'));
$current = end($buckets);
$previous = $buckets[count($buckets) - 2] ?? null;
$trendPct = ($previous && $previous['total'] > 0)
  ? (int) round((($current['total'] - $previous['total']) / $previous['total']) * 100)
  : ($current['total'] > 0 ? 100 : 0);
$cntStmt->execute([$current['start'], $current['end']]);
$currentInvoiceCount = (int) $cntStmt->fetchColumn();

// Ventilation par client sur toute la période affichée (reprend la logique "Revenus par type
// de projet" d'atozom : Missal ne catégorise pas ses factures par type de projet, la
// ventilation la plus proche et directement exploitable est donc par client).
$byClientStmt = $pdo->prepare("
  SELECT c.name, SUM(p.amount) AS total, COUNT(DISTINCT p.invoice_id) AS invoice_count
  FROM mf_invoice_payments p
  JOIN mf_invoices i ON i.id = p.invoice_id
  JOIN mf_clients c ON c.id = i.client_id
  WHERE p.paid_at BETWEEN ? AND ?
  GROUP BY c.id
  ORDER BY total DESC
  LIMIT 4
");
$byClientStmt->execute([$buckets[0]['start'], $current['end']]);
$byClient = $byClientStmt->fetchAll();

$maxBucket = max(1, max(array_column($buckets, 'total')));
$chartW = 600;
$chartH = 140;
$padX = 14;
$padY = 16;
$points = [];
$n = count($buckets);
foreach ($buckets as $i => $b) {
  $x = $n > 1 ? $padX + ($i / ($n - 1)) * ($chartW - 2 * $padX) : $chartW / 2;
  $y = $chartH - $padY - ($b['total'] / $maxBucket) * ($chartH - 2 * $padY);
  $points[] = [round($x, 1), round($y, 1)];
}
$polyline = implode(' ', array_map(fn($p) => $p[0] . ',' . $p[1], $points));

$gaugeColors = ['var(--accent)', 'var(--ink)', '#3d7d8f', '#c9810d'];

function fmt_fcfa($n) { return number_format((float) $n, 0, ',', ' ') . ' FCFA'; }

$pageTitle = 'Finances';
$activeNav = 'finances';
include __DIR__ . '/includes/layout-head.php';
?>

<div class="admin-finance-hero">
  <div class="admin-period-tabs">
    <?php foreach (['jour' => 'Jour', 'semaine' => 'Semaine', 'mois' => 'Mois', 'annee' => 'Année'] as $key => $label) { ?>
      <a href="/finances.php?periode=<?php echo $key; ?>" class="admin-period-tab <?php echo $periode === $key ? 'active' : ''; ?>"><?php echo $label; ?></a>
    <?php } ?>
  </div>

  <span class="admin-finance-total-label">Total encaissé · <?php echo htmlspecialchars($windowLabel); ?></span>
  <span class="admin-finance-total-value"><?php echo fmt_fcfa($windowTotal); ?></span>

  <div style="text-align:center;margin-bottom:22px;">
    <span class="admin-trend-pill">
      <span class="admin-trend-dot <?php echo $trendPct < 0 ? 'down' : ''; ?>"></span>
      <?php echo $trendPct >= 0 ? '+' : ''; ?><?php echo $trendPct; ?>% · <?php echo $currentInvoiceCount; ?> facture<?php echo $currentInvoiceCount > 1 ? 's' : ''; ?> payée<?php echo $currentInvoiceCount > 1 ? 's' : ''; ?>
    </span>
  </div>

  <div class="admin-finance-chart-row">
    <span><?php echo htmlspecialchars($current['long']); ?></span>
    <span><?php echo fmt_fcfa($current['total']); ?></span>
  </div>

  <div class="admin-finance-chart-wrap">
    <svg class="admin-finance-chart-svg" viewBox="0 0 <?php echo $chartW; ?> <?php echo $chartH; ?>" preserveAspectRatio="none">
      <polyline points="<?php echo htmlspecialchars($polyline); ?>" fill="none" stroke="var(--accent-light)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
      <?php foreach ($points as $i => $p) {
        $isLast = $i === count($points) - 1;
      ?>
        <?php if ($isLast) { ?><circle cx="<?php echo $p[0]; ?>" cy="<?php echo $p[1]; ?>" r="9" fill="var(--accent-light)" opacity="0.18" /><?php } ?>
        <circle cx="<?php echo $p[0]; ?>" cy="<?php echo $p[1]; ?>" r="<?php echo $isLast ? 5 : 3.5; ?>" fill="<?php echo $isLast ? 'var(--accent-light)' : '#1c2224'; ?>" stroke="var(--accent-light)" stroke-width="<?php echo $isLast ? 2 : 1.5; ?>" />
      <?php } ?>
    </svg>
    <div class="admin-finance-chart-labels">
      <?php foreach ($buckets as $b) { ?><span><?php echo htmlspecialchars($b['short']); ?></span><?php } ?>
    </div>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-head">
    <div>
      <h2 class="admin-card-title">Revenus par client</h2>
      <p class="admin-card-desc">Ventilation selon les paiements encaissés sur la période affichée.</p>
    </div>
    <span class="admin-pill admin-pill-accent" style="margin-left:auto;"><?php echo count($byClient); ?> client<?php echo count($byClient) > 1 ? 's' : ''; ?></span>
  </div>
  <?php if (!$byClient) { ?>
    <div class="admin-empty">Aucun encaissement sur cette période.</div>
  <?php } else { ?>
    <div class="admin-gauge-list">
      <?php foreach ($byClient as $gi => $row) {
        $pct = $windowTotal > 0 ? (int) round($row['total'] / $windowTotal * 100) : 0;
        $color = $gaugeColors[$gi % count($gaugeColors)];
      ?>
        <div class="admin-gauge">
          <div class="admin-gauge-head">
            <span class="admin-gauge-dot" style="background:<?php echo $color; ?>;"></span>
            <span class="admin-gauge-label"><?php echo htmlspecialchars($row['name']); ?></span>
            <span class="admin-gauge-sub">(<?php echo (int) $row['invoice_count']; ?> facture<?php echo $row['invoice_count'] > 1 ? 's' : ''; ?>)</span>
            <span class="admin-gauge-amount"><?php echo fmt_fcfa($row['total']); ?> <span class="admin-pill admin-pill-ink"><?php echo $pct; ?>%</span></span>
          </div>
          <div class="admin-gauge-bar-track"><div class="admin-gauge-bar-fill" style="width:<?php echo $pct; ?>%;background:<?php echo $color; ?>;"></div></div>
        </div>
      <?php } ?>
    </div>
  <?php } ?>
</div>

<div class="admin-quick-grid">
  <a href="/factures/nouveau.php" class="admin-quick-tile admin-quick-tile-dark">
    <span class="admin-quick-tile-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span>
    + Nouvelle facture
  </a>
  <a href="/devis/nouveau.php" class="admin-quick-tile">
    <span class="admin-quick-tile-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 13h6M9 17h6"/></svg></span>
    + Nouveau devis
  </a>
  <a href="/factures/" class="admin-quick-tile admin-quick-tile-dark">
    <span class="admin-quick-tile-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l2 2 4-4"/><rect x="3" y="3" width="18" height="18" rx="2"/></svg></span>
    Voir toutes les factures
  </a>
</div>

<?php include __DIR__ . '/includes/layout-foot.php'; ?>
