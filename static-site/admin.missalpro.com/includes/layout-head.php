<?php
/**
 * Expects (optional): $pageTitle, $activeNav (one of: dashboard, planning, devis, factures,
 * finances, clients, projets, formulaires, membres, parametres, compte)
 * Requires auth.php to already be included and require_login() already called by the page.
 */
$user = current_user();
$activeNav = $activeNav ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars(($pageTitle ?? 'Tableau de bord') . ' — Missal Studio'); ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@200;300;400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Saira+Semi+Condensed:wght@100;200;300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/admin.css">
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="admin-sidebar" data-admin-sidebar="1">
    <div class="admin-sidebar-top">
      <a href="/" class="admin-logo">MISSAL <span>Studio</span></a>
      <button type="button" class="admin-sidebar-close" data-admin-sidebar-close="1" aria-label="Fermer le menu">&times;</button>
    </div>
    <nav class="admin-nav">
      <a href="/" class="<?php echo $activeNav === 'dashboard' ? 'active' : ''; ?>">Tableau de bord</a>
      <a href="/planning/" class="<?php echo $activeNav === 'planning' ? 'active' : ''; ?>">Planning</a>
      <a href="/devis/" class="<?php echo $activeNav === 'devis' ? 'active' : ''; ?>">Devis</a>
      <a href="/factures/" class="<?php echo $activeNav === 'factures' ? 'active' : ''; ?>">Factures</a>
      <a href="/finances.php" class="<?php echo $activeNav === 'finances' ? 'active' : ''; ?>">Finances</a>
      <a href="/clients/" class="<?php echo $activeNav === 'clients' ? 'active' : ''; ?>">Clients</a>
      <a href="/projets/" class="<?php echo $activeNav === 'projets' ? 'active' : ''; ?>">Projets</a>
      <a href="/formulaires/" class="<?php echo $activeNav === 'formulaires' ? 'active' : ''; ?>">Formulaires</a>
      <a href="/compte.php" class="<?php echo $activeNav === 'compte' ? 'active' : ''; ?>">Mon compte</a>
      <?php if (is_admin()) { ?>
      <a href="/membres/" class="<?php echo $activeNav === 'membres' ? 'active' : ''; ?>">Membres</a>
      <a href="/parametres.php" class="<?php echo $activeNav === 'parametres' ? 'active' : ''; ?>">Paramètres</a>
      <?php } ?>
    </nav>
    <div class="admin-sidebar-user">
      <div class="admin-user-card">
        <span class="admin-user-name"><?php echo htmlspecialchars($user['name']); ?></span>
        <span class="admin-user-role"><?php echo $user['role'] === 'admin' ? 'Administrateur' : 'Membre'; ?></span>
      </div>
      <form method="post" action="/logout.php">
        <button type="submit" class="admin-logout-btn">Se déconnecter</button>
      </form>
    </div>
  </aside>
  <div class="admin-sidebar-overlay" data-admin-sidebar-overlay="1"></div>

  <div class="admin-main">
    <?php if ($activeNav === 'dashboard') {
      $nameParts = preg_split('/\s+/', trim($user['name']));
      $initials = mb_strtoupper(mb_substr($nameParts[0] ?? '', 0, 1) . mb_substr(end($nameParts), 0, 1));
      $avatarPath = db()->prepare('SELECT avatar_path FROM mf_members WHERE id = ?');
      $avatarPath->execute([$user['id']]);
      $avatarPath = $avatarPath->fetchColumn();
    ?>
    <header class="admin-greeting">
      <div class="admin-greeting-row">
        <button type="button" class="admin-menu-btn admin-menu-btn-dark" data-admin-menu-toggle="1" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
        <h1 class="admin-greeting-title">Bonjour,<br><span><?php echo htmlspecialchars($user['name']); ?></span></h1>
      </div>
      <div class="admin-greeting-avatar">
        <?php if ($avatarPath) { ?>
          <img src="<?php echo htmlspecialchars(public_base_url() . $avatarPath); ?>" alt="">
        <?php } else { ?>
          <?php echo htmlspecialchars($initials); ?>
        <?php } ?>
      </div>
    </header>
    <?php } else { ?>
    <header class="admin-hero">
      <button type="button" class="admin-menu-btn" data-admin-menu-toggle="1" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
      <div class="admin-hero-body">
        <span class="admin-hero-eyebrow">Missal Studio — Gestion</span>
        <h1 class="admin-page-title"><?php echo htmlspecialchars($pageTitle ?? 'Tableau de bord'); ?></h1>
      </div>
    </header>
    <?php } ?>
    <main class="admin-content">
