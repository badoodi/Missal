<!DOCTYPE html>
<html lang="fr">
<head>
<?php $title = "Contact — Missal Studio"; $description = "Parlez-nous de votre projet. Services@missalpro.com — +221 77 544 70 82 — Dakar, Sénégal."; include __DIR__ . '/../partials/head.php'; ?>
</head>
<body>
<?php $headerLight = true; include __DIR__ . '/../partials/header.php'; ?>

<main style="min-height:100vh;padding:160px 40px 70px;display:flex;flex-direction:column;justify-content:space-between;">
  <div class="stack-mobile" style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.4fr);gap:60px;align-items:start;">
    <div class="mono" style="font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent);" data-en="Get in touch">Prendre contact</div>
    <div style="display:flex;flex-direction:column;gap:46px;">
      <h1 class="saira" style="margin:0;font-weight:400;font-size:clamp(30px,4.4vw,66px);line-height:1.08;letter-spacing:-0.03em;" data-en="Tell us about the project.">Parlez-nous du projet.</h1>
      <div style="display:flex;flex-direction:column;gap:26px;">
        <a href="mailto:Services@missalpro.com" style="font-size:clamp(20px,2.4vw,34px);font-weight:200;letter-spacing:-0.02em;border-bottom:1px solid rgba(11,13,14,0.25);padding-bottom:8px;width:fit-content;">Services@missalpro.com</a>
        <a href="tel:+221775447082" style="font-size:clamp(20px,2.4vw,34px);font-weight:200;letter-spacing:-0.02em;border-bottom:1px solid rgba(11,13,14,0.25);padding-bottom:8px;width:fit-content;">+221 77 544 70 82</a>
      </div>
      <div class="mono" style="display:flex;gap:26px;font-size:11px;letter-spacing:0.16em;text-transform:uppercase;">
        <a href="#" style="border-bottom:1px solid rgba(11,13,14,0.22);padding-bottom:3px;">YouTube</a>
        <a href="#" style="border-bottom:1px solid rgba(11,13,14,0.22);padding-bottom:3px;">X</a>
      </div>

      <form data-form="1" data-success-fr="Envoyé — réponse sous 48 h" data-success-en="Sent — we reply within 48 h" novalidate style="display:flex;flex-direction:column;gap:30px;max-width:620px;margin-top:10px;border-top:1px solid rgba(11,13,14,0.16);padding-top:44px;">
        <div style="display:flex;flex-direction:column;gap:10px;">
          <h2 class="saira" style="margin:0;font-weight:400;font-size:clamp(26px,3vw,42px);line-height:1.05;letter-spacing:-0.03em;" data-en="Write to us">Nous écrire</h2>
          <p style="margin:0;font-size:15px;line-height:1.55;font-weight:300;color:var(--ink-62);" data-en="You will get a reply within 5 minutes.">Vous recevrez une réponse dans 5 mn.</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:26px;">
          <label class="field-group">
            <span class="field-label" data-en="Name">Nom</span>
            <input class="field" data-field="name" name="name" type="text" placeholder="Badara Diaw">
            <span class="field-error" data-error="name"></span>
          </label>
          <label class="field-group">
            <span class="field-label">Email</span>
            <input class="field" data-field="email" name="email" type="email" placeholder="vous@exemple.com">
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
              <input class="field" data-field="other" name="other" type="text" placeholder="Précisez l'objet">
              <span class="field-error" data-error="other"></span>
            </div>
          </div>
        </div>
        <label class="field-group">
          <span class="field-label">Message</span>
          <textarea class="field" data-field="message" name="message" rows="4" placeholder="Le projet, le lieu, le calendrier."></textarea>
          <span class="field-error" data-error="message"></span>
        </label>
        <div style="display:flex;align-items:center;gap:22px;flex-wrap:wrap;">
          <button type="submit" class="submit-btn" data-submit="1" data-en="Send">Envoyer</button>
          <span class="form-status" data-status="1"></span>
        </div>
      </form>
    </div>
  </div>
  <div class="mono" style="margin-top:80px;font-size:11px;letter-spacing:0.16em;text-transform:uppercase;color:var(--ink-45);">Dakar, Sénégal</div>
</main>

<?php include __DIR__ . '/../partials/footer.php'; ?>
<script src="/assets/js/main.js"></script>
</body>
</html>
