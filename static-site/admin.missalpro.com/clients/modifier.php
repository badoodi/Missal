<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM mf_clients WHERE id = ?');
$stmt->execute([$id]);
$client = $stmt->fetch();
if (!$client) {
  http_response_code(404);
  die('Client introuvable.');
}

$error = ($_GET['error'] ?? '') === 'lie'
  ? 'Impossible de supprimer : ce client a des devis ou factures liés. Supprime-les d\'abord si besoin.'
  : '';
$values = [
  'name' => $client['name'], 'company' => $client['company'], 'email' => $client['email'],
  'phone' => $client['phone'], 'address' => $client['address'], 'notes' => $client['notes'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  foreach ($values as $k => $v) $values[$k] = trim($_POST[$k] ?? '');

  if ($values['name'] === '') {
    $error = 'Le nom du client est requis.';
  } else {
    $stmt = db()->prepare('UPDATE mf_clients SET name=?, company=?, email=?, phone=?, address=?, notes=? WHERE id=?');
    $stmt->execute([
      $values['name'], $values['company'] ?: null, $values['email'] ?: null,
      $values['phone'] ?: null, $values['address'] ?: null, $values['notes'] ?: null, $id,
    ]);
    header('Location: /clients/');
    exit;
  }
}

// Documents liés, pour affichage rapide
$quotes = db()->prepare('SELECT id, number, status, total, currency FROM mf_quotes WHERE client_id = ? ORDER BY created_at DESC');
$quotes->execute([$id]);
$quotes = $quotes->fetchAll();
$invoices = db()->prepare('SELECT id, number, status, total, currency FROM mf_invoices WHERE client_id = ? ORDER BY created_at DESC');
$invoices->execute([$id]);
$invoices = $invoices->fetchAll();

$pageTitle = 'Modifier le client';
$activeNav = 'clients';
include __DIR__ . '/../includes/layout-head.php';
?>

<?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>
<form method="post" novalidate>
  <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
      <div><h2 class="admin-card-title">Identité</h2><p class="admin-card-desc">Nom et entreprise</p></div>
    </div>
    <div class="admin-field">
      <label>Nom complet *</label>
      <input type="text" name="name" required value="<?php echo htmlspecialchars($values['name']); ?>">
    </div>
    <div class="admin-field">
      <label>Entreprise</label>
      <input type="text" name="company" value="<?php echo htmlspecialchars($values['company'] ?? ''); ?>">
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
      <div><h2 class="admin-card-title">Coordonnées</h2><p class="admin-card-desc">Pour le contacter</p></div>
    </div>
    <div class="admin-form-row">
      <div class="admin-field">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($values['email'] ?? ''); ?>">
      </div>
      <div class="admin-field">
        <label>Téléphone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($values['phone'] ?? ''); ?>">
      </div>
    </div>
    <div class="admin-field">
      <label>Adresse</label>
      <input type="text" name="address" value="<?php echo htmlspecialchars($values['address'] ?? ''); ?>">
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-head">
      <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 14l2 2 4-4"/></svg></span>
      <div><h2 class="admin-card-title">Notes internes</h2><p class="admin-card-desc">Optionnel</p></div>
    </div>
    <div class="admin-field">
      <textarea name="notes"><?php echo htmlspecialchars($values['notes'] ?? ''); ?></textarea>
    </div>
  </div>

  <div class="admin-form-actions">
    <button type="submit" class="btn-admin btn-admin-primary">Enregistrer</button>
    <a href="/clients/" class="btn-admin btn-admin-ghost">Retour</a>
  </div>
</form>

<div class="admin-card">
  <div class="admin-card-head">
    <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
    <div><h2 class="admin-card-title">Zone de danger</h2><p class="admin-card-desc">Action irréversible</p></div>
  </div>
  <form method="post" action="/clients/supprimer.php" data-confirm="Supprimer définitivement ce client ?">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <button type="submit" class="btn-admin btn-admin-danger">Supprimer ce client</button>
  </form>
</div>

<?php if ($quotes || $invoices) { ?>
<div class="admin-card">
  <div class="admin-card-head" style="margin-bottom:14px;">
    <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 13h6M9 17h6"/></svg></span>
    <h2 class="admin-card-title">Documents liés</h2>
  </div>
  <?php foreach ($quotes as $q) { ?>
    <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(11,13,14,0.07);">
      <a href="/devis/voir.php?id=<?php echo $q['id']; ?>">Devis <?php echo htmlspecialchars($q['number']); ?></a>
      <span><?php echo number_format($q['total'], 0, ',', ' ') . ' ' . $q['currency']; ?></span>
    </div>
  <?php } ?>
  <?php foreach ($invoices as $inv) { ?>
    <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(11,13,14,0.07);">
      <a href="/factures/voir.php?id=<?php echo $inv['id']; ?>">Facture <?php echo htmlspecialchars($inv['number']); ?></a>
      <span><?php echo number_format($inv['total'], 0, ',', ' ') . ' ' . $inv['currency']; ?></span>
    </div>
  <?php } ?>
</div>
<?php } ?>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
