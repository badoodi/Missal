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

  function initConfirmDelete() {
    document.querySelectorAll("[data-confirm]").forEach(function (form) {
      form.addEventListener("submit", function (e) {
        if (!window.confirm(form.getAttribute("data-confirm"))) {
          e.preventDefault();
        }
      });
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initSidebar();
    initLineItems();
    initConfirmDelete();
  });
})();
