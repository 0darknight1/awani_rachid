(function () {
  const cfg = window.SDBO_CONFIG || {};
  const COMPARE_KEY = "sdbo_compare_ids_v2";
  const FAV_KEY = "sdbo_fav_ids_v2";

  // ---------------------------------------------------------------------------
  // Toast helper
  // ---------------------------------------------------------------------------
  const toastEl = document.getElementById("cart-toast");
  let toastTimer = null;
  function showToast(msg) {
    if (!toastEl || !msg) return;
    toastEl.textContent = msg;
    toastEl.hidden = false;
    toastEl.classList.add("is-visible");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      toastEl.classList.remove("is-visible");
      toastEl.hidden = true;
    }, 3000);
  }

  // ---------------------------------------------------------------------------
  // Mobile menu toggle
  // ---------------------------------------------------------------------------
  const menuBtn = document.querySelector(".menu-toggle");
  const mainNav = document.getElementById("mainnav");
  if (menuBtn && mainNav) {
    menuBtn.addEventListener("click", () => {
      const open = mainNav.classList.toggle("open");
      menuBtn.setAttribute("aria-expanded", String(open));
      menuBtn.textContent = open ? "Fermer ×" : "Menu ☰";
    });
    mainNav.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        if (mainNav.classList.contains("open")) {
          mainNav.classList.remove("open");
          menuBtn.setAttribute("aria-expanded", "false");
          menuBtn.textContent = "Menu ☰";
        }
      });
    });
  }

  // ---------------------------------------------------------------------------
  // Slide-out Cart Drawer & AJAX Add / Update + Floating Mobile Cart Pill
  // ---------------------------------------------------------------------------
  const drawer = document.getElementById("cart-drawer");
  const backdrop = document.querySelector(".cart-backdrop");
  const drawerContent = document.getElementById("cart-drawer-content");
  const cartCountEls = document.querySelectorAll("[data-cart-count]");
  const cartSubtotalEls = document.querySelectorAll("[data-cart-subtotal]");
  const mobileCartFab = document.querySelector("[data-mobile-cart-fab]");

  function updateCartUI(data) {
    if (!data) return;
    if (typeof data.count !== "undefined") {
      const cnt = Number(data.count) || 0;
      cartCountEls.forEach((el) => (el.textContent = String(cnt)));
      if (mobileCartFab) {
        mobileCartFab.hidden = cnt <= 0;
      }
    }
    if (typeof data.subtotal_fmt === "string") {
      cartSubtotalEls.forEach((el) => (el.textContent = data.subtotal_fmt));
    }
    if (drawerContent && typeof data.html === "string") {
      drawerContent.innerHTML = data.html;
    }
  }

  async function fetchDrawer() {
    if (!cfg.ajaxUrl) return;
    const fd = new FormData();
    fd.append("action", "sdbo_cart_drawer");
    const res = await fetch(cfg.ajaxUrl, { method: "POST", body: fd, credentials: "same-origin" });
    const json = await res.json();
    if (json && json.success) updateCartUI(json.data);
  }

  function openDrawer() {
    if (!drawer) return;
    drawer.classList.add("is-open");
    drawer.setAttribute("aria-hidden", "false");
    document.body.classList.add("cart-drawer-open");
    if (backdrop) backdrop.classList.add("is-open");
    fetchDrawer();
  }

  function closeDrawer() {
    if (!drawer) return;
    drawer.classList.remove("is-open");
    drawer.setAttribute("aria-hidden", "true");
    document.body.classList.remove("cart-drawer-open");
    if (backdrop) backdrop.classList.remove("is-open");
  }

  document.querySelectorAll("[data-cart-toggle]").forEach((el) => {
    el.addEventListener("click", (e) => {
      e.preventDefault();
      openDrawer();
    });
  });
  document.querySelectorAll("[data-cart-close]").forEach((el) => {
    el.addEventListener("click", closeDrawer);
  });
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeDrawer();
  });

  async function addToCart(productId, qty) {
    const fd = new FormData();
    fd.append("action", "sdbo_cart_add");
    fd.append("nonce", cfg.nonce || "");
    fd.append("product_id", String(productId));
    fd.append("quantity", String(qty || 1));
    const res = await fetch(cfg.ajaxUrl, { method: "POST", body: fd, credentials: "same-origin" });
    const json = await res.json();
    if (json && json.success) {
      updateCartUI(json.data);
      openDrawer();
      showToast(json.data.message || "Produit ajouté au panier !");
    } else {
      showToast((json && json.data && json.data.message) || "Impossible d’ajouter ce produit.");
    }
  }

  async function updateCartItem(cartKey, newQty) {
    const fd = new FormData();
    fd.append("action", "sdbo_cart_update");
    fd.append("nonce", cfg.nonce || "");
    fd.append("cart_key", cartKey);
    fd.append("quantity", String(newQty));
    const res = await fetch(cfg.ajaxUrl, { method: "POST", body: fd, credentials: "same-origin" });
    const json = await res.json();
    if (json && json.success) {
      updateCartUI(json.data);
      if (json.data.message) showToast(json.data.message);
    }
  }

  document.addEventListener("click", (e) => {
    const addBtn = e.target.closest(".sdbo-ajax-add");
    if (addBtn) {
      e.preventDefault();
      addToCart(addBtn.dataset.productId, addBtn.dataset.quantity || 1);
      return;
    }
    const deltaBtn = e.target.closest("[data-cart-qty-delta]");
    if (deltaBtn) {
      const key = deltaBtn.dataset.cartKey;
      const cur = parseInt(deltaBtn.dataset.currentQty || "1", 10);
      const delta = parseInt(deltaBtn.dataset.cartQtyDelta || "0", 10);
      updateCartItem(key, Math.max(0, cur + delta));
      return;
    }
    const remBtn = e.target.closest("[data-cart-remove]");
    if (remBtn) {
      updateCartItem(remBtn.dataset.cartRemove, 0);
    }
  });

  // ---------------------------------------------------------------------------
  // Smart Live Search suggestions
  // ---------------------------------------------------------------------------
  const searchInput = document.querySelector("[data-smart-search]");
  const suggestionsBox = document.querySelector("[data-search-suggestions]");
  let searchDebounce = null;
  if (searchInput && suggestionsBox && cfg.restUrl) {
    searchInput.addEventListener("input", () => {
      clearTimeout(searchDebounce);
      const q = searchInput.value.trim();
      if (q.length < 2) {
        suggestionsBox.hidden = true;
        suggestionsBox.innerHTML = "";
        return;
      }
      searchDebounce = setTimeout(async () => {
        try {
          const res = await fetch(`${cfg.restUrl}/search?q=${encodeURIComponent(q)}`);
          const data = await res.json();
          const items = (data && data.items) || [];
          if (!items.length) {
            suggestionsBox.hidden = true;
            return;
          }
          suggestionsBox.innerHTML = items
            .map(
              (item) =>
                `<a href="${item.url}"><img src="${item.image}" alt=""><div><strong>${escapeHtml(
                  item.name
                )}</strong><small>${escapeHtml(item.price_fmt)}</small></div></a>`
            )
            .join("");
          suggestionsBox.hidden = false;
        } catch (_) {}
      }, 220);
    });
    document.addEventListener("click", (e) => {
      if (!e.target.closest(".smart-search")) suggestionsBox.hidden = true;
    });
  }

  // ---------------------------------------------------------------------------
  // Compare & Favorites (localStorage + REST hydration)
  // ---------------------------------------------------------------------------
  function readIds(key) {
    try {
      const arr = JSON.parse(localStorage.getItem(key) || "[]");
      return Array.isArray(arr) ? arr.map(Number).filter((n) => n > 0) : [];
    } catch (_) {
      return [];
    }
  }
  function saveIds(key, ids) {
    try {
      localStorage.setItem(key, JSON.stringify(Array.from(new Set(ids))));
    } catch (_) {}
  }

  const compareBar = document.querySelector("[data-compare-bar]");
  const compareCount = document.querySelector("[data-compare-count]");
  const compareClear = document.querySelector("[data-compare-clear]");

  function syncCompareUI() {
    const ids = readIds(COMPARE_KEY);
    document.querySelectorAll("[data-compare-product]").forEach((btn) => {
      const id = Number(btn.dataset.compareProduct);
      const active = ids.includes(id);
      btn.classList.toggle("selected", active);
      btn.setAttribute("aria-pressed", String(active));
      btn.textContent = active ? "✓ Dans le comparateur" : "⇄ Comparer";
    });
    if (compareBar && compareCount) {
      compareBar.hidden = ids.length === 0;
      compareCount.textContent = `${ids.length} produit${ids.length > 1 ? "s" : ""} sélectionné${ids.length > 1 ? "s" : ""}`;
    }
  }

  function syncFavUI() {
    const ids = readIds(FAV_KEY);
    document.querySelectorAll("[data-fav-product]").forEach((btn) => {
      const id = Number(btn.dataset.favProduct);
      const active = ids.includes(id);
      btn.classList.toggle("is-fav", active);
      btn.setAttribute("aria-pressed", String(active));
      btn.textContent = active ? "♥ Favori" : "♡ Favori";
    });
  }

  document.addEventListener("click", (e) => {
    const cmpBtn = e.target.closest("[data-compare-product]");
    if (cmpBtn) {
      const id = Number(cmpBtn.dataset.compareProduct);
      let ids = readIds(COMPARE_KEY);
      if (ids.includes(id)) {
        ids = ids.filter((x) => x !== id);
        showToast("Produit retiré du comparateur.");
      } else {
        if (ids.length >= 4) {
          showToast("Maximum 4 produits dans le comparateur.");
          return;
        }
        ids.push(id);
        showToast("Produit ajouté au comparateur !");
      }
      saveIds(COMPARE_KEY, ids);
      syncCompareUI();
      return;
    }

    const favBtn = e.target.closest("[data-fav-product]");
    if (favBtn) {
      const id = Number(favBtn.dataset.favProduct);
      let ids = readIds(FAV_KEY);
      if (ids.includes(id)) {
        ids = ids.filter((x) => x !== id);
        showToast("Retiré des favoris.");
      } else {
        ids.push(id);
        showToast("Ajouté à vos favoris ♥");
      }
      saveIds(FAV_KEY, ids);
      syncFavUI();
      if (document.getElementById("sdbo-favorites-root")) hydrateFavoritesPage();
    }
  });

  if (compareClear) {
    compareClear.addEventListener("click", () => {
      saveIds(COMPARE_KEY, []);
      syncCompareUI();
      if (document.getElementById("sdbo-compare-root")) hydrateComparePage();
    });
  }

  async function hydrateComparePage() {
    const root = document.getElementById("sdbo-compare-root");
    if (!root || !cfg.restUrl) return;
    const ids = readIds(COMPARE_KEY);
    if (!ids.length) {
      root.innerHTML = `<div class="panel" style="padding:28px;border-radius:16px;text-align:center;"><p>Aucun produit sélectionné pour la comparaison.</p><a class="btn small" href="${cfg.shopUrl}">Parcourir le catalogue →</a></div>`;
      return;
    }
    const res = await fetch(`${cfg.restUrl}/products-by-ids?ids=${ids.join(",")}`);
    const data = await res.json();
    const items = (data && data.items) || [];
    if (!items.length) {
      root.innerHTML = `<p class="empty">Aucun produit trouvé.</p>`;
      return;
    }
    const rows = [
      ["Image", (p) => `<a href="${p.url}"><img src="${p.image}" alt="" style="width:90px;height:90px;object-fit:contain;"></a>`],
      ["Prix détail", (p) => `<strong class="product-price">${escapeHtml(p.price_fmt)}</strong>`],
      ["Prix gros indicatif", (p) => (p.wholesale_price > 0 ? `${Math.round(p.wholesale_price).toLocaleString("fr-FR")} MAD (dès ${p.wholesale_min} u.)` : "Sur devis")],
      ["Catégorie", (p) => escapeHtml(p.category)],
      ["Marque", (p) => escapeHtml(p.brand || "—")],
      ["Référence", (p) => escapeHtml(p.model || p.sku || "—")],
      ["Capacité", (p) => escapeHtml(p.capacity || "—")],
      ["Garantie", (p) => (p.warranty_months > 0 ? `${p.warranty_months} mois` : "SAV standard")],
      ["Disponibilité", (p) => (p.in_stock ? "En stock" : "Indisponible")],
      ["Action", (p) => `<button type="button" class="btn small sdbo-ajax-add" data-product-id="${p.id}">Ajouter +</button>`],
    ];
    root.innerHTML = `
      <div class="panel" style="padding:18px;border-radius:16px;overflow-x:auto;">
        <table class="sdbo-table compare-matrix">
          <thead>
            <tr>
              <th>Critère</th>
              ${items.map((p) => `<th><a href="${p.url}">${escapeHtml(p.name)}</a></th>`).join("")}
            </tr>
          </thead>
          <tbody>
            ${rows
              .map(
                ([label, fn]) =>
                  `<tr><th>${label}</th>${items.map((p) => `<td>${fn(p)}</td>`).join("")}</tr>`
              )
              .join("")}
          </tbody>
        </table>
      </div>`;
  }

  async function hydrateFavoritesPage() {
    const root = document.getElementById("sdbo-favorites-root");
    if (!root || !cfg.restUrl) return;
    const ids = readIds(FAV_KEY);
    if (!ids.length) {
      root.innerHTML = `<div class="panel" style="padding:28px;border-radius:16px;text-align:center;"><p>Vous n’avez pas encore de produits favoris.</p><a class="btn small" href="${cfg.shopUrl}">Découvrir la boutique →</a></div>`;
      return;
    }
    const res = await fetch(`${cfg.restUrl}/products-by-ids?ids=${ids.join(",")}`);
    const data = await res.json();
    const items = (data && data.items) || [];
    root.innerHTML = `<div class="products">${items
      .map(
        (p) => `
      <article class="product-card">
        <a class="product-photo" href="${p.url}">
          <span class="badge">${p.in_stock ? "DISPONIBLE" : "INDISPONIBLE"}</span>
          <img src="${p.image}" alt="${escapeHtml(p.name)}">
        </a>
        <div class="product-body">
          <small class="eyebrow">${escapeHtml(p.category)}</small>
          <h3><a href="${p.url}">${escapeHtml(p.name)}</a></h3>
          <strong class="product-price">${escapeHtml(p.price_fmt)}</strong>
          <button type="button" class="btn small sdbo-ajax-add" data-product-id="${p.id}">Ajouter au panier +</button>
          <div class="sdbo-card-tools">
            <button type="button" class="sdbo-fav-btn is-fav" data-fav-product="${p.id}" aria-pressed="true">♥ Retirer</button>
          </div>
        </div>
      </article>`
      )
      .join("")}</div>`;
  }

  syncCompareUI();
  syncFavUI();
  hydrateComparePage();
  hydrateFavoritesPage();

  // ---------------------------------------------------------------------------
  // Smart Assistant Panel & Callback Form
  // ---------------------------------------------------------------------------
  const assistantPanel = document.getElementById("sdbo-market-assistant");
  const assistantMessages = document.querySelector("[data-assistant-messages]");
  const assistantForm = document.querySelector("[data-assistant-form]");
  const assistantInput = document.querySelector("[data-assistant-input]");

  function toggleAssistant(open) {
    if (!assistantPanel) return;
    assistantPanel.classList.toggle("is-open", open);
    assistantPanel.classList.toggle("open", open);
    assistantPanel.setAttribute("aria-hidden", String(!open));
    document.querySelectorAll("[data-assistant-open]").forEach((btn) => {
      btn.setAttribute("aria-expanded", String(open));
    });
    if (open && assistantInput) assistantInput.focus();
  }

  document.querySelectorAll("[data-assistant-open]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const currentlyOpen = assistantPanel && (assistantPanel.classList.contains("open") || assistantPanel.classList.contains("is-open"));
      toggleAssistant(btn.classList.contains("assistant-launcher") ? !currentlyOpen : true);
    });
  });
  document.querySelectorAll("[data-assistant-close]").forEach((btn) => {
    btn.addEventListener("click", () => toggleAssistant(false));
  });
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") toggleAssistant(false);
  });

  async function askAssistant(question) {
    if (!assistantMessages || !cfg.restUrl || !question.trim()) return;
    const uBubble = document.createElement("p");
    uBubble.className = "assistant-bubble user";
    uBubble.textContent = question;
    assistantMessages.appendChild(uBubble);
    assistantMessages.scrollTop = assistantMessages.scrollHeight;

    try {
      const res = await fetch(`${cfg.restUrl}/assistant`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: question }),
      });
      const data = await res.json();
      const bWrap = document.createElement("div");
      bWrap.className = "assistant-bubble bot";
      let html = `<div>${escapeHtml(data.reply || "")}</div>`;
      if (data.link && data.link.url) {
        html += `<p style="margin:8px 0 0;"><a class="btn small" href="${data.link.url}">${escapeHtml(data.link.label)}</a></p>`;
      }
      if (Array.isArray(data.items) && data.items.length) {
        html += `<div class="assistant-product-list">${data.items
          .map(
            (i) =>
              `<a class="assistant-product-chip" href="${i.url}"><img src="${i.image}" alt=""><div><strong>${escapeHtml(
                i.name
              )}</strong><span>${escapeHtml(i.price_fmt)}</span></div></a>`
          )
          .join("")}</div>`;
      }
      bWrap.innerHTML = html;
      assistantMessages.appendChild(bWrap);
      assistantMessages.scrollTop = assistantMessages.scrollHeight;
    } catch (_) {}
  }

  if (assistantForm && assistantInput) {
    assistantForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const q = assistantInput.value.trim();
      assistantInput.value = "";
      askAssistant(q);
    });
  }
  document.querySelectorAll("[data-assistant-example]").forEach((btn) => {
    btn.addEventListener("click", () => askAssistant(btn.dataset.assistantExample || ""));
  });

  const cbForm = document.querySelector("[data-callback-form]");
  const cbStatus = document.querySelector("[data-callback-status]");
  if (cbForm && cfg.restUrl) {
    cbForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(cbForm);
      const payload = {
        name: fd.get("name"),
        phone: fd.get("phone"),
        preferredTime: fd.get("preferredTime"),
        message: fd.get("message"),
      };
      const res = await fetch(`${cfg.restUrl}/callback`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload),
      });
      const data = await res.json();
      if (cbStatus) cbStatus.textContent = (data && data.message) || "Demande envoyée.";
      if (data && data.ok) cbForm.reset();
    });
  }

  function escapeHtml(str) {
    return String(str || "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }
})();
