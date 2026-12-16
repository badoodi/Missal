<?php
/**
 * Expects $project to be set before include:
 * slug, title, categoryFr, categoryEn, year, location, heroCaption, heroA, heroB,
 * descFr, descEn, meta: [ [labelFr, labelEn, valueFr, valueEn?] ... ],
 * details: [ [captionFr, a, b] ... ]
 */
$title = $project['title'] . ' — Missal Studio';
$description = $project['descFr'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<?php include __DIR__ . '/head.php'; ?>
</head>
<body>
<?php $headerLight = true; include __DIR__ . '/header.php'; ?>

<main style="padding:150px 40px 100px;">
  <div class="mobile-inset" style="display:flex;flex-direction:column;gap:22px;max-width:1100px;">
    <div class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent);" data-en="<?php echo htmlspecialchars($project['categoryEn'] . ' — ' . $project['location'] . ' — ' . $project['year']); ?>"><?php echo htmlspecialchars($project['categoryFr'] . ' — ' . $project['location'] . ' — ' . $project['year']); ?></div>
    <h1 class="saira" style="margin:0;font-weight:400;font-size:clamp(40px,7vw,108px);line-height:0.95;letter-spacing:-0.035em;"><?php echo htmlspecialchars($project['title']); ?></h1>
    <p style="margin:0;max-width:560px;font-size:17px;line-height:1.6;font-weight:300;color:var(--ink-68);" data-en="<?php echo htmlspecialchars($project['descEn']); ?>"><?php echo htmlspecialchars($project['descFr']); ?></p>
  </div>

  <div data-reveal="1" style="position:relative;margin-top:60px;aspect-ratio:16/9;overflow:hidden;">
    <?php if (!empty($project['heroImage'])) { ?>
      <img src="<?php echo htmlspecialchars($project['heroImage']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;">
    <?php } else { ?>
      <div class="stripes" style="background:repeating-linear-gradient(115deg,<?php echo $project['heroA']; ?> 0 14px,<?php echo $project['heroB']; ?> 14px 28px);">
        <div class="placeholder-centered"><span class="placeholder-label"><?php echo htmlspecialchars($project['heroCaption']); ?></span></div>
      </div>
    <?php } ?>
  </div>

  <div class="mobile-inset" style="margin-top:70px;display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:40px;border-top:1px solid rgba(11,13,14,0.12);padding-top:34px;">
    <?php foreach ($project['meta'] as $item) { ?>
      <div data-reveal="1" style="display:flex;flex-direction:column;gap:8px;">
        <span class="mono" style="font-size:10px;letter-spacing:0.16em;text-transform:uppercase;color:var(--ink-45);" data-en="<?php echo htmlspecialchars($item[1]); ?>"><?php echo htmlspecialchars($item[0]); ?></span>
        <span style="font-size:17px;font-weight:300;" data-en="<?php echo htmlspecialchars($item[3] ?? $item[2]); ?>"><?php echo htmlspecialchars($item[2]); ?></span>
      </div>
    <?php } ?>
  </div>

  <div style="margin-top:60px;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;">
    <?php foreach ($project['details'] as $d) { ?>
      <?php if (!empty($d[3])) { ?>
        <div data-reveal="1" style="position:relative;aspect-ratio:3/4;overflow:hidden;">
          <img src="<?php echo htmlspecialchars($d[3]); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;">
        </div>
      <?php } else { ?>
        <div data-reveal="1" style="aspect-ratio:3/4;background:repeating-linear-gradient(115deg,<?php echo $d[1]; ?> 0 12px,<?php echo $d[2]; ?> 12px 24px);display:flex;align-items:flex-end;padding:16px;">
          <span class="placeholder-label"><?php echo htmlspecialchars($d[0]); ?></span>
        </div>
      <?php } ?>
    <?php } ?>
  </div>

  <a href="/#projets" data-back-link="1" class="mono mobile-inset" style="display:inline-block;margin-top:70px;font-size:11px;letter-spacing:0.16em;text-transform:uppercase;border-bottom:1px solid rgba(11,13,14,0.3);padding-bottom:4px;" data-en="← All projects">← Tous les projets</a>
</main>

<?php include __DIR__ . '/footer.php'; ?>
<script src="/assets/js/main.js"></script>
</body>
</html>
