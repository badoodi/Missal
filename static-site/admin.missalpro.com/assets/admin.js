(function () {
  "use strict";

  function initSidebar() {
    var sidebar = document.querySelector("[data-admin-sidebar]");
    var overlay = document.querySelector("[data-admin-sidebar-overlay]");
    var toggle = document.querySelector("[data-admin-menu-toggle]");
    var close = document.querySelector("[data-admin-sidebar-close]");
    if (!sidebar) return;
    function open() { sidebar.classList.add("open"); overlay.classList.add("open"); }
    function shut() { sidebar.classList.remove("open"); overlay.classList.remove("open"); }
    if (toggle) toggle.addEventListener("click", open);
    if (close) close.addEventListener("click", shut);
    if (overlay) overlay.addEventListener("click", shut);
  }

  // Lignes de devis/facture : ajout, suppression, calcul des totaux en direct.
  function initLineItems() {
    var wrap = document.querySelector("[data-lineitems]");
    if (!wrap) return;
    var rowsHost = wrap.querySelector("[data-lineitems-rows]");
    var addBtn = wrap.querySelector("[data-lineitems-add]");
    var taxRateInput = document.querySelector("[data-taxrate]");
    var applyTaxInput = document.querySelector("[data-applytax]");
    var taxRateRow = document.querySelector("[data-taxrate-row]");
    var discountTypeInput = document.querySelector("[data-discounttype]");
    var discountValueInput = document.querySelector("[data-discountvalue]");
    var discountValueWrap = document.querySelector("[data-discountvalue-wrap]");
    var subtotalEl = document.querySelector("[data-total-subtotal]");
    var discountRow = document.querySelector("[data-total-discount-row]");
    var discountEl = document.querySelector("[data-total-discount]");
    var taxRow = document.querySelector("[data-total-tax-row]");
    var taxEl = document.querySelector("[data-total-tax]");
    var grandTotalEl = document.querySelector("[data-total-grand]");
    var currency = wrap.getAttribute("data-currency") || "FCFA";

    var nextIndex = 0;
    rowsHost.querySelectorAll("[data-row] input").forEach(function (inp) {
      var m = /\[(\d+)\]/.exec(inp.name);
      if (m) nextIndex = Math.max(nextIndex, parseInt(m[1], 10) + 1);
    });

    function fmt(n) {
      return new Intl.NumberFormat("fr-FR", { maximumFractionDigits: 0 }).format(Math.round(n)) + " " + currency;
    }

    function recalc() {
      var subtotal = 0;
      rowsHost.querySelectorAll("[data-row]").forEach(function (row) {
        var qty = parseFloat(row.querySelector('[name$="[quantity]"]').value) || 0;
        var price = parseFloat(row.querySelector('[name$="[unit_price]"]').value) || 0;
        var lineTotal = qty * price;
        row.querySelector('[data-row-total]').textContent = fmt(lineTotal);
        subtotal += lineTotal;
      });

      var discountType = discountTypeInput ? discountTypeInput.value : "none";
      var discountValue = parseFloat(discountValueInput ? discountValueInput.value : 0) || 0;
      var discountAmount = 0;
      if (discountType === "percent") {
        discountAmount = subtotal * (Math.min(Math.max(discountValue, 0), 100) / 100);
      } else if (discountType === "fixed") {
        discountAmount = Math.min(Math.max(discountValue, 0), subtotal);
      }
      if (discountValueWrap) discountValueWrap.style.display = discountType === "none" ? "none" : "";
      if (discountRow) discountRow.style.display = discountType === "none" ? "none" : "";

      var taxableBase = subtotal - discountAmount;
      var applyTax = applyTaxInput ? applyTaxInput.checked : true;
      var rate = parseFloat(taxRateInput ? taxRateInput.value : 0) || 0;
      var tax = applyTax ? taxableBase * (rate / 100) : 0;
      if (taxRateRow) taxRateRow.style.display = applyTax ? "" : "none";
      if (taxRow) taxRow.style.display = applyTax ? "" : "none";

      if (subtotalEl) subtotalEl.textContent = fmt(subtotal);
      if (discountEl) discountEl.textContent = "-" + fmt(discountAmount);
      if (taxEl) taxEl.textContent = fmt(tax);
      if (grandTotalEl) grandTotalEl.textContent = fmt(taxableBase + tax);
    }

    if (applyTaxInput) applyTaxInput.addEventListener("change", recalc);
    if (discountTypeInput) discountTypeInput.addEventListener("change", recalc);
    if (discountValueInput) discountValueInput.addEventListener("input", recalc);

    function addRow(data) {
      data = data || {};
      var idx = nextIndex++;
      var row = document.createElement("div");
      row.className = "admin-line-item";
      row.setAttribute("data-row", "1");
      row.innerHTML =
        '<input type="text" name="items[' + idx + '][description]" placeholder="Description" value="' + (data.description || "") + '" required>' +
        '<input type="number" step="0.01" min="0" name="items[' + idx + '][quantity]" placeholder="Qté" value="' + (data.quantity || "1") + '" required>' +
        '<input type="number" step="0.01" min="0" name="items[' + idx + '][unit_price]" placeholder="Prix unitaire" value="' + (data.unit_price || "") + '" required>' +
        '<span data-row-total style="padding:10px 0;font-size:13px;color:var(--ink-62);align-self:center;">0 ' + currency + '</span>' +
        '<button type="button" class="admin-line-remove" data-row-remove aria-label="Supprimer">&times;</button>';
      rowsHost.appendChild(row);
      wireRow(row);
      recalc();
    }

    function wireRow(row) {
      row.querySelectorAll("input").forEach(function (inp) {
        inp.addEventListener("input", recalc);
      });
      var rm = row.querySelector("[data-row-remove]");
      if (rm) rm.addEventListener("click", function () {
        row.remove();
        recalc();
      });
    }

    rowsHost.querySelectorAll("[data-row]").forEach(wireRow);
    if (addBtn) addBtn.addEventListener("click", function () { addRow(); });
    if (taxRateInput) taxRateInput.addEventListener("input", recalc);
    if (rowsHost.querySelectorAll("[data-row]").length === 0) addRow();
    recalc();
  }

  // Étapes de projet : ajout, suppression, réordonnancement.
  function initSteps() {
    var wrap = document.querySelector("[data-steps]");
    if (!wrap) return;
    var rowsHost = wrap.querySelector("[data-steps-rows]");
    var addBtn = wrap.querySelector("[data-steps-add]");

    var nextIndex = 0;
    rowsHost.querySelectorAll("[data-step-row] input").forEach(function (inp) {
      var m = /\[(\d+)\]/.exec(inp.name);
      if (m) nextIndex = Math.max(nextIndex, parseInt(m[1], 10) + 1);
    });

    function renumber() {
      rowsHost.querySelectorAll("[data-step-row]").forEach(function (row, i) {
        var num = row.querySelector("[data-step-number]");
        if (num) num.textContent = i + 1;
      });
    }

    function wireRow(row) {
      var up = row.querySelector("[data-step-up]");
      var down = row.querySelector("[data-step-down]");
      var remove = row.querySelector("[data-step-remove]");
      if (up) up.addEventListener("click", function () {
        var prev = row.previousElementSibling;
        if (prev) rowsHost.insertBefore(row, prev);
        renumber();
      });
      if (down) down.addEventListener("click", function () {
        var next = row.nextElementSibling;
        if (next) rowsHost.insertBefore(next, row);
        renumber();
      });
      if (remove) remove.addEventListener("click", function () {
        row.remove();
        renumber();
      });
    }

    function addRow(data) {
      data = data || {};
      var idx = nextIndex++;
      var row = document.createElement("div");
      row.className = "admin-step-item";
      row.setAttribute("data-step-row", "1");
      row.innerHTML =
        '<span class="admin-step-number" data-step-number></span>' +
        '<div class="admin-step-item-body">' +
        '<input type="text" name="steps[' + idx + '][title]" placeholder="Titre de l\'\u00e9tape" value="' + (data.title || "") + '" required>' +
        '<input type="text" name="steps[' + idx + '][description]" placeholder="Description (optionnel)" value="' + (data.description || "") + '">' +
        '<label class="admin-step-done-toggle"><input type="checkbox" name="steps[' + idx + '][done]" value="1" style="width:auto;"' + (data.done ? ' checked' : '') + '> Étape terminée</label>' +
        '</div>' +
        '<div class="admin-step-actions">' +
        '<button type="button" data-step-up aria-label="Monter">&uarr;</button>' +
        '<button type="button" data-step-down aria-label="Descendre">&darr;</button>' +
        '<button type="button" data-step-remove aria-label="Supprimer">&times;</button>' +
        '</div>';
      rowsHost.appendChild(row);
      wireRow(row);
      renumber();
    }

    rowsHost.querySelectorAll("[data-step-row]").forEach(wireRow);
    if (addBtn) addBtn.addEventListener("click", function () { addRow(); });
    renumber();
  }

  // Questions de formulaire : ajout, suppression, réordonnancement, type dynamique.
  function initQuestions() {
    var wrap = document.querySelector("[data-questions]");
    if (!wrap) return;
    var rowsHost = wrap.querySelector("[data-questions-rows]");
    var addBtn = wrap.querySelector("[data-questions-add]");
    var choiceTypes = ["choix_unique", "choix_multiple"];
    var typeLabels = window.ADMIN_QUESTION_TYPES || {};
    var typeIcons = window.ADMIN_QUESTION_TYPE_ICONS || {};
    var typePreviews = window.ADMIN_QUESTION_TYPE_PREVIEWS || {};

    var nextIndex = 0;
    rowsHost.querySelectorAll("[data-question-row] input, [data-question-row] textarea").forEach(function (inp) {
      var m = /\[(\d+)\]/.exec(inp.name);
      if (m) nextIndex = Math.max(nextIndex, parseInt(m[1], 10) + 1);
    });

    function renumber() {
      rowsHost.querySelectorAll("[data-question-row]").forEach(function (row, i) {
        var num = row.querySelector("[data-question-number]");
        if (num) num.textContent = i + 1;
      });
    }

    function applyType(row, type) {
      var optionsWrap = row.querySelector("[data-options-wrap]");
      if (optionsWrap) optionsWrap.style.display = choiceTypes.indexOf(type) !== -1 ? "block" : "none";
      row.querySelectorAll("[data-type-value]").forEach(function (btn) {
        btn.classList.toggle("active", btn.getAttribute("data-type-value") === type);
      });
      var previewIcon = row.querySelector("[data-question-preview-icon]");
      var previewText = row.querySelector("[data-question-preview-text]");
      if (previewIcon) previewIcon.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' + (typeIcons[type] || "") + "</svg>";
      if (previewText) previewText.textContent = typePreviews[type] || "";
    }

    function wireRow(row) {
      var up = row.querySelector("[data-question-up]");
      var down = row.querySelector("[data-question-down]");
      var remove = row.querySelector("[data-question-remove]");
      var hidden = row.querySelector("[data-question-type-hidden]");
      if (up) up.addEventListener("click", function () {
        var prev = row.previousElementSibling;
        if (prev) rowsHost.insertBefore(row, prev);
        renumber();
      });
      if (down) down.addEventListener("click", function () {
        var next = row.nextElementSibling;
        if (next) rowsHost.insertBefore(next, row);
        renumber();
      });
      if (remove) remove.addEventListener("click", function () {
        row.remove();
        renumber();
      });
      row.querySelectorAll("[data-type-value]").forEach(function (btn) {
        btn.addEventListener("click", function () {
          var type = btn.getAttribute("data-type-value");
          if (hidden) hidden.value = type;
          applyType(row, type);
        });
      });
      if (hidden) applyType(row, hidden.value);
    }

    function addRow() {
      var idx = nextIndex++;
      var row = document.createElement("div");
      row.className = "admin-question-item";
      row.setAttribute("data-question-row", "1");
      var typeButtons = "";
      for (var key in typeLabels) {
        typeButtons +=
          '<button type="button" class="admin-type-btn" data-type-value="' + key + '">' +
          '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' + (typeIcons[key] || "") + "</svg>" +
          "<span>" + typeLabels[key] + "</span>" +
          "</button>";
      }
      row.innerHTML =
        '<span class="admin-question-number" data-question-number></span>' +
        '<div class="admin-question-item-body">' +
        '<input type="text" name="questions[' + idx + '][text]" placeholder="Votre question..." required>' +
        '<div class="admin-field" style="margin:0 0 12px;">' +
        '<label>Type de réponse</label>' +
        '<div class="admin-type-grid">' + typeButtons + "</div>" +
        '<input type="hidden" name="questions[' + idx + '][type]" data-question-type-hidden value="texte_court">' +
        "</div>" +
        '<div class="admin-question-options-wrap" data-options-wrap>' +
        '<textarea name="questions[' + idx + '][options]" placeholder="Une option par ligne" rows="3"></textarea>' +
        '</div>' +
        '<div class="admin-type-preview" data-question-preview>' +
        '<span data-question-preview-icon></span><span data-question-preview-text></span>' +
        '</div>' +
        '<label class="admin-switch">' +
        '<input type="checkbox" name="questions[' + idx + '][required]" value="1" checked>' +
        '<span class="admin-switch-track"></span> Réponse obligatoire</label>' +
        '<div class="admin-question-conditional-wrap">' +
        '<label style="font-family:var(--f-mono);font-size:10px;letter-spacing:0.06em;text-transform:uppercase;color:var(--ink-45);display:block;margin-bottom:4px;">Afficher seulement si (texte exact d\'une autre question)</label>' +
        '<input type="text" name="questions[' + idx + '][depends_on_text]" placeholder="Laisser vide = toujours affichée" style="margin-bottom:6px;">' +
        '<input type="text" name="questions[' + idx + '][depends_on_value]" placeholder="Valeur déclenchante (ex: Oui)">' +
        '</div>' +
        '</div>' +
        '<div class="admin-question-actions">' +
        '<button type="button" data-question-up aria-label="Monter">&uarr;</button>' +
        '<button type="button" data-question-down aria-label="Descendre">&darr;</button>' +
        '<button type="button" data-question-remove aria-label="Supprimer">&times;</button>' +
        '</div>';
      rowsHost.appendChild(row);
      wireRow(row);
      renumber();
    }

    rowsHost.querySelectorAll("[data-question-row]").forEach(wireRow);
    if (addBtn) addBtn.addEventListener("click", addRow);
    if (rowsHost.querySelectorAll("[data-question-row]").length === 0) addRow();
    renumber();
  }

  // Interrupteur "Appliquer une remise" : bascule le type+valeur de remise et garde
  // un champ caché "discount_type" à "none" quand l'interrupteur est désactivé.
  function initDiscountToggle() {
    document.querySelectorAll("[data-discount-toggle]").forEach(function (toggle) {
      var scope = toggle.closest(".admin-card") || document;
      var fieldsWrap = scope.querySelector("[data-discount-fields], [data-project-discount-fields]");
      var choiceSelect = scope.querySelector("[data-discount-choice], [data-project-discount-choice]");
      var hidden = scope.querySelector("[data-discounttype], [data-project-discount-type]");
      function sync() {
        var on = toggle.checked;
        if (fieldsWrap) fieldsWrap.style.display = on ? "" : "none";
        if (hidden) {
          hidden.value = on ? (choiceSelect ? choiceSelect.value : "percent") : "none";
          hidden.dispatchEvent(new Event("change"));
        }
      }
      toggle.addEventListener("change", sync);
      if (choiceSelect) choiceSelect.addEventListener("change", sync);
    });
  }

  // Affiche/masque le champ "Acompte demandé (%)" (toggle "Paiement avec acompte", factures).
  function initDepositToggle() {
    document.querySelectorAll("[data-deposit-toggle]").forEach(function (toggle) {
      var scope = toggle.closest(".admin-card") || document;
      var fieldsWrap = scope.querySelector("[data-deposit-fields]");
      var valueInput = scope.querySelector("[data-deposit-value]");
      function sync() {
        var on = toggle.checked;
        if (fieldsWrap) fieldsWrap.style.display = on ? "" : "none";
        if (!on && valueInput) valueInput.value = "";
      }
      toggle.addEventListener("change", sync);
    });
  }

  // Affiche/masque le formulaire "Planifier un événement" (page Planning).
  function initPlanningToggle() {
    var form = document.querySelector("[data-planning-form]");
    if (!form) return;
    document.querySelectorAll("[data-planning-toggle]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        form.hidden = !form.hidden;
        if (!form.hidden) form.scrollIntoView({ behavior: "smooth", block: "start" });
      });
    });
  }

  function initConfirmDelete() {
    document.querySelectorAll("[data-confirm]").forEach(function (form) {
      form.addEventListener("submit", function (e) {
        if (!window.confirm(form.getAttribute("data-confirm"))) {
          e.preventDefault();
        }
      });
    });
  }

  // Aperçu en direct du devis/facture (se met à jour pendant la saisie).
  // Groupes de pastilles de choix (type de projet, devise...), avec option "+ Autre" custom.
  function initChoiceGroups() {
    document.querySelectorAll("[data-choice-group]").forEach(function (group) {
      var field = group.closest(".admin-field");
      if (!field) return;
      var hidden = field.querySelector("[data-choice-hidden]");
      var customInput = field.querySelector("[data-choice-custom-input]");
      var buttons = group.querySelectorAll(".admin-choice-btn");

      function select(value, isCustomBtn) {
        buttons.forEach(function (b) {
          b.classList.toggle("active", b.getAttribute("data-choice-value") === value || (isCustomBtn && b.hasAttribute("data-choice-custom")));
        });
      }

      buttons.forEach(function (btn) {
        btn.addEventListener("click", function () {
          if (btn.hasAttribute("data-choice-custom")) {
            if (customInput) {
              customInput.hidden = false;
              customInput.focus();
              if (hidden) hidden.value = customInput.value;
            }
            select(null, true);
          } else {
            var value = btn.getAttribute("data-choice-value");
            if (hidden) hidden.value = value;
            if (customInput) customInput.hidden = true;
            select(value, false);
          }
        });
      });

      if (customInput) {
        customInput.addEventListener("input", function () {
          if (hidden) hidden.value = customInput.value;
        });
      }
    });
  }

  // Résumé tarifaire live du formulaire projet (montant initial, remise, prix final).
  function initProjectForm() {
    var initialInput = document.querySelector("[data-project-initial]");
    if (!initialInput) return;
    var discountTypeSelect = document.querySelector("[data-project-discount-type]");
    var discountValueInput = document.querySelector("[data-project-discount-value]");
    var discountValueWrap = document.querySelector("[data-project-discountvalue-wrap]");
    var currencyHidden = document.querySelector('input[name="currency"][data-choice-hidden]');
    var totalInitial = document.querySelector("[data-project-total-initial]");
    var totalFinal = document.querySelector("[data-project-total-final]");

    function fmt(n) {
      var currency = currencyHidden && currencyHidden.value ? currencyHidden.value : "FCFA";
      return new Intl.NumberFormat("fr-FR", { maximumFractionDigits: 0 }).format(Math.round(n || 0)) + " " + currency;
    }

    function update() {
      var initial = parseFloat(initialInput.value) || 0;
      var type = discountTypeSelect ? discountTypeSelect.value : "none";
      var value = discountValueInput ? parseFloat(discountValueInput.value) || 0 : 0;
      if (discountValueWrap) discountValueWrap.style.display = type === "none" ? "none" : "";

      var final = initial;
      if (type === "percent") final = initial - initial * (value / 100);
      else if (type === "fixed") final = initial - value;
      if (final < 0) final = 0;

      if (totalInitial) totalInitial.textContent = fmt(initial);
      if (totalFinal) totalFinal.textContent = fmt(final);
    }

    document.addEventListener("input", update);
    document.addEventListener("change", update);
    update();
  }

  function initDocPreview() {
    var preview = document.querySelector("[data-doc-preview]");
    if (!preview) return;

    var clientSelect = document.querySelector('select[name="client_id"]');
    var subjectInput = document.querySelector('input[name="subject"]');
    var issueDateInput = document.querySelector('input[name="issue_date"]');
    var currencyInput = document.querySelector('input[name="currency"]');
    var notesInput = document.querySelector('textarea[name="notes"]');
    var proformaCheckbox = document.querySelector('input[name="is_proforma"]');
    var lineitemsRows = document.querySelector('[data-lineitems-rows]');

    var previewClient = preview.querySelector('[data-preview-client]');
    var previewSubject = preview.querySelector('[data-preview-subject]');
    var previewDate = preview.querySelector('[data-preview-date]');
    var previewItems = preview.querySelector('[data-preview-items]');
    var previewNotes = preview.querySelector('[data-preview-notes]');
    var previewLabel = preview.querySelector('[data-preview-label]');

    function fmt(n, currency) {
      return new Intl.NumberFormat("fr-FR", { maximumFractionDigits: 0 }).format(Math.round(n || 0)) + " " + currency;
    }

    function mirrorText(srcSel, dstEl) {
      var src = document.querySelector(srcSel);
      if (src && dstEl) dstEl.textContent = src.textContent;
    }

    function mirrorVisibility(srcSel, dstEl) {
      var src = document.querySelector(srcSel);
      if (src && dstEl) dstEl.style.display = src.style.display === "none" ? "none" : "";
    }

    function update() {
      if (previewClient) {
        var opt = clientSelect ? clientSelect.options[clientSelect.selectedIndex] : null;
        previewClient.textContent = opt && opt.value ? opt.textContent : "—";
      }
      if (previewSubject) {
        var subjectVal = subjectInput ? subjectInput.value.trim() : "";
        previewSubject.textContent = subjectVal;
        previewSubject.style.display = subjectVal ? "block" : "none";
      }
      if (previewDate && issueDateInput && issueDateInput.value) {
        var parts = issueDateInput.value.split("-");
        if (parts.length === 3) previewDate.textContent = parts[2] + "/" + parts[1] + "/" + parts[0];
      }
      if (previewNotes) previewNotes.textContent = notesInput ? notesInput.value : "";
      if (previewLabel && proformaCheckbox) {
        previewLabel.textContent = proformaCheckbox.checked ? "PROFORMA" : "FACTURE";
      }

      if (previewItems && lineitemsRows) {
        var currency = currencyInput && currencyInput.value ? currencyInput.value : "FCFA";
        var rows = lineitemsRows.querySelectorAll("[data-row]");
        if (!rows.length) {
          previewItems.innerHTML = '<tr class="admin-doc-preview-empty-row"><td colspan="4">Ajoute une prestation…</td></tr>';
        } else {
          var frag = document.createDocumentFragment();
          rows.forEach(function (row) {
            var desc = row.querySelector('[name$="[description]"]');
            var qty = row.querySelector('[name$="[quantity]"]');
            var price = row.querySelector('[name$="[unit_price]"]');
            var q = parseFloat(qty ? qty.value : 0) || 0;
            var p = parseFloat(price ? price.value : 0) || 0;
            var tr = document.createElement("tr");
            var tdDesc = document.createElement("td");
            tdDesc.textContent = desc ? desc.value : "";
            var tdQty = document.createElement("td");
            tdQty.textContent = q || "";
            var tdPrice = document.createElement("td");
            tdPrice.textContent = fmt(p, currency);
            var tdTotal = document.createElement("td");
            tdTotal.textContent = fmt(q * p, currency);
            tr.appendChild(tdDesc);
            tr.appendChild(tdQty);
            tr.appendChild(tdPrice);
            tr.appendChild(tdTotal);
            frag.appendChild(tr);
          });
          previewItems.innerHTML = "";
          previewItems.appendChild(frag);
        }
      }

      mirrorText("[data-total-subtotal]", preview.querySelector("[data-preview-subtotal]"));
      mirrorText("[data-total-discount]", preview.querySelector("[data-preview-discount]"));
      mirrorText("[data-total-tax]", preview.querySelector("[data-preview-tax]"));
      mirrorText("[data-total-grand]", preview.querySelector("[data-preview-total]"));
      mirrorVisibility("[data-total-discount-row]", preview.querySelector("[data-preview-discount-row]"));
      mirrorVisibility("[data-total-tax-row]", preview.querySelector("[data-preview-tax-row]"));
    }

    document.addEventListener("input", update);
    document.addEventListener("change", update);
    update();
  }

  function initStampFilename() {
    document.querySelectorAll("[data-stamp-input]").forEach(function (input) {
      var label = input.closest(".admin-stamp-row") || document;
      var out = label.querySelector("[data-stamp-filename]");
      if (!out) return;
      input.addEventListener("change", function () {
        out.textContent = input.files && input.files[0] ? input.files[0].name : "";
      });
    });
  }

  function initSignaturePad() {
    document.querySelectorAll("[data-signature-pad]").forEach(function (canvas) {
      var ctx = canvas.getContext("2d");
      var scope = canvas.closest(".admin-subpanel") || document;
      var existingImg = scope.querySelector("[data-signature-existing]");
      var dataInput = scope.querySelector("[data-signature-data]");
      var clearInput = scope.querySelector("[data-clear-signature]");
      var statusEl = scope.querySelector("[data-signature-status]");
      var clearBtn = scope.querySelector("[data-signature-clear]");
      var drawing = false;
      var dirty = false;
      var lastX = 0;
      var lastY = 0;
      var cssWidth = 0;
      var cssHeight = 0;

      function paintExisting() {
        if (existingImg && existingImg.complete && existingImg.naturalWidth) {
          ctx.drawImage(existingImg, 0, 0, cssWidth, cssHeight);
        }
      }

      function resizeCanvas() {
        var rect = canvas.getBoundingClientRect();
        cssWidth = rect.width;
        cssHeight = rect.height;
        var ratio = window.devicePixelRatio || 1;
        canvas.width = cssWidth * ratio;
        canvas.height = cssHeight * ratio;
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        ctx.lineWidth = 2.5;
        ctx.lineCap = "round";
        ctx.lineJoin = "round";
        ctx.strokeStyle = "#0b0d0e";
        paintExisting();
      }
      resizeCanvas();
      if (existingImg && !existingImg.complete) {
        existingImg.addEventListener("load", paintExisting);
      }

      function pos(e) {
        var rect = canvas.getBoundingClientRect();
        var point = e.touches && e.touches.length ? e.touches[0] : e;
        return { x: point.clientX - rect.left, y: point.clientY - rect.top };
      }
      function start(e) {
        drawing = true;
        dirty = true;
        var p = pos(e);
        lastX = p.x;
        lastY = p.y;
        e.preventDefault();
      }
      function move(e) {
        if (!drawing) return;
        var p = pos(e);
        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
        lastX = p.x;
        lastY = p.y;
        e.preventDefault();
      }
      function end() { drawing = false; }

      canvas.addEventListener("mousedown", start);
      canvas.addEventListener("mousemove", move);
      window.addEventListener("mouseup", end);
      canvas.addEventListener("touchstart", start, { passive: false });
      canvas.addEventListener("touchmove", move, { passive: false });
      canvas.addEventListener("touchend", end);

      if (clearBtn) {
        clearBtn.addEventListener("click", function () {
          ctx.clearRect(0, 0, cssWidth, cssHeight);
          dirty = true;
          if (clearInput) clearInput.value = "1";
          if (dataInput) dataInput.value = "";
          if (statusEl) {
            statusEl.textContent = "Aucune signature enregistrée";
            statusEl.style.color = "var(--ink-45)";
          }
        });
      }

      var form = canvas.closest("form");
      if (form) {
        form.addEventListener("submit", function () {
          if (dirty && dataInput && clearInput && !clearInput.value) {
            dataInput.value = canvas.toDataURL("image/png");
          }
        });
      }
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initSidebar();
    initLineItems();
    initDocPreview();
    initChoiceGroups();
    initProjectForm();
    initSteps();
    initQuestions();
    initDiscountToggle();
    initDepositToggle();
    initStampFilename();
    initSignaturePad();
    initPlanningToggle();
    initConfirmDelete();
  });
})();
