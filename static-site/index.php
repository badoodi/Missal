<!DOCTYPE html>
<html lang="fr">
<head>
<?php $title = "Missal Studio — Architecture, digital & design industriel"; $description = "Studio basé à Dakar. Architecture, produits numériques et design industriel — une seule ligne de pensée."; include __DIR__ . '/partials/head.php'; ?>
</head>
<body data-scan-light="1">
<?php $headerLight = false; include __DIR__ . '/partials/header.php'; ?>

<main id="top">

  <!-- Hero -->
  <section class="hero">
    <div class="hero-slot" data-heroslot="1">
      <div class="stripes" style="background:repeating-linear-gradient(115deg,#1e2325 0 14px,#262c2e 14px 28px);">
        <div class="placeholder-centered"><span class="placeholder-label">vidéo hero — déposer .mp4</span></div>
      </div>
      <video class="hero-video" data-herovideo="1" muted loop playsinline autoplay preload="auto"
        data-sources="/uploads/hero-1.mp4,/uploads/hero-2.mp4,/uploads/hero-3.mp4"
        style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity 700ms ease;"></video>
      <div style="position:absolute;inset:0;background:linear-gradient(to bottom, rgba(11,13,14,0.42) 0%, rgba(11,13,14,0.12) 38%, rgba(11,13,14,0.66) 100%);"></div>
    </div>
    <div class="hero-inner" data-heroinner="1">
      <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:48px;flex-wrap:wrap;">
        <div style="display:flex;flex-direction:column;gap:22px;max-width:900px;">
          <div class="mono" style="font-size:11px;letter-spacing:0.22em;text-transform:uppercase;color:var(--accent-light);" data-en="Dakar — Creative Lab — Since 2019">Dakar — Creative Lab — Depuis 2019</div>
          <h1 class="saira" style="margin:0;font-weight:100;font-size:clamp(44px,8.2vw,138px);line-height:0.92;letter-spacing:0.1em;">Missal Studio</h1>
          <p style="margin:0;max-width:460px;font-size:16px;line-height:1.55;font-weight:300;color:rgba(238,241,242,0.82);" data-en="We design spaces, objects and interfaces. One studio, three disciplines, a single line of thought.">Nous créons des espaces, des objets et des interfaces. Un studio, trois disciplines, une seule ligne de pensée.</p>
        </div>
        <div class="mono" style="display:flex;flex-direction:column;gap:8px;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:rgba(238,241,242,0.65);">
          <span data-en="Scroll">Défiler</span>
          <div style="width:1px;height:62px;background:rgba(238,241,242,0.25);overflow:hidden;position:relative;">
            <div style="position:absolute;inset:0;background:var(--accent-light);animation:mline 2.2s linear infinite;"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Approach -->
  <section data-light-section="1" style="padding:140px 40px 120px;background:var(--bg);">
    <div class="stack-mobile" style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.6fr);gap:60px;align-items:start;">
      <div data-reveal="1" class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent);" data-en="01 — Approach">01 — Approche</div>
      <p data-reveal="1" style="margin:0;font-size:clamp(22px,2.6vw,40px);line-height:1.24;font-weight:200;letter-spacing:-0.02em;" data-en="Combining form and function, we bring order to chaos.">Allier forme et fonctionnalité, nous apportons de l'ordre au chaos.</p>
    </div>
  </section>

  <div id="expertises"></div>

  <!-- Expertise 1 — Architecture -->
  <section class="expertise-section" data-scroll-section="1">
    <div class="expertise-sticky">
      <div class="expertise-stage" data-stage="1">
        <div class="stripes" style="background:repeating-linear-gradient(115deg,#1e2325 0 14px,#262c2e 14px 28px);">
          <div class="placeholder-centered"><span class="placeholder-label">vidéo — architecture</span></div>
        </div>
        <video data-bgvideo="1" muted loop playsinline autoplay preload="auto" src="/uploads/video/architecture-bg.mp4"
          style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity 700ms ease;"></video>
        <div class="expertise-mediaslot" data-mediaslot="1"><span class="placeholder-label" data-media-caption-el="1"></span></div>
        <div style="position:absolute;inset:0;background:linear-gradient(to bottom, rgba(11,13,14,0.2), rgba(11,13,14,0.62));"></div>
      </div>
      <div class="expertise-caption" data-caption="1">
        <div style="align-self:end;display:flex;flex-direction:column;gap:18px;">
          <div class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent-light);">01 / 03</div>
          <h2 class="saira" style="margin:0;font-weight:100;font-size:clamp(38px,6.4vw,104px);line-height:0.95;letter-spacing:0.1em;text-transform:uppercase;">Architecture</h2>
        </div>
        <div style="align-self:end;display:flex;flex-direction:column;gap:24px;padding-bottom:10px;">
          <p class="expertise-desc" style="margin:0;max-width:420px;font-size:16px;line-height:1.6;font-weight:300;color:rgba(238,241,242,0.82);" data-en="Residential, cultural and commercial buildings. From the first sketch to site supervision.">Logements, équipements culturels, projets commerciaux. Du premier croquis au suivi de chantier.</p>
          <div class="chip-row" style="display:flex;flex-wrap:wrap;gap:8px;">
            <button type="button" class="chip-dark" data-media="1" data-media-caption="plan-masse — villa ngor" data-media-a="#23282a" data-media-b="#2c3134" data-en="Master plan">Plan-masse</button>
            <button type="button" class="chip-dark" data-media="1" data-media-caption="concours — centre culturel de saint-louis" data-media-a="#1f2426" data-media-b="#282e30">Concours</button>
            <button type="button" class="chip-dark" data-media="1" data-media-caption="image 3d — patio, lumière 17 h" data-media-a="#252a2c" data-media-b="#2e3336" data-en="3D imaging">Images 3D</button>
            <button type="button" class="chip-dark" data-media="1" data-media-caption="chantier — semaine 34" data-media-a="#212729" data-media-b="#2a3033" data-en="Site supervision">Suivi de chantier</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Expertise 2 — Digital -->
  <section class="expertise-section" data-scroll-section="1">
    <div class="expertise-sticky">
      <div class="expertise-stage" data-stage="1">
        <div class="stripes" style="background:repeating-linear-gradient(115deg,#1c2325 0 14px,#242b2d 14px 28px);">
          <div class="placeholder-centered"><span class="placeholder-label">vidéo — digital</span></div>
        </div>
        <div class="expertise-mediaslot" data-mediaslot="1"><span class="placeholder-label" data-media-caption-el="1"></span></div>
        <div style="position:absolute;inset:0;background:linear-gradient(to bottom, rgba(11,13,14,0.2), rgba(11,13,14,0.62));"></div>
      </div>
      <div class="expertise-caption" data-caption="1">
        <div style="align-self:end;display:flex;flex-direction:column;gap:18px;">
          <div class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent-light);">02 / 03</div>
          <h2 class="saira" style="margin:0;font-weight:100;font-size:clamp(38px,6.4vw,104px);line-height:0.95;letter-spacing:0.1em;text-transform:uppercase;">Web &amp; apps</h2>
        </div>
        <div style="align-self:end;display:flex;flex-direction:column;gap:24px;padding-bottom:10px;">
          <p class="expertise-desc" style="margin:0;max-width:420px;font-size:16px;line-height:1.6;font-weight:300;color:rgba(238,241,242,0.82);" data-en="Mobile apps and websites. Interfaces built like buildings: structure first, surface after.">Applications mobiles et sites web. Des interfaces construites comme des bâtiments : la structure d'abord, la surface ensuite.</p>
          <div class="chip-row" style="display:flex;flex-wrap:wrap;gap:8px;">
            <button type="button" class="chip-dark" data-media="1" data-media-caption="écrans — teranga pay, ios" data-media-a="#1c2325" data-media-b="#252c2e">iOS / Android</button>
            <button type="button" class="chip-dark" data-media="1" data-media-caption="maquette — site missal, desktop" data-media-a="#1f2628" data-media-b="#282f31">Web design</button>
            <button type="button" class="chip-dark" data-media="1" data-media-caption="design system — 68 composants" data-media-a="#22292b" data-media-b="#2b3234">Design system</button>
            <button type="button" class="chip-dark" data-media="1" data-media-caption="prototype — parcours de paiement" data-media-a="#1e2527" data-media-b="#272e30">Prototypage</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Expertise 3 — Design industriel -->
  <section class="expertise-section" data-scroll-section="1">
    <div class="expertise-sticky">
      <div class="expertise-stage" data-stage="1">
        <div class="stripes" style="background:repeating-linear-gradient(115deg,#222624 0 14px,#2a2f2c 14px 28px);">
          <div class="placeholder-centered"><span class="placeholder-label">vidéo — design industriel</span></div>
        </div>
        <video data-bgvideo="1" muted loop playsinline autoplay preload="auto" src="/uploads/video/design-industriel-bg.mp4"
          style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity 700ms ease;"></video>
        <div class="expertise-mediaslot" data-mediaslot="1"><span class="placeholder-label" data-media-caption-el="1"></span></div>
        <div style="position:absolute;inset:0;background:linear-gradient(to bottom, rgba(11,13,14,0.2), rgba(11,13,14,0.62));"></div>
      </div>
      <div class="expertise-caption" data-caption="1">
        <div style="align-self:end;display:flex;flex-direction:column;gap:18px;">
          <div class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent-light);">03 / 03</div>
          <h2 class="saira" style="margin:0;font-weight:100;font-size:clamp(34px,6.4vw,104px);line-height:0.95;letter-spacing:0.1em;text-transform:uppercase;" data-en="Industrial design">Design industriel</h2>
        </div>
        <div style="align-self:end;display:flex;flex-direction:column;gap:24px;padding-bottom:10px;">
          <p class="expertise-desc" style="margin:0;max-width:420px;font-size:16px;line-height:1.6;font-weight:300;color:rgba(238,241,242,0.82);" data-en="Furniture, equipment, packaging. Objects drawn for local production.">Mobilier, équipements, packaging. Des objets dessinés pour une production locale.</p>
          <div class="chip-row" style="display:flex;flex-wrap:wrap;gap:8px;">
            <button type="button" class="chip-dark" data-media="1" data-media-caption="produit — lampe dëkk, 3 finitions" data-media-a="#242826" data-media-b="#2d312e" data-en="Product design">Produit</button>
            <button type="button" class="chip-dark" data-media="1" data-media-caption="mobilier — assise sahel, rotin tressé" data-media-a="#212523" data-media-b="#2a2e2b" data-en="Furniture">Mobilier</button>
            <button type="button" class="chip-dark" data-media="1" data-media-caption="packaging — gamme baobab" data-media-a="#262a28" data-media-b="#282e30">Packaging</button>
            <button type="button" class="chip-dark" data-media="1" data-media-caption="prototype — assise, itération 4" data-media-a="#1f2321" data-media-b="#282c29" data-en="Prototyping">Prototypage</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Projets récents -->
  <section id="projets" data-light-section="1" style="padding:130px 0 120px;background:var(--bg);border-top:1px solid rgba(11,13,14,0.12);">
    <div class="mobile-inset" style="display:flex;align-items:flex-end;justify-content:space-between;gap:32px;padding:0 40px;margin-bottom:48px;flex-wrap:wrap;">
      <div data-reveal="1" style="display:flex;flex-direction:column;gap:16px;">
        <div class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent);" data-en="02 — Selected work">02 — Sélection</div>
        <h2 class="saira" style="margin:0;font-weight:400;font-size:clamp(32px,4.4vw,66px);line-height:1;letter-spacing:-0.03em;" data-en="Recent projects">Projets récents</h2>
      </div>
      <div data-reveal="1" class="mono" style="font-size:10px;letter-spacing:0.16em;text-transform:uppercase;color:var(--ink-45);" data-en="Drag / scroll horizontally →">Faites défiler horizontalement →</div>
    </div>
    <div class="hs" data-hscroll="1">
      <?php
      $cards = [
        ["slug" => "villa-avalon", "title" => "Villa Avalon", "cat" => "Architecture", "catEn" => "Architecture", "year" => 2025, "cap" => "image — villa avalon", "a" => "#1e2325", "b" => "#262c2e", "img" => "/uploads/projects/villa-avalon-1.jpg"],
        ["slug" => "teranga-pay", "title" => "Teranga Pay", "cat" => "Digital", "catEn" => "Digital", "year" => 2025, "cap" => "image — app teranga", "a" => "#1c2325", "b" => "#242b2d"],
        ["slug" => "baobab-aibd", "title" => "Baobab AIBD", "cat" => "Industriel", "catEn" => "Industrial", "year" => 2024, "cap" => "image — assise sahel", "a" => "#222624", "b" => "#2a2f2c"],
        ["slug" => "thies-eden", "title" => "Thiès Eden", "cat" => "Architecture", "catEn" => "Architecture", "year" => 2024, "cap" => "image — thiès eden", "a" => "#202628", "b" => "#282e30"],
      ];
      foreach ($cards as $c) {
        echo '<a href="/projets/' . $c['slug'] . '/" data-reveal="1" style="flex:0 0 clamp(280px,34vw,500px);scroll-snap-align:start;display:block;box-shadow:0 22px 50px -28px rgba(11,13,14,0.35);">';
        echo '<div class="card-media" style="aspect-ratio:4/5;">';
        if (!empty($c['img'])) {
          echo '<img src="' . $c['img'] . '" alt="' . $c['title'] . '" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;">';
        } else {
          echo '<div class="stripes" style="background:repeating-linear-gradient(115deg,' . $c['a'] . ' 0 12px,' . $c['b'] . ' 12px 24px);"><div class="placeholder-centered"><span class="placeholder-label">' . $c['cap'] . '</span></div></div>';
        }
        echo '<div class="blur-veil-v"><div class="l1"></div><div class="l2"></div><div class="l3"></div><div class="grad"></div></div>';
        echo '<div class="card-caption">';
        echo '<span class="saira" style="font-size:22px;font-weight:400;letter-spacing:0.2em;text-transform:uppercase;">' . $c['title'] . '</span>';
        echo '<span class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:rgba(238,241,242,0.72);" data-en="' . $c['catEn'] . ' — ' . $c['year'] . '">' . $c['cat'] . ' — ' . $c['year'] . '</span>';
        echo '</div></div></a>';
      }
      ?>
    </div>
  </section>

  <!-- Inspirations -->
  <section id="inspirations" data-light-section="1" style="padding:120px 40px;background:var(--bg-alt);border-top:1px solid rgba(11,13,14,0.12);">
    <div class="stack-mobile" style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.6fr);gap:60px;align-items:start;">
      <div data-reveal="1" class="center-mobile-title" style="display:flex;flex-direction:column;gap:16px;">
        <div class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent);">03 — Inspirations</div>
        <h2 class="saira" style="margin:0;font-weight:400;font-size:clamp(28px,3.4vw,48px);line-height:1.05;letter-spacing:-0.03em;" data-en="Those who guide us">Ceux qui nous guident</h2>
      </div>
      <div class="inspiration-row" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:26px;">

        <div data-reveal="1" class="inspiration-card" style="box-shadow:0 22px 50px -28px rgba(11,13,14,0.35);">
          <div class="card-media" style="aspect-ratio:3/4;background:#0b0d0e;">
            <img src="/uploads/IMG_9067.jpeg" alt="Steve Jobs" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:50% 22%;display:block;">
            <div class="blur-veil-v tall"><div class="l1"></div><div class="l2"></div><div class="l3"></div><div class="grad"></div></div>
            <div class="card-caption" style="gap:12px;">
              <p style="margin:0;font-size:15px;line-height:1.5;font-weight:300;color:rgba(238,241,242,0.9);">« Ceux qui sont assez fous pour croire qu'ils peuvent changer le monde, sont les seuls qui y parviennent. »</p>
              <div class="divider-line" style="height:1px;background:rgba(238,241,242,0.3);"></div>
              <div class="name-row" style="display:flex;align-items:center;gap:10px;">
                <span class="author-name" style="font-size:22px;letter-spacing:-0.01em;"><span style="font-weight:200;text-transform:uppercase;letter-spacing:2px;">Steve</span> <span style="font-weight:600;text-transform:uppercase;letter-spacing:2px;">Jobs</span></span>
                <span style="width:17px;height:17px;border-radius:50%;background:var(--cream);color:var(--ink);font-size:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">✓</span>
              </div>
              <span class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:rgba(238,241,242,0.72);" data-en="Apple founder">Fondateur Apple</span>
            </div>
          </div>
        </div>

        <div data-reveal="1" class="inspiration-card" style="box-shadow:0 22px 50px -28px rgba(11,13,14,0.35);">
          <div class="card-media" style="aspect-ratio:3/4;background:#0b0d0e;">
            <img src="/uploads/IMG_9066.webp" alt="Jony Ive" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:50% 26%;display:block;">
            <div class="blur-veil-v tall"><div class="l1"></div><div class="l2"></div><div class="l3"></div><div class="grad"></div></div>
            <div class="card-caption" style="gap:12px;">
              <p style="margin:0;font-size:15px;line-height:1.5;font-weight:300;color:rgba(238,241,242,0.9);">« Best ideas come from quietest voices. »</p>
              <div class="divider-line" style="height:1px;background:rgba(238,241,242,0.3);"></div>
              <div class="name-row" style="display:flex;align-items:center;gap:10px;">
                <span class="author-name" style="font-size:22px;letter-spacing:-0.01em;"><span style="font-weight:200;text-transform:uppercase;letter-spacing:2px;">Jony</span> <span style="font-weight:600;text-transform:uppercase;letter-spacing:2px;">Ive</span></span>
                <span style="width:17px;height:17px;border-radius:50%;background:var(--cream);color:var(--ink);font-size:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">✓</span>
              </div>
              <span class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:rgba(238,241,242,0.72);" data-en="Former Apple design chief">Ex-chef Apple design</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Partenaires -->
  <section id="partenaires" data-light-section="1" style="padding:120px 40px;background:var(--bg);border-top:1px solid rgba(11,13,14,0.12);">
    <div class="stack-mobile" style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.6fr);gap:60px;align-items:start;">
      <div data-reveal="1" class="center-mobile-title" style="display:flex;flex-direction:column;gap:16px;">
        <div class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent);" data-en="04 — Partners">04 — Partenaires</div>
        <h2 class="saira" style="margin:0;font-weight:400;font-size:clamp(28px,3.4vw,48px);line-height:1.05;letter-spacing:-0.03em;" data-en="Our partners">Ils nous font confiance</h2>
      </div>
      <div class="partners-row" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:20px;">
        <div data-reveal="1" class="partner-item" style="min-width:0;display:flex;flex-direction:column;gap:14px;">
          <div class="partner-plate" style="position:relative;min-width:0;aspect-ratio:3/2;border:1px solid rgba(11,13,14,0.1);background:#080473;">
            <img src="/uploads/IMG_5025.jpeg" alt="Les Villas Blanches" style="position:absolute;inset:22px;width:calc(100% - 44px);height:calc(100% - 44px);object-fit:cover;display:block;">
          </div>
          <div style="display:flex;flex-direction:column;gap:4px;">
            <span class="partner-name" style="font-size:16px;font-weight:300;">Les Villas Blanches</span>
            <span class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:var(--ink-45);" data-en="Property development">Architecture &amp; construction</span>
          </div>
        </div>
        <div data-reveal="1" class="partner-item" style="min-width:0;display:flex;flex-direction:column;gap:14px;">
          <div class="partner-plate" style="position:relative;min-width:0;aspect-ratio:3/2;background:#fff;border:1px solid rgba(11,13,14,0.1);">
            <img src="/uploads/IMG_2135.jpeg" alt="Sheznou" style="position:absolute;inset:22px;width:calc(100% - 44px);height:calc(100% - 44px);object-fit:contain;display:block;">
          </div>
          <div style="display:flex;flex-direction:column;gap:4px;">
            <span class="partner-name" style="font-size:16px;font-weight:300;">Sheznou</span>
            <span class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:var(--ink-45);" data-en="Furniture &amp; craft">Mobilier d'intérieur</span>
          </div>
        </div>
        <div data-reveal="1" class="partner-item" style="min-width:0;display:flex;flex-direction:column;gap:14px;">
          <div class="partner-plate" style="position:relative;min-width:0;aspect-ratio:3/2;background:#fff;border:1px solid rgba(11,13,14,0.1);">
            <img src="/uploads/IMG_5436.png" alt="BudgIT Sénégal" style="position:absolute;inset:22px;width:calc(100% - 44px);height:calc(100% - 44px);object-fit:contain;display:block;">
          </div>
          <div style="display:flex;flex-direction:column;gap:4px;">
            <span class="partner-name" style="font-size:16px;font-weight:300;">BudgIT Sénégal</span>
            <span class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:var(--ink-45);">Civic tech</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Autres services -->
  <section style="position:relative;min-height:640px;overflow:hidden;background:#0b0d0e;">
    <div class="stripes" data-acc-media="1" style="background:repeating-linear-gradient(115deg,#1e2325 0 14px,#262c2e 14px 28px);transition:background 420ms ease;"></div>
    <img data-acc-media-img="1" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity 420ms ease;">
    <div style="position:absolute;left:40px;bottom:34px;z-index:2;">
      <span class="placeholder-label" data-acc-media-caption="1">vidéo — tournage villa ngor</span>
    </div>
    <div class="services-grid" style="position:relative;z-index:3;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);min-height:640px;">
      <div class="services-spacer"></div>
      <div class="services-panel" style="position:relative;padding:60px 40px;display:flex;flex-direction:column;justify-content:center;gap:34px;">
        <div class="blur-veil-h"><div class="l1"></div><div class="l2"></div><div class="l3"></div><div class="grad"></div></div>
        <div data-reveal="1" style="position:relative;display:flex;flex-direction:column;gap:14px;">
          <div class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent-light);" data-en="05 — Also">05 — Aussi</div>
          <h2 class="saira" style="margin:0;font-weight:400;font-size:clamp(28px,3.4vw,48px);line-height:1.05;letter-spacing:-0.03em;color:var(--cream);" data-en="Other services">Autres services</h2>
        </div>
        <div style="position:relative;display:flex;flex-direction:column;">

          <div data-reveal="1" data-acc="1" data-acc-caption="vidéo — tournage villa ngor" data-acc-a="#1e2325" data-acc-b="#262c2e" class="acc-item">
            <button type="button" data-acc-btn="1" class="acc-trigger">
              <span class="saira" style="font-size:clamp(19px,2.1vw,30px);font-weight:400;letter-spacing:-0.02em;" data-en="Film &amp; motion">Vidéo &amp; motion</span>
              <span style="display:flex;align-items:center;gap:16px;flex-shrink:0;">
                <span class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:rgba(238,241,242,0.6);" data-en="Shooting, editing, 3D">Tournage, montage, 3D</span>
                <span class="acc-icon" data-acc-icon="1"><span class="bar-h"></span><span class="bar-v"></span></span>
              </span>
            </button>
            <div class="acc-panel" data-acc-panel="1">
              <p style="margin:0 0 22px;font-size:15px;line-height:1.65;font-weight:300;color:rgba(238,241,242,0.78);" data-en="Films for architects, brands and product launches. We shoot on site, edit in-house, and add 3D when the building or object does not exist yet.">Films pour architectes, marques et lancements de produits. Nous tournons sur place, montons en interne, et ajoutons de la 3D quand le bâtiment ou l'objet n'existe pas encore.</p>
            </div>
          </div>

          <div data-reveal="1" data-acc="1" data-acc-caption="charte — gamme baobab" data-acc-a="#1c2325" data-acc-b="#242b2d" class="acc-item">
            <button type="button" data-acc-btn="1" class="acc-trigger">
              <span class="saira" style="font-size:clamp(19px,2.1vw,30px);font-weight:400;letter-spacing:-0.02em;" data-en="Brand identity">Identité de marque</span>
              <span style="display:flex;align-items:center;gap:16px;flex-shrink:0;">
                <span class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:rgba(238,241,242,0.6);" data-en="Logo, guidelines">Logo, charte</span>
                <span class="acc-icon" data-acc-icon="1"><span class="bar-h"></span><span class="bar-v"></span></span>
              </span>
            </button>
            <div class="acc-panel" data-acc-panel="1">
              <p style="margin:0 0 22px;font-size:15px;line-height:1.65;font-weight:300;color:rgba(238,241,242,0.78);" data-en="Naming, logo, typography, colour and the rules that hold them together. We deliver a guideline document plus the working files.">Naming, logo, typographie, couleurs et les règles qui les tiennent ensemble. Nous livrons une charte et les fichiers de travail.</p>
            </div>
          </div>

          <div data-reveal="1" data-acc="1" data-acc-caption="photo — marché plateau, 7 h" data-acc-a="#222624" data-acc-b="#2a2f2c" data-acc-img="/uploads/services/photographie.jpg" class="acc-item">
            <button type="button" data-acc-btn="1" class="acc-trigger">
              <span class="saira" style="font-size:clamp(19px,2.1vw,30px);font-weight:400;letter-spacing:-0.02em;" data-en="Photography">Photographie</span>
              <span style="display:flex;align-items:center;gap:16px;flex-shrink:0;">
                <span class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:rgba(238,241,242,0.6);" data-en="Architecture, product">Architecture, produit</span>
                <span class="acc-icon" data-acc-icon="1"><span class="bar-h"></span><span class="bar-v"></span></span>
              </span>
            </button>
            <div class="acc-panel" data-acc-panel="1">
              <p style="margin:0 0 22px;font-size:15px;line-height:1.65;font-weight:300;color:rgba(238,241,242,0.78);" data-en="Buildings, interiors and objects, photographed in natural light. Reportage during construction, and a full set once the project is delivered.">Bâtiments, intérieurs et objets, photographiés en lumière naturelle. Reportage pendant le chantier, et une série complète à la livraison.</p>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Créons ensemble -->
  <section data-light-section="1" style="padding:130px 40px 140px;background:var(--bg);border-top:1px solid rgba(11,13,14,0.12);">
    <div data-reveal="1" class="mobile-inset" style="display:flex;flex-direction:column;align-items:flex-start;gap:34px;max-width:900px;">
      <h2 class="saira" style="margin:0;font-weight:400;font-size:clamp(34px,6vw,92px);line-height:1;letter-spacing:-0.035em;" data-en="Let's build together">Créons ensemble</h2>
      <p style="margin:0;max-width:480px;font-size:17px;line-height:1.6;font-weight:300;color:var(--ink-68);" data-en="A site, an object, a screen. Tell us where you are starting from.">Un terrain, un objet, un écran. Dites-nous d'où vous partez.</p>
      <a href="/contact/" class="mono cta-link" data-en="Contact us">Nous contacter</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="/assets/js/main.js"></script>
</body>
</html>
