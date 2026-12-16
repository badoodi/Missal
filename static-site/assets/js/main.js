(function () {
  "use strict";

  var LANG_KEY = "missal-lang";

  function initLang() {
    var stored = null;
    try { stored = window.localStorage.getItem(LANG_KEY); } catch (e) {}
    var lang = stored === "en" ? "en" : "fr";

    function apply(l) {
      document.documentElement.lang = l;
      document.querySelectorAll("[data-en]").forEach(function (el) {
        if (!el.hasAttribute("data-fr")) el.setAttribute("data-fr", el.innerHTML);
        el.innerHTML = l === "en" ? el.getAttribute("data-en") : el.getAttribute("data-fr");
      });
      document.querySelectorAll("[data-en-placeholder]").forEach(function (el) {
        if (!el.hasAttribute("data-fr-placeholder")) el.setAttribute("data-fr-placeholder", el.getAttribute("placeholder") || "");
        el.setAttribute("placeholder", l === "en" ? el.getAttribute("data-en-placeholder") : el.getAttribute("data-fr-placeholder"));
      });
      document.querySelectorAll("[data-en-aria]").forEach(function (el) {
        if (!el.hasAttribute("data-fr-aria")) el.setAttribute("data-fr-aria", el.getAttribute("aria-label") || "");
        el.setAttribute("aria-label", l === "en" ? el.getAttribute("data-en-aria") : el.getAttribute("data-fr-aria"));
      });
      var btn = document.querySelector("[data-langbtn]");
      if (btn) btn.innerHTML = l === "en" ? '<span style="opacity:0.45">FR</span> / EN' : 'FR / <span style="opacity:0.45">EN</span>';
    }

    apply(lang);
    var toggleBtn = document.querySelector("[data-langbtn]");
    if (toggleBtn) {
      toggleBtn.addEventListener("click", function () {
        lang = lang === "fr" ? "en" : "fr";
        apply(lang);
        try { window.localStorage.setItem(LANG_KEY, lang); } catch (e) {}
      });
    }
  }

  function initReveal() {
    var groups = new Map();
    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          var parent = el.parentElement;
          var i = groups.get(parent) || 0;
          groups.set(parent, i + 1);
          el.style.transitionDelay = Math.min(i, 5) * 90 + "ms";
          el.classList.add("in");
          io.unobserve(el);
        });
      },
      { rootMargin: "0px 0px -12% 0px", threshold: 0.12 }
    );
    document.querySelectorAll("[data-reveal]").forEach(function (el) { io.observe(el); });
  }

  function initHeader() {
    var header = document.querySelector("[data-header]");
    if (!header) return;
    var scanLight = document.body.hasAttribute("data-scan-light");

    function onScroll() {
      header.classList.toggle("solid", window.scrollY > 40);
      if (!scanLight) return;
      var anyLight = false;
      document.querySelectorAll("[data-light-section]").forEach(function (el) {
        var r = el.getBoundingClientRect();
        if (r.top < 56 && r.bottom > 0) anyLight = true;
      });
      header.classList.toggle("light", anyLight);
    }
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
  }

  function initBackLinks() {
    document.querySelectorAll("[data-back-link]").forEach(function (link) {
      link.addEventListener("click", function (e) {
        var sameOriginRef = document.referrer && document.referrer.indexOf(window.location.origin) === 0;
        if (sameOriginRef && window.history.length > 1) {
          e.preventDefault();
          window.history.back();
        }
      });
    });
  }

  function initNavToggle() {
    var toggle = document.querySelector("[data-nav-toggle]");
    var nav = document.querySelector("[data-nav-links]");
    var closeBtn = document.querySelector("[data-nav-close]");
    if (!toggle || !nav) return;

    function close() {
      toggle.classList.remove("open");
      toggle.setAttribute("aria-expanded", "false");
      nav.classList.remove("open");
      document.body.style.overflow = "";
    }

    toggle.addEventListener("click", function () {
      var open = nav.classList.toggle("open");
      toggle.classList.toggle("open", open);
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      document.body.style.overflow = open ? "hidden" : "";
    });

    if (closeBtn) closeBtn.addEventListener("click", close);
    nav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", close);
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") close();
    });
    window.addEventListener("resize", function () {
      if (window.innerWidth > 767) close();
    });
  }

  function initHeroVideo() {
    var video = document.querySelector("[data-herovideo]");
    if (!video) return;
    var sources = (video.getAttribute("data-sources") || "").split(",").map(function (s) { return s.trim(); }).filter(Boolean);
    for (var i = sources.length - 1; i > 0; i--) {
      var j = Math.floor(Math.random() * (i + 1));
      var tmp = sources[i]; sources[i] = sources[j]; sources[j] = tmp;
    }
    var idx = 0;
    function tryNext() {
      if (idx >= sources.length) return;
      video.src = sources[idx];
      idx++;
      video.load();
      video.play().catch(function () {});
    }
    video.addEventListener("error", tryNext);
    video.addEventListener("loadeddata", function () {
      video.style.opacity = "1";
    });
    tryNext();
  }

  function initBgVideos() {
    document.querySelectorAll("[data-bgvideo]").forEach(function (video) {
      video.addEventListener("loadeddata", function () {
        video.style.opacity = "1";
      });
      video.play().catch(function () {});
    });
  }

  function initHeroParallax() {
    var heroSlot = document.querySelector("[data-heroslot]");
    var heroInner = document.querySelector("[data-heroinner]");
    if (!heroSlot) return;
    function onScroll() {
      var y = window.scrollY, vh = window.innerHeight;
      var p = Math.min(1, y / vh);
      heroSlot.style.transform = "scale(" + (1 + p * 0.16) + ")";
      if (heroInner) {
        heroInner.style.opacity = String(1 - p * 1.15);
        heroInner.style.transform = "translateY(" + (-p * 40) + "px)";
      }
    }
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
  }

  function initExpertiseScroll() {
    var sections = document.querySelectorAll("[data-scroll-section]");
    if (!sections.length) return;
    function onScroll() {
      var vh = window.innerHeight;
      sections.forEach(function (sec) {
        var r = sec.getBoundingClientRect();
        var stage = sec.querySelector("[data-stage]");
        var cap = sec.querySelector("[data-caption]");
        var grow = Math.max(0, Math.min(1, (vh - r.top) / vh));
        var out = Math.max(0, Math.min(1, (vh * 1.25 - r.bottom) / (vh * 1.25)));
        var s = 0.62 + grow * 0.38 - out * 0.24;
        if (stage) {
          stage.style.transform = "scale(" + s + ")";
          stage.style.borderRadius = (20 - Math.min(grow, 1 - out) * 20) + "px";
        }
        if (cap) {
          var fade = Math.min(Math.max(0, (grow - 0.45) / 0.4), Math.max(0, 1 - out / 0.5));
          cap.style.opacity = String(fade);
          cap.style.transform = "translateY(" + (1 - fade) * 26 + "px)";
        }
      });
    }
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
  }

  function initDragScroll() {
    var hs = document.querySelector("[data-hscroll]");
    if (!hs) return;
    var down = false, sx = 0, sl = 0;
    hs.addEventListener("pointerdown", function (e) { down = true; sx = e.clientX; sl = hs.scrollLeft; hs.style.cursor = "grabbing"; });
    window.addEventListener("pointerup", function () { down = false; hs.style.cursor = "grab"; });
    hs.addEventListener("pointermove", function (e) { if (down) hs.scrollLeft = sl - (e.clientX - sx); });
  }

  function initMediaChips() {
    document.querySelectorAll("[data-scroll-section]").forEach(function (sec) {
      var slot = sec.querySelector("[data-mediaslot]");
      if (!slot) return;
      var cap = slot.querySelector("[data-media-caption-el]");
      sec.querySelectorAll("[data-media]").forEach(function (btn) {
        btn.addEventListener("click", function () {
          var active = btn.classList.contains("active");
          sec.querySelectorAll("[data-media]").forEach(function (b) { b.classList.remove("active"); });
          if (active) { slot.style.opacity = "0"; return; }
          btn.classList.add("active");
          var a = btn.getAttribute("data-media-a"), b2 = btn.getAttribute("data-media-b");
          slot.style.opacity = "0";
          setTimeout(function () {
            slot.style.background = "repeating-linear-gradient(115deg, " + a + " 0 14px, " + b2 + " 14px 28px)";
            if (cap) cap.textContent = btn.getAttribute("data-media-caption");
            slot.style.opacity = "1";
          }, 180);
        });
      });
    });
  }

  function initAccordion() {
    document.querySelectorAll("[data-acc]").forEach(function (item) {
      var btn = item.querySelector("[data-acc-btn]");
      var panel = item.querySelector("[data-acc-panel]");
      var icon = item.querySelector("[data-acc-icon]");
      var bar = item.querySelector(".bar-v");
      if (!btn) return;
      btn.addEventListener("click", function () {
        var open = item.classList.contains("open");
        var host = item.closest("section");
        var media = host && host.querySelector("[data-acc-media]");
        document.querySelectorAll("[data-acc].open").forEach(function (other) {
          if (other === item) return;
          other.classList.remove("open");
          var p = other.querySelector("[data-acc-panel]");
          if (p) p.classList.remove("open");
          var i = other.querySelector("[data-acc-icon]");
          if (i) i.classList.remove("open");
          var b = other.querySelector(".bar-v");
          if (b) b.classList.remove("hidden");
        });
        if (open) {
          item.classList.remove("open");
          if (panel) panel.classList.remove("open");
          if (icon) icon.classList.remove("open");
          if (bar) bar.classList.remove("hidden");
        } else {
          item.classList.add("open");
          if (panel) panel.classList.add("open");
          if (icon) icon.classList.add("open");
          if (bar) bar.classList.add("hidden");
          if (media) {
            media.style.background = "repeating-linear-gradient(115deg, " + item.getAttribute("data-acc-a") + " 0 14px, " + item.getAttribute("data-acc-b") + " 14px 28px)";
            var capEl = host.querySelector("[data-acc-media-caption]");
            if (capEl) capEl.textContent = item.getAttribute("data-acc-caption");
            var mediaImg = host.querySelector("[data-acc-media-img]");
            if (mediaImg) {
              var imgSrc = item.getAttribute("data-acc-img");
              if (imgSrc) {
                mediaImg.src = imgSrc;
                mediaImg.style.opacity = "1";
              } else {
                mediaImg.style.opacity = "0";
              }
            }
          }
        }
      });
    });
  }

  function isValidEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v); }

  function wireForm(form, endpoint, getExtra) {
    if (!form) return;
    var fields = {
      name: form.querySelector('[data-field="name"]'),
      email: form.querySelector('[data-field="email"]'),
      other: form.querySelector('[data-field="other"]'),
      message: form.querySelector('[data-field="message"]')
    };
    var errors = {
      name: form.querySelector('[data-error="name"]'),
      email: form.querySelector('[data-error="email"]'),
      subject: form.querySelector('[data-error="subject"]'),
      other: form.querySelector('[data-error="other"]'),
      message: form.querySelector('[data-error="message"]')
    };
    var subjectBtns = form.querySelectorAll("[data-subject]");
    var otherWrap = form.querySelector("[data-other-wrap]");
    var status = form.querySelector("[data-status]");
    var submitBtn = form.querySelector("[data-submit]");
    var subject = null;

    function setErr(field, msg) {
      if (errors[field]) errors[field].textContent = msg;
      if (fields[field]) fields[field].classList.toggle("invalid", Boolean(msg));
    }

    subjectBtns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        subject = btn.getAttribute("data-subject");
        subjectBtns.forEach(function (b) { b.classList.toggle("active", b === btn); });
        var isOther = subject === "autre";
        if (otherWrap) otherWrap.classList.toggle("open", isOther);
        if (isOther && fields.other) setTimeout(function () { fields.other.focus(); }, 380);
        setErr("subject", "");
      });
    });

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var en = document.documentElement.lang === "en";
      function t(fr, enS) { return en ? enS : fr; }
      function val(f) { return fields[f] ? fields[f].value.trim() : ""; }

      var ok = true;
      function fail(f, m) { setErr(f, m); ok = false; }

      if (!val("name")) fail("name", t("Le nom est requis", "Your name is required")); else setErr("name", "");
      var mail = val("email");
      if (!mail) fail("email", t("L'email est requis", "Email is required"));
      else if (!isValidEmail(mail)) fail("email", t("Adresse email invalide", "Invalid email address"));
      else setErr("email", "");
      if (!subject) fail("subject", t("Choisissez un objet", "Pick a subject"));
      if (subject === "autre" && !val("other")) fail("other", t("Précisez l'objet", "Specify the subject")); else setErr("other", "");
      var msg = val("message");
      if (!msg) fail("message", t("Le message est requis", "Message is required"));
      else if (msg.length < 12) fail("message", t("Un peu plus de détail, svp", "A little more detail, please"));
      else setErr("message", "");

      if (!ok) { if (status) status.classList.remove("visible"); return; }

      if (status) {
        status.classList.remove("error");
        status.textContent = t("Envoi…", "Sending…");
        status.classList.add("visible");
      }
      if (submitBtn) submitBtn.disabled = true;

      var subjectValue = subject === "autre" ? val("other") : (subject === "devis" ? "Devis" : "Collaboration");
      var extra = typeof getExtra === "function" ? getExtra() : {};
      var payload = Object.assign({ name: val("name"), email: mail, subject: subjectValue, message: msg }, extra);

      fetch(endpoint, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload)
      })
        .then(function (res) { return res.json().catch(function () { return {}; }).then(function (data) { return { ok: res.ok && data.ok, data: data }; }); })
        .then(function (result) {
          if (!result.ok) throw new Error("send_failed");
          if (status) {
            status.textContent = t(form.getAttribute("data-success-fr") || "Envoyé.", form.getAttribute("data-success-en") || "Sent.");
          }
          form.reset();
          subject = null;
          subjectBtns.forEach(function (b) { b.classList.remove("active"); });
          if (otherWrap) otherWrap.classList.remove("open");
        })
        .catch(function () {
          if (status) {
            status.classList.add("error");
            status.textContent = t("Un problème est survenu, réessayez", "Something went wrong, please try again");
          }
        })
        .finally(function () {
          if (submitBtn) submitBtn.disabled = false;
        });
    });
  }

  function initContactForm() {
    var form = document.querySelector("[data-form]");
    wireForm(form, "/api/contact.php");
  }

  function initMailerModal() {
    var modal = document.querySelector("[data-modal]");
    if (!modal) return;
    var veil = modal.querySelector("[data-modal-veil]");
    var card = modal.querySelector("[data-modal-card]");
    var form = modal.querySelector("[data-mform]");
    var current = null;

    function open(target) {
      current = target;
      modal.querySelector("[data-m-title]").innerHTML =
        '<span style="font-weight:200">' + target.first + "</span> " +
        '<span style="font-weight:600">' + target.last + "</span>";
      modal.querySelector("[data-m-sub]").textContent = target.role;
      modal.querySelector("[data-m-mail-label]").textContent = target.email;

      var avatar = modal.querySelector("[data-m-avatar]");
      var ph = avatar.querySelector("[data-m-avatar-placeholder]");
      if (target.photo) {
        avatar.style.background = "url(" + target.photo + ") center 18% / cover no-repeat";
        if (ph) ph.style.display = "none";
      } else {
        avatar.style.background = "repeating-linear-gradient(115deg, " + target.a + " 0 8px, " + target.b + " 8px 16px)";
        if (ph) ph.style.display = "flex";
      }

      form.reset();
      form.querySelectorAll("[data-error]").forEach(function (el) { el.textContent = ""; });
      form.querySelectorAll(".field").forEach(function (el) { el.classList.remove("invalid"); });
      form.querySelectorAll("[data-subject]").forEach(function (b) { b.classList.remove("active"); });
      var otherWrap = form.querySelector("[data-other-wrap]");
      if (otherWrap) otherWrap.classList.remove("open");
      var status = form.querySelector("[data-status]");
      if (status) { status.classList.remove("visible", "error"); status.textContent = ""; }

      modal.classList.add("open");
      document.body.style.overflow = "hidden";
      requestAnimationFrame(function () {
        if (veil) veil.classList.add("visible");
        if (card) card.classList.add("visible");
      });
    }

    function close() {
      if (!modal.classList.contains("open")) return;
      if (veil) veil.classList.remove("visible");
      if (card) card.classList.remove("visible");
      document.body.style.overflow = "";
      setTimeout(function () { modal.classList.remove("open"); }, 340);
    }

    document.querySelectorAll("[data-mailer]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        open({
          first: btn.getAttribute("data-m-first"),
          last: btn.getAttribute("data-m-last"),
          role: btn.getAttribute("data-m-role"),
          email: btn.getAttribute("data-m-mail"),
          photo: btn.getAttribute("data-m-photo") || "",
          a: btn.getAttribute("data-m-a"),
          b: btn.getAttribute("data-m-b")
        });
      });
    });
    if (veil) veil.addEventListener("click", close);
    modal.querySelectorAll("[data-modal-close]").forEach(function (btn) { btn.addEventListener("click", close); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") close(); });

    wireForm(form, "/api/team-contact.php", function () { return { to: current ? current.email : "" }; });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initLang();
    initReveal();
    initHeader();
    initNavToggle();
    initBackLinks();
    initHeroVideo();
    initBgVideos();
    initHeroParallax();
    initExpertiseScroll();
    initDragScroll();
    initMediaChips();
    initAccordion();
    initContactForm();
    initMailerModal();
  });
})();
