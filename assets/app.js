/* ============================================================
   KUDIA MBOTÉ — app.js
   Interactions d'interface + gestion du panier côté client
   (mise à jour directe du DOM, sans rechargement de page).
   La session PHP est tenue à jour en arrière-plan pour la
   validation de commande.
   ============================================================ */

/* ---- Menu mobile (drawer) ---- */
function initDrawer() {
  const burger = document.querySelector(".nav__burger");
  const drawer = document.querySelector(".drawer");
  if (!burger || !drawer) return;
  burger.addEventListener("click", () => drawer.classList.add("open"));
  drawer.addEventListener("click", (e) => {
    if (e.target.classList.contains("drawer__bg") || e.target.closest("a")) {
      drawer.classList.remove("open");
    }
  });
}

/* ---- Notification temporaire (toast) ---- */
function toast(message, icon = "fa-circle-check") {
  let wrap = document.querySelector(".toast-wrap");
  if (!wrap) {
    wrap = document.createElement("div");
    wrap.className = "toast-wrap";
    document.body.appendChild(wrap);
  }
  const t = document.createElement("div");
  t.className = "toast";
  t.innerHTML = `<i class="fa-solid ${icon}"></i><span>${message}</span>`;
  wrap.appendChild(t);
  setTimeout(() => {
    t.style.transition = "opacity .3s, transform .3s";
    t.style.opacity = "0";
    t.style.transform = "translateY(10px)";
    setTimeout(() => t.remove(), 300);
  }, 2400);
}

/* ---- Format prix à la française : 4500 -> « 4 500 » ---- */
function fmt(n) {
  return Number(n).toLocaleString("fr-FR");
}

/* ---- Badge du panier dans la barre de navigation ---- */
function majBadge(count) {
  document.querySelectorAll("[data-cart-count]").forEach((el) => {
    el.textContent = count;
    el.style.display = count > 0 ? "" : "none";
  });
}

/* ---- Enregistre une action panier dans la session (arrière-plan) ---- */
function persistPanier(action, id, quantite) {
  const body = new URLSearchParams();
  body.set("action", action);
  if (id != null) body.set("id", id);
  if (quantite != null) body.set("quantite", quantite);
  body.set("ajax", "1");
  return fetch("controllers/panier_controller.php", { method: "POST", body })
    .then((r) => r.json())
    .catch(() => null);
}

/* ============================================================
   Ajout au panier (accueil, menu, fiche plat)
   ============================================================ */
function initAjoutPanier() {
  document.addEventListener("submit", (e) => {
    const form = e.target.closest("form[data-cart-add]");
    if (!form) return;
    e.preventDefault();
    const id = form.querySelector('[name="id"]').value;
    const champQte = form.querySelector('[name="quantite"]');
    const qte = champQte ? parseInt(champQte.value, 10) || 1 : 1;
    persistPanier("ajouter", id, qte).then((json) => {
      if (json && typeof json.count === "number") majBadge(json.count);
      toast("Plat ajouté au panier", "fa-basket-shopping");
    });
  });
}

/* ============================================================
   Page panier : quantités, suppression, type — tout en JS
   ============================================================ */
function initPagePanier() {
  const main = document.querySelector("[data-panier]");
  if (!main) return;
  let type = main.dataset.initType || "livraison";

  function recompute() {
    const lignes = main.querySelectorAll("[data-line]");
    let sousTotal = 0;
    let nbArticles = 0;
    lignes.forEach((l) => {
      const prix = +l.dataset.price;
      const qty = +l.dataset.qty;
      sousTotal += prix * qty;
      nbArticles += qty;
      const sub = l.querySelector("[data-line-sub]");
      if (sub) sub.textContent = fmt(prix * qty);
    });

    const frais = type === "livraison" ? 1000 : 0;
    const setText = (sel, val) => { const el = main.querySelector(sel); if (el) el.textContent = val; };
    setText("[data-count]", lignes.length);
    setText("[data-soustotal]", fmt(sousTotal) + " FCFA");
    setText("[data-livraison]", frais ? fmt(frais) + " FCFA" : "Gratuit");
    const totalEl = main.querySelector("[data-total]");
    if (totalEl) totalEl.innerHTML = fmt(sousTotal + frais) + ' <small style="font-size:.9rem">FCFA</small>';

    majBadge(nbArticles);
    if (lignes.length === 0) afficherPanierVide();
  }

  function afficherPanierVide() {
    main.innerHTML =
      '<div class="panel empty-cart"><i class="fa-solid fa-basket-shopping"></i>' +
      '<h2 style="font-size:1.8rem;margin:14px 0 6px">Votre panier est vide</h2>' +
      '<p class="muted" style="margin-bottom:22px">Parcourez notre carte et ajoutez vos plats préférés.</p>' +
      '<a href="menu.php" class="btn btn--primary btn--lg">Voir le menu</a></div>';
  }

  main.addEventListener("click", (e) => {
    // Choix livraison / sur place
    const btnType = e.target.closest("button[data-type]");
    if (btnType) {
      type = btnType.dataset.type;
      main.querySelectorAll("[data-type]").forEach((x) => x.classList.toggle("active", x === btnType));
      const input = main.querySelector("[data-type-input]");
      if (input) input.value = type;
      const addr = main.querySelector("[data-addr]");
      if (addr) {
        addr.style.display = type === "livraison" ? "" : "none";
        const champ = addr.querySelector("input");
        if (champ) champ.required = type === "livraison";
      }
      recompute();
      return;
    }

    // Vider le panier
    if (e.target.closest("[data-clear]")) {
      persistPanier("vider");
      main.querySelectorAll("[data-line]").forEach((l) => l.remove());
      recompute();
      return;
    }

    // Actions sur une ligne
    const ligne = e.target.closest("[data-line]");
    if (!ligne) return;
    const id = ligne.dataset.id;

    if (e.target.closest("[data-inc]")) {
      const q = (+ligne.dataset.qty) + 1;
      ligne.dataset.qty = q;
      ligne.querySelector("[data-qty]").textContent = q;
      persistPanier("definir", id, q);
      recompute();
    } else if (e.target.closest("[data-dec]")) {
      const q = (+ligne.dataset.qty) - 1;
      if (q <= 0) {
        ligne.remove();
        persistPanier("retirer", id);
      } else {
        ligne.dataset.qty = q;
        ligne.querySelector("[data-qty]").textContent = q;
        persistPanier("definir", id, q);
      }
      recompute();
    } else if (e.target.closest("[data-remove]")) {
      ligne.remove();
      persistPanier("retirer", id);
      recompute();
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  initDrawer();
  initAjoutPanier();
  initPagePanier();
});
