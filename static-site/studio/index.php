<!DOCTYPE html>
<html lang="fr">
<head>
<?php $title = "Studio — Missal Studio"; $description = "Missal Studio, un studio basé à Dakar qui travaille l'architecture, le produit numérique et le design industriel."; include __DIR__ . '/../partials/head.php'; ?>
</head>
<body>
<?php $headerLight = true; include __DIR__ . '/../partials/header.php'; ?>

<main style="padding:150px 40px 110px;">
  <div class="stack-mobile" style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.4fr);gap:60px;align-items:start;">
    <div class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent);" data-en="Studio">Le studio</div>
    <div style="display:flex;flex-direction:column;gap:34px;">
      <h1 style="margin:0;font-weight:200;font-size:clamp(30px,4vw,60px);line-height:1.12;letter-spacing:-0.03em;" data-en="Missal Studio is a Dakar-based studio working across architecture, digital products and industrial design.">Missal Studio est un studio basé à Dakar, qui travaille l'architecture, le produit numérique et le design industriel.</h1>
      <p style="margin:0;max-width:620px;font-size:17px;line-height:1.65;font-weight:300;color:var(--ink-68);" data-en="Founded in 2019. Nine people: architects, designers, developers. We keep every discipline in the same room, which is why a project rarely stops at one of them.">Fondé en 2019. Neuf personnes : architectes, designers, développeurs. Nous gardons toutes les disciplines dans la même pièce, c'est pourquoi un projet s'arrête rarement à l'une d'elles.</p>
    </div>
  </div>

  <div class="stats-row" style="margin-top:80px;display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:0;border-top:1px solid rgba(11,13,14,0.12);padding-top:34px;">
    <div data-reveal="1" class="stat-item" style="display:flex;align-items:center;gap:20px;padding-right:24px;">
      <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="var(--accent)" stroke-width="1.4" stroke-linecap="square" style="width:50px;height:50px;"><rect x="3.5" y="5.5" width="17" height="15"></rect><path d="M3.5 10.5h17M8 3.5v4M16 3.5v4"></path></svg>
      <div style="display:flex;flex-direction:column;gap:8px;">
        <span class="saira" style="font-size:clamp(30px,3.6vw,52px);font-weight:100;letter-spacing:-0.03em;line-height:1;">2019</span>
        <span class="mono" style="font-size:10px;letter-spacing:0.16em;text-transform:uppercase;color:var(--ink-50);" data-en="Founded">Fondation</span>
      </div>
    </div>
    <div data-reveal="1" class="stat-item" style="display:flex;align-items:center;gap:20px;padding:0 24px;border-left:1px solid rgba(11,13,14,0.18);">
      <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="var(--accent)" stroke-width="1.4" stroke-linecap="square" style="width:50px;height:50px;"><path d="M3.5 20.5v-9l8.5-7 8.5 7v9z"></path><path d="M9.5 20.5v-6h5v6"></path></svg>
      <div style="display:flex;flex-direction:column;gap:8px;">
        <span class="saira" style="font-size:clamp(30px,3.6vw,52px);font-weight:200;letter-spacing:-0.03em;line-height:1;">41</span>
        <span class="mono" style="font-size:10px;letter-spacing:0.16em;text-transform:uppercase;color:var(--ink-50);" data-en="Projects delivered">Projets livrés</span>
      </div>
    </div>
    <div data-reveal="1" class="stat-item" style="display:flex;align-items:center;gap:20px;padding:0 24px;border-left:1px solid rgba(11,13,14,0.18);">
      <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="var(--accent)" stroke-width="1.4" stroke-linecap="square" style="height:50px;width:50px;"><circle cx="9" cy="8.5" r="3.5"></circle><path d="M2.5 20.5c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"></path><path d="M16 5.4a3.5 3.5 0 0 1 0 6.2M18 14.9c2.1.7 3.5 2.7 3.5 5.6"></path></svg>
      <div style="display:flex;flex-direction:column;gap:8px;">
        <span class="saira" style="font-size:clamp(30px,3.6vw,52px);font-weight:200;letter-spacing:-0.03em;line-height:1;">9</span>
        <span class="mono" style="font-size:10px;letter-spacing:0.16em;text-transform:uppercase;color:var(--ink-50);" data-en="People">Personnes</span>
      </div>
    </div>
    <div data-reveal="1" class="stat-item" style="display:flex;align-items:center;gap:20px;padding:0 24px;border-left:1px solid rgba(11,13,14,0.18);">
      <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="var(--accent)" stroke-width="1.4" stroke-linecap="square" style="height:50px;width:50px;"><circle cx="12" cy="12" r="8.5"></circle><path d="M3.5 12h17M12 3.5c2.4 2.3 3.6 5.2 3.6 8.5s-1.2 6.2-3.6 8.5c-2.4-2.3-3.6-5.2-3.6-8.5S9.6 5.8 12 3.5z"></path></svg>
      <div style="display:flex;flex-direction:column;gap:8px;">
        <span class="saira" style="font-size:clamp(30px,3.6vw,52px);font-weight:200;letter-spacing:-0.03em;line-height:1;">4</span>
        <span class="mono" style="font-size:10px;letter-spacing:0.16em;text-transform:uppercase;color:var(--ink-50);" data-en="Countries">Pays</span>
      </div>
    </div>
  </div>

  <div class="team-row" style="margin-top:90px;display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:20px;">
    <?php
    $team = [
      ["first" => "Badara", "last" => "Diaw", "roleFr" => "Fondateur, architecte", "roleEn" => "Founder, architect", "email" => "badara.diaw@missalpro.com", "photo" => "/uploads/badara-diaw.jpeg", "pos" => "50% 18%", "a" => "#1e2325", "b" => "#262c2e"],
      ["first" => "Hawa", "last" => "Kome", "roleFr" => "Directrice design", "roleEn" => "Design director", "email" => "hawa.kome@missalpro.com", "photo" => null, "a" => "#1c2325", "b" => "#242b2d"],
      ["first" => "Alamine", "last" => "Diaw", "roleFr" => "Lead produit", "roleEn" => "Lead product", "email" => "alamine.diaw@missalpro.com", "photo" => null, "a" => "#222624", "b" => "#2a2f2c"],
      ["first" => "Aïssatou", "last" => "Bâ", "roleFr" => "Design industriel", "roleEn" => "Industrial design", "email" => "aissatou.ba@missalpro.com", "photo" => null, "a" => "#202628", "b" => "#282e30"],
    ];
    foreach ($team as $m) {
      echo '<div data-reveal="1" style="border-radius:18px;box-shadow:0 22px 50px -28px rgba(11,13,14,0.35);">';
      echo '<div class="card-media" style="aspect-ratio:3/4;border-radius:18px;background:#0b0d0e;">';
      echo '<div style="position:absolute;top:0;left:0;right:0;z-index:4;padding:16px 16px 34px;display:flex;align-items:flex-start;justify-content:space-between;gap:12px;background:linear-gradient(to bottom, rgba(11,13,14,0.78) 0%, rgba(11,13,14,0.42) 55%, rgba(11,13,14,0) 100%);">';
      echo '<span class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:var(--cream);" data-en="' . htmlspecialchars($m['roleEn']) . '">' . htmlspecialchars($m['roleFr']) . '</span>';
      echo '<button type="button" class="team-contact-btn" data-mailer="1" data-m-first="' . htmlspecialchars($m['first']) . '" data-m-last="' . htmlspecialchars($m['last']) . '" data-m-role="' . htmlspecialchars($m['roleFr']) . '" data-m-mail="' . htmlspecialchars($m['email']) . '" data-m-photo="' . htmlspecialchars($m['photo'] ?? '') . '" data-m-a="' . $m['a'] . '" data-m-b="' . $m['b'] . '" data-en-aria="Contact" aria-label="Contacter"><span style="font-family:var(--f-archivo);font-size:14px;">&#8594;</span></button>';
      echo '</div>';
      if ($m['photo']) {
        echo '<img src="' . htmlspecialchars($m['photo']) . '" alt="' . htmlspecialchars($m['first'] . ' ' . $m['last']) . '" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:' . htmlspecialchars($m['pos']) . ';display:block;">';
      } else {
        echo '<div class="stripes" style="background:repeating-linear-gradient(115deg,' . $m['a'] . ' 0 12px,' . $m['b'] . ' 12px 24px);"><div class="placeholder-centered"><span class="placeholder-label">portrait</span></div></div>';
      }
      echo '<div class="blur-veil-v tall"><div class="l1"></div><div class="l2"></div><div class="l3"></div><div class="grad"></div></div>';
      echo '<div class="card-caption" style="gap:10px;">';
      echo '<span class="employee-name" style="font-size:20px;letter-spacing:-0.01em;"><span style="font-weight:200;text-transform:uppercase;letter-spacing:2px;font-size:18px;">' . htmlspecialchars($m['first']) . '</span> <span style="font-weight:700;text-transform:uppercase;letter-spacing:2px;font-size:18px;">' . htmlspecialchars($m['last']) . '</span></span>';
      echo '<div style="height:1px;background:rgba(238,241,242,0.3);"></div>';
      echo '<a href="mailto:' . htmlspecialchars($m['email']) . '" class="mono" style="font-size:10px;letter-spacing:0.1em;color:rgba(238,241,242,0.9);">' . htmlspecialchars($m['email']) . '</a>';
      echo '</div></div></div>';
    }
    ?>
  </div>
</main>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<!-- Mailer modal -->
<div class="modal-root" data-modal="1">
  <div class="modal-veil" data-modal-veil="1"></div>
  <div class="modal-card" data-modal-card="1">
    <button type="button" class="modal-close" data-modal-close="1" data-en-aria="Close" aria-label="Fermer">×</button>
    <div style="display:flex;align-items:center;gap:18px;margin-bottom:30px;">
      <div class="modal-avatar" data-m-avatar="1">
        <div data-m-avatar-placeholder="1" style="position:absolute;inset:0;display:none;align-items:center;justify-content:center;">
          <span class="mono" style="font-size:8px;letter-spacing:0.1em;text-transform:uppercase;color:var(--accent-light);">photo</span>
        </div>
      </div>
      <div style="display:flex;flex-direction:column;gap:6px;min-width:0;">
        <span data-m-title="1" style="font-size:21px;letter-spacing:-0.01em;"></span>
        <span data-m-sub="1" class="mono" style="font-size:10px;letter-spacing:0.14em;text-transform:uppercase;color:var(--ink-45);"></span>
        <span data-m-mail-label="1" class="mono" style="font-size:10px;letter-spacing:0.08em;color:var(--accent);"></span>
      </div>
    </div>

    <form data-mform="1" data-form="1" data-success-fr="Envoyé — réponse dans 5 mn" data-success-en="Sent — reply within 5 minutes" novalidate style="display:flex;flex-direction:column;gap:26px;">
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:22px;">
        <label class="field-group">
          <span class="field-label" data-en="Name">Nom</span>
          <input class="field" data-field="name" type="text" placeholder="Badara Diaw">
          <span class="field-error" data-error="name"></span>
        </label>
        <label class="field-group">
          <span class="field-label">Email</span>
          <input class="field" data-field="email" type="email" placeholder="vous@exemple.com">
          <span class="field-error" data-error="email"></span>
        </label>
      </div>
      <div style="display:flex;flex-direction:column;gap:12px;">
        <span class="field-label" data-en="Subject">Objet</span>
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
          <button type="button" class="subject-chip" data-subject="devis" data-en="Quote">Devis</button>
          <button type="button" class="subject-chip" data-subject="collaboration">Collaboration</button>
          <button type="button" class="subject-chip" data-subject="autre" data-en="Other">Autre</button>
        </div>
        <span class="field-error" data-error="subject"></span>
        <div class="other-wrap" data-other-wrap="1">
          <div style="display:flex;flex-direction:column;gap:9px;padding-top:6px;">
            <input class="field" data-field="other" type="text" placeholder="Précisez l'objet">
            <span class="field-error" data-error="other"></span>
          </div>
        </div>
      </div>
      <label class="field-group">
        <span class="field-label">Message</span>
        <textarea class="field" data-field="message" rows="4" placeholder="Le projet, le lieu, le calendrier."></textarea>
        <span class="field-error" data-error="message"></span>
      </label>
      <div style="display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
        <button type="submit" class="submit-btn" data-submit="1" data-en="Send">Envoyer</button>
        <span class="form-status" data-status="1"></span>
      </div>
    </form>
  </div>
</div>

<script src="/assets/js/main.js"></script>
</body>
</html>
