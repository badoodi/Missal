<?php
/**
 * Expects (optional): $pageTitle, $activeNav (one of: dashboard, planning, devis, factures,
 * finances, clients, projets, formulaires, membres, parametres, compte)
 * Requires auth.php to already be included and require_login() already called by the page.
 */
require_once __DIR__ . '/helpers.php';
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
    <?php
    $navIcons = [
      'dashboard' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
      'planning' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
      'devis' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 13h6M9 17h6"/>',
      'factures' => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
      'finances' => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
      'clients' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
      'projets' => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
      'formulaires' => '<path d="M9 11l2 2 4-4"/><rect x="3" y="3" width="18" height="18" rx="2"/>',
      'compte' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/>',
      'membres' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
      'parametres' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
    ];
    if (!function_exists('nav_icon')) {
      function nav_icon(string $key, array $icons): string {
        return '<span class="admin-nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $icons[$key] . '</svg></span>';
      }
    }
    ?>
    <nav class="admin-nav">
      <a href="/" class="<?php echo $activeNav === 'dashboard' ? 'active' : ''; ?>"><?php echo nav_icon('dashboard', $navIcons); ?><span class="admin-nav-label">Tableau de bord</span></a>
      <a href="/planning/" class="<?php echo $activeNav === 'planning' ? 'active' : ''; ?>"><?php echo nav_icon('planning', $navIcons); ?><span class="admin-nav-label">Planning</span></a>
      <a href="/devis/" class="<?php echo $activeNav === 'devis' ? 'active' : ''; ?>"><?php echo nav_icon('devis', $navIcons); ?><span class="admin-nav-label">Devis</span></a>
      <a href="/factures/" class="<?php echo $activeNav === 'factures' ? 'active' : ''; ?>"><?php echo nav_icon('factures', $navIcons); ?><span class="admin-nav-label">Factures</span></a>
      <a href="/finances.php" class="<?php echo $activeNav === 'finances' ? 'active' : ''; ?>"><?php echo nav_icon('finances', $navIcons); ?><span class="admin-nav-label">Finances</span></a>
      <a href="/clients/" class="<?php echo $activeNav === 'clients' ? 'active' : ''; ?>"><?php echo nav_icon('clients', $navIcons); ?><span class="admin-nav-label">Clients</span></a>
      <a href="/projets/" class="<?php echo $activeNav === 'projets' ? 'active' : ''; ?>"><?php echo nav_icon('projets', $navIcons); ?><span class="admin-nav-label">Projets</span></a>
      <a href="/formulaires/" class="<?php echo $activeNav === 'formulaires' ? 'active' : ''; ?>"><?php echo nav_icon('formulaires', $navIcons); ?><span class="admin-nav-label">Formulaires</span></a>
      <a href="/compte.php" class="<?php echo $activeNav === 'compte' ? 'active' : ''; ?>"><?php echo nav_icon('compte', $navIcons); ?><span class="admin-nav-label">Mon compte</span></a>
      <?php if (is_admin()) { ?>
      <a href="/membres/" class="<?php echo $activeNav === 'membres' ? 'active' : ''; ?>"><?php echo nav_icon('membres', $navIcons); ?><span class="admin-nav-label">Membres</span></a>
      <a href="/parametres.php" class="<?php echo $activeNav === 'parametres' ? 'active' : ''; ?>"><?php echo nav_icon('parametres', $navIcons); ?><span class="admin-nav-label">Paramètres</span></a>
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
    <?php
      $nameParts = preg_split('/\s+/', trim($user['name']));
      $initials = mb_strtoupper(mb_substr($nameParts[0] ?? '', 0, 1) . mb_substr(end($nameParts), 0, 1));
      $avatarPath = db()->prepare('SELECT avatar_path FROM mf_members WHERE id = ?');
      $avatarPath->execute([$user['id']]);
      $avatarPath = $avatarPath->fetchColumn();
    ?>
    <?php if ($activeNav === 'dashboard') { ?>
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
      <div class="admin-greeting-avatar admin-hero-avatar">
        <?php if ($avatarPath) { ?>
          <img src="<?php echo htmlspecialchars(public_base_url() . $avatarPath); ?>" alt="">
        <?php } else { ?>
          <?php echo htmlspecialchars($initials); ?>
        <?php } ?>
      </div>
    </header>
    <?php } ?>
    <main class="admin-content">
