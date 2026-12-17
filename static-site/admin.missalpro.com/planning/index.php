<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_login();

$selectedDate = $_GET['date'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate) || !strtotime($selectedDate)) {
  $selectedDate = date('Y-m-d');
}

$clients = db()->query('SELECT id, name FROM mf_clients ORDER BY name ASC')->fetchAll();
$projects = db()->query('SELECT id, title FROM mf_projects ORDER BY title ASC')->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $title = trim($_POST['title'] ?? '');
  $type = in_array($_POST['type'] ?? '', array_keys(EVENT_TYPE_LABELS), true) ? $_POST['type'] : 'tache';
  $eventDate = $_POST['event_date'] ?? $selectedDate;
  $eventTime = trim($_POST['event_time'] ?? '');
  $duration = (int) ($_POST['duration_minutes'] ?? 0);
  $clientId = ($_POST['client_id'] ?? '') !== '' ? (int) $_POST['client_id'] : null;
  $projectId = ($_POST['project_id'] ?? '') !== '' ? (int) $_POST['project_id'] : null;
  $notes = trim($_POST['notes'] ?? '');

  if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDate) || !strtotime($eventDate)) {
    $eventDate = $selectedDate;
  }

  if ($title === '') {
    $error = 'Le titre est requis.';
    $selectedDate = $eventDate;
  } else {
    $stmt = db()->prepare('INSERT INTO mf_events (title, type, event_date, event_time, duration_minutes, client_id, project_id, notes, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$title, $type, $eventDate, $eventTime ?: null, $duration ?: null, $clientId, $projectId, $notes ?: null, current_user()['id']]);
    header('Location: /planning/?date=' . urlencode($eventDate));
    exit;
  }
}

$monday = date('Y-m-d', strtotime('monday this week', strtotime($selectedDate)));
$weekDays = [];
for ($i = 0; $i < 7; $i++) {
  $weekDays[] = date('Y-m-d', strtotime($monday . " +{$i} days"));
}
$prevWeek = date('Y-m-d', strtotime($selectedDate . ' -7 days'));
$nextWeek = date('Y-m-d', strtotime($selectedDate . ' +7 days'));

$moisFr = [1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril', 5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août', 9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'];
$joursFr = [1 => 'Lun', 2 => 'Mar', 3 => 'Mer', 4 => 'Jeu', 5 => 'Ven', 6 => 'Sam', 7 => 'Dim'];
$joursFrLong = [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 7 => 'Dimanche'];

$ts = strtotime($selectedDate);
$selectedDayLabel = $joursFrLong[(int) date('N', $ts)] . ' ' . (int) date('j', $ts) . ' ' . mb_strtolower($moisFr[(int) date('n', $ts)]);
$monthLabel = $moisFr[(int) date('n', $ts)] . ' ' . date('Y', $ts);

$events = db()->prepare('SELECT e.*, c.name AS client_name, p.title AS project_title FROM mf_events e LEFT JOIN mf_clients c ON c.id = e.client_id LEFT JOIN mf_projects p ON p.id = e.project_id WHERE e.event_date = ? ORDER BY (e.event_time IS NULL), e.event_time ASC, e.id ASC');
$events->execute([$selectedDate]);
$events = $events->fetchAll();

$pageTitle = 'Planning';
$activeNav = 'planning';
include __DIR__ . '/../includes/layout-head.php';
?>

<header class="admin-finance-hero" style="margin-bottom:24px;">
  <span class="admin-hero-eyebrow">» Planning</span>
  <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;">
    <div>
      <h1 class="admin-planning-title">Votre <span>agenda</span></h1>
      <p style="color:rgba(238,241,242,0.6);font-size:13px;margin:4px 0 0;position:relative;z-index:1;"><?php echo htmlspecialchars($monthLabel); ?></p>
    </div>
    <div style="display:flex;gap:8px;position:relative;z-index:1;">
      <a href="/planning/?date=<?php echo urlencode($prevWeek); ?>" class="btn-admin btn-admin-ghost btn-admin-sm" style="color:#fff;border-color:rgba(238,241,242,0.3);">&larr;</a>
      <a href="/planning/?date=<?php echo urlencode($nextWeek); ?>" class="btn-admin btn-admin-ghost btn-admin-sm" style="color:#fff;border-color:rgba(238,241,242,0.3);">&rarr;</a>
    </div>
  </div>

  <div class="admin-day-strip">
    <?php foreach ($weekDays as $d) { $dts = strtotime($d); ?>
      <a href="/planning/?date=<?php echo urlencode($d); ?>" class="admin-day <?php echo $d === $selectedDate ? 'active' : ''; ?>">
        <span class="admin-day-label"><?php echo $joursFr[(int) date('N', $dts)]; ?></span>
        <span class="admin-day-number"><?php echo (int) date('j', $dts); ?></span>
      </a>
    <?php } ?>
  </div>

  <button type="button" class="btn-admin btn-admin-primary" style="width:100%;justify-content:center;" data-planning-toggle>+ Planifier un événement</button>
</header>

<?php if ($error) { ?><div class="admin-error-box"><?php echo htmlspecialchars($error); ?></div><?php } ?>

<div data-planning-form <?php echo $error ? '' : 'hidden'; ?>>
  <form method="post" novalidate>
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

    <div class="admin-card">
      <div class="admin-card-head">
        <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
        <div><h2 class="admin-card-title">Titre &amp; Type</h2><p class="admin-card-desc">Planifier un événement</p></div>
      </div>
      <div class="admin-field">
        <label>Titre</label>
        <input type="text" name="title" required placeholder="Ex. Appel brief avec Awa Diop">
      </div>
      <div class="admin-field">
        <label>Type</label>
        <div class="admin-choice-group" data-choice-group>
          <?php foreach (EVENT_TYPE_LABELS as $val => $label) { ?>
            <button type="button" class="admin-choice-btn <?php echo $val === 'tache' ? 'active' : ''; ?>" data-choice-value="<?php echo $val; ?>"><?php echo $label; ?></button>
          <?php } ?>
        </div>
        <input type="hidden" name="type" data-choice-hidden value="tache">
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-head">
        <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
        <div><h2 class="admin-card-title">Date &amp; Durée</h2><p class="admin-card-desc">Quand est-ce que ça se passe</p></div>
      </div>
      <div class="admin-form-row">
        <div class="admin-field">
          <label>Date</label>
          <input type="date" name="event_date" value="<?php echo htmlspecialchars($selectedDate); ?>">
        </div>
        <div class="admin-field">
          <label>Heure (optionnel)</label>
          <input type="time" name="event_time">
        </div>
      </div>
      <div class="admin-field" style="max-width:200px;">
        <label>Durée</label>
        <select name="duration_minutes">
          <option value="">—</option>
          <?php foreach (EVENT_DURATION_OPTIONS as $minutes => $label) { ?>
            <option value="<?php echo $minutes; ?>" <?php echo $minutes === 60 ? 'selected' : ''; ?>><?php echo $label; ?></option>
          <?php } ?>
        </select>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-head">
        <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
        <div><h2 class="admin-card-title">Client &amp; Projet</h2><p class="admin-card-desc">Optionnel</p></div>
      </div>
      <div class="admin-form-row">
        <div class="admin-field">
          <label>Client (optionnel)</label>
          <select name="client_id">
            <option value="">— Aucun —</option>
            <?php foreach ($clients as $c) { ?>
              <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="admin-field">
          <label>Projet (optionnel)</label>
          <select name="project_id">
            <option value="">— Aucun —</option>
            <?php foreach ($projects as $p) { ?>
              <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['title']); ?></option>
            <?php } ?>
          </select>
        </div>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-head">
        <span class="admin-card-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 14l2 2 4-4"/></svg></span>
        <div><h2 class="admin-card-title">Notes</h2><p class="admin-card-desc">Optionnel</p></div>
      </div>
      <div class="admin-field">
        <textarea name="notes" placeholder="Lien de visio, points à préparer…"></textarea>
      </div>
    </div>

    <div class="admin-form-actions">
      <button type="submit" class="btn-admin btn-admin-primary">Planifier</button>
      <button type="button" class="btn-admin btn-admin-ghost" data-planning-toggle>Annuler</button>
    </div>
  </form>
</div>

<div class="admin-card">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
    <h2 class="admin-card-title" style="margin:0;"><?php echo htmlspecialchars(ucfirst($selectedDayLabel)); ?></h2>
    <span class="admin-pill admin-pill-accent"><?php echo count($events); ?> événement<?php echo count($events) > 1 ? 's' : ''; ?></span>
  </div>

  <?php if (!$events) { ?>
    <div class="admin-empty">
      <span class="admin-empty-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
      Rien de prévu ce jour-là.<br>
      <button type="button" class="btn-admin btn-admin-primary" style="margin-top:14px;" data-planning-toggle>+ Ajouter</button>
    </div>
  <?php } else { ?>
    <div class="admin-event-list">
      <?php foreach ($events as $ev) { ?>
        <div class="admin-event-item">
          <span class="admin-event-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo EVENT_TYPE_ICONS[$ev['type']]; ?></svg></span>
          <div class="admin-event-body">
            <h3 class="admin-event-title"><?php echo htmlspecialchars($ev['title']); ?></h3>
            <div class="admin-event-meta">
              <span><?php echo htmlspecialchars(EVENT_TYPE_LABELS[$ev['type']]); ?></span>
              <?php if ($ev['event_time']) { ?><span>· <?php echo substr($ev['event_time'], 0, 5); ?></span><?php } ?>
              <?php if ($ev['duration_minutes']) { ?><span>· <?php echo EVENT_DURATION_OPTIONS[$ev['duration_minutes']] ?? ($ev['duration_minutes'] . ' min'); ?></span><?php } ?>
              <?php if ($ev['client_name']) { ?><span>· Client : <?php echo htmlspecialchars($ev['client_name']); ?></span><?php } ?>
              <?php if ($ev['project_title']) { ?><span>· Projet : <?php echo htmlspecialchars($ev['project_title']); ?></span><?php } ?>
            </div>
            <?php if ($ev['notes']) { ?><div class="admin-event-notes"><?php echo nl2br(htmlspecialchars($ev['notes'])); ?></div><?php } ?>
          </div>
          <div class="admin-event-actions">
            <form method="post" action="/planning/supprimer.php" data-confirm="Supprimer cet événement ?">
              <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
              <input type="hidden" name="id" value="<?php echo $ev['id']; ?>">
              <input type="hidden" name="date" value="<?php echo htmlspecialchars($selectedDate); ?>">
              <button type="submit" aria-label="Supprimer"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6"/></svg></button>
            </form>
          </div>
        </div>
      <?php } ?>
    </div>
  <?php } ?>
</div>

<?php include __DIR__ . '/../includes/layout-foot.php'; ?>
