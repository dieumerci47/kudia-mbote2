<?php
require_once("controllers/admin_controller.php");
// Note moyenne du catalogue
$sommeNotes = 0; $nbNotes = 0;
foreach ($plats as $p) { if ($p->note > 0) { $sommeNotes += $p->note; $nbNotes++; } }
$noteMoyenne = $nbNotes ? round($sommeNotes / $nbNotes, 1) : 0;
$nbAvis = 0; foreach ($plats as $p) { $nbAvis += $p->nb_avis; }
$maxAvis = 0; foreach ($topPlats as $p) { $maxAvis = max($maxAvis, $p->nb_avis); }
$maxAvis = $maxAvis ?: 1;

$badgeStatutCommande = [
  'nouvelle' => 'badge--ink', 'en_preparation' => 'badge--warn', 'livree' => 'badge--ok', 'annulee' => 'badge--ink',
];
$libelleStatutCommande = [
  'nouvelle' => 'Nouvelle', 'en_preparation' => 'En préparation', 'livree' => 'Livrée', 'annulee' => 'Annulée',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Administration — Kudia Mboté</title>
<link rel="stylesheet" href="assets/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body data-screen-label="Admin">

<div class="admin">
  <!-- SIDEBAR -->
  <aside class="admin__side">
    <div class="admin__brand"><img src="images/logo.png" alt="" /><b>Kudia Admin</b></div>
    <nav class="admin__nav" id="anav">
      <button class="active" data-sec="stats"><i class="fa-solid fa-chart-line"></i> Tableau de bord</button>
      <button data-sec="plats"><i class="fa-solid fa-utensils"></i> Plats</button>
      <button data-sec="commandes"><i class="fa-solid fa-bag-shopping"></i> Commandes</button>
      <button data-sec="resas"><i class="fa-regular fa-calendar"></i> Réservations</button>
      <button data-sec="messages"><i class="fa-regular fa-envelope"></i> Messages</button>
      <button data-sec="avis"><i class="fa-solid fa-star"></i> Avis</button>
    </nav>
    <div style="margin-top:auto;display:flex;flex-direction:column;gap:6px">
      <a href="index.php"><i class="fa-solid fa-globe"></i> Voir le site</a>
      <a href="controllers/auth_controller.php?action=logout"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="admin__main">
    <!-- ===== STATS ===== -->
    <section data-sec="stats">
      <div class="admin__head">
        <div><h1 class="admin__title">Tableau de bord</h1><p class="muted">Vue d'ensemble · <?= date('F Y') ?></p></div>
        <div class="wrap-gap"><span class="badge badge--ok"><i class="fa-solid fa-circle"></i> En ligne</span></div>
      </div>
      <div class="stat-grid">
        <div class="stat"><div class="stat__ic" style="background:var(--orange-tint);color:var(--orange-deep)"><i class="fa-solid fa-bag-shopping"></i></div>
          <div class="stat__val"><?= (int) $stats->nb_commandes ?></div><div class="stat__label">Commandes</div></div>
        <div class="stat"><div class="stat__ic" style="background:var(--green-tint);color:var(--green-deep)"><i class="fa-solid fa-sack-dollar"></i></div>
          <div class="stat__val"><?= fmt($stats->chiffre_affaires) ?></div><div class="stat__label">Chiffre d'affaires (FCFA)</div></div>
        <div class="stat"><div class="stat__ic" style="background:#eaf1fb;color:#234a86"><i class="fa-solid fa-users"></i></div>
          <div class="stat__val"><?= $nbUtilisateurs ?></div><div class="stat__label">Utilisateurs inscrits</div></div>
        <div class="stat"><div class="stat__ic" style="background:#fbf0d6;color:#97701b"><i class="fa-solid fa-star"></i></div>
          <div class="stat__val"><?= $noteMoyenne ?></div><div class="stat__label">Note moyenne</div><div class="stat__delta"><span class="muted"><?= $nbAvis ?> avis</span></div></div>
      </div>

      <div style="display:grid;grid-template-columns:1fr;gap:18px;margin-top:18px">
        <div class="panel">
          <h2 style="font-size:1.3rem;margin-bottom:14px">Plats les plus commentés</h2>
          <div id="topDishes">
            <?php foreach ($topPlats as $p): ?>
              <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px">
                <img src="<?= e($p->image) ?>" style="width:42px;height:42px;border-radius:10px;object-fit:cover" alt="">
                <div style="flex:1"><div style="font-weight:700;font-size:.9rem"><?= e($p->nom) ?></div>
                  <div class="track" style="height:6px;border-radius:99px;background:var(--line);overflow:hidden;margin-top:5px"><div style="height:100%;width:<?= $p->nb_avis / $maxAvis * 100 ?>%;background:linear-gradient(90deg,var(--orange),var(--gold))"></div></div></div>
                <b style="font-size:.9rem"><?= $p->nb_avis ?></b>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== PLATS ===== -->
    <section data-sec="plats" style="display:none">
      <div class="admin__head">
        <div><h1 class="admin__title">Gestion des plats</h1><p class="muted">Ajouter, modifier, supprimer · prix & photos</p></div>
        <button class="btn btn--primary" onclick="openDish()"><i class="fa-solid fa-plus"></i> Ajouter un plat</button>
      </div>
      <div class="table-wrap">
        <table class="data"><thead><tr><th>Plat</th><th>Catégorie</th><th>Prix</th><th>Note</th><th>Statut</th><th style="text-align:right">Actions</th></tr></thead>
          <tbody id="dishRows">
            <?php foreach ($plats as $p): ?>
              <tr>
                <td><div class="cell-dish"><img src="<?= e($p->image) ?>" alt=""><b><?= e($p->nom) ?></b></div></td>
                <td><span class="badge badge--orange"><?= e($p->categorie) ?></span></td>
                <td><b><?= fmt($p->prix) ?> FCFA</b></td>
                <td><?= starHtml((float) $p->note) ?> <span class="muted"><?= e($p->note) ?></span></td>
                <td><span class="badge <?= $p->disponible ? 'badge--ok' : 'badge--ink' ?>"><?= $p->disponible ? 'Disponible' : 'Indisponible' ?></span></td>
                <td><div class="tac-btns" style="justify-content:flex-end">
                  <button title="Modifier"
                    data-id="<?= $p->id ?>"
                    data-nom="<?= e($p->nom) ?>"
                    data-cat="<?= e($p->categorie) ?>"
                    data-prix="<?= $p->prix ?>"
                    data-desc="<?= e($p->description) ?>"
                    data-image="<?= e($p->image) ?>"
                    onclick="openDish(this)"><i class="fa-solid fa-pen"></i></button>
                  <form method="POST" action="controllers/admin_controller.php" style="display:inline" onsubmit="return confirm('Supprimer ce plat ?')">
                    <input type="hidden" name="action" value="plat_delete" /><input type="hidden" name="id" value="<?= $p->id ?>" />
                    <button class="danger" title="Supprimer" type="submit"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </div></td>
              </tr>
            <?php endforeach; ?>
          </tbody></table>
      </div>
      <p class="php-hint" style="margin-top:14px"><b>PHP&nbsp;:</b> CRUD sur table <b>plats</b> + move_uploaded_file() pour les photos</p>
    </section>

    <!-- ===== COMMANDES ===== -->
    <section data-sec="commandes" style="display:none">
      <div class="admin__head"><div><h1 class="admin__title">Commandes</h1><p class="muted">Suivi & statuts</p></div></div>
      <div class="table-wrap">
        <table class="data"><thead><tr><th>N°</th><th>Client</th><th>Articles</th><th>Total</th><th>Statut</th><th style="text-align:right">Facture</th></tr></thead>
        <tbody>
          <?php foreach ($commandes as $c): ?>
            <tr>
              <td><b><?= e($c->numero) ?></b></td>
              <td><?= e($c->nom_client) ?></td>
              <td class="muted"><?= $c->nb_articles ?> article(s)</td>
              <td><b><?= fmt($c->total) ?> FCFA</b></td>
              <td>
                <form method="POST" action="controllers/admin_controller.php" style="margin:0">
                  <input type="hidden" name="action" value="commande_statut" /><input type="hidden" name="id" value="<?= $c->id ?>" />
                  <select name="statut" class="select" style="padding:6px 10px;font-size:.82rem" onchange="this.form.submit()">
                    <?php foreach ($libelleStatutCommande as $val => $lib): ?>
                      <option value="<?= $val ?>" <?= $c->statut === $val ? 'selected' : '' ?>><?= $lib ?></option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
              <td style="text-align:right"><a href="facture.php?num=<?= urlencode($c->numero) ?>" class="btn btn--ghost btn--sm"><i class="fa-solid fa-file-invoice"></i></a></td>
            </tr>
          <?php endforeach; ?>
        </tbody></table>
      </div>
    </section>

    <!-- ===== RESAS ===== -->
    <section data-sec="resas" style="display:none">
      <div class="admin__head"><div><h1 class="admin__title">Réservations</h1><p class="muted">Demandes reçues</p></div></div>
      <div class="table-wrap">
        <table class="data"><thead><tr><th>Client</th><th>Téléphone</th><th>Date & heure</th><th>Pers.</th><th>Statut</th><th style="text-align:right">Actions</th></tr></thead>
        <tbody>
          <?php
            $badgeResa = ['en_attente' => 'badge--warn', 'confirmee' => 'badge--ok', 'refusee' => 'badge--ink', 'annulee' => 'badge--ink'];
            $libResa   = ['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'refusee' => 'Refusée', 'annulee' => 'Annulée'];
          ?>
          <?php foreach ($reservations as $r): ?>
            <tr>
              <td><b><?= e($r->nom) ?></b></td>
              <td><?= e($r->telephone) ?></td>
              <td><?= date('d/m/Y', strtotime($r->date_reservation)) ?> · <?= substr($r->heure, 0, 5) ?></td>
              <td><?= $r->nb_personnes ?></td>
              <td><span class="badge <?= $badgeResa[$r->statut] ?>"><?= $libResa[$r->statut] ?></span></td>
              <td style="text-align:right"><div class="tac-btns" style="justify-content:flex-end">
                <form method="POST" action="controllers/admin_controller.php" style="display:inline">
                  <input type="hidden" name="action" value="resa_statut" /><input type="hidden" name="id" value="<?= $r->id ?>" /><input type="hidden" name="statut" value="confirmee" />
                  <button title="Confirmer" type="submit"><i class="fa-solid fa-check"></i></button>
                </form>
                <form method="POST" action="controllers/admin_controller.php" style="display:inline">
                  <input type="hidden" name="action" value="resa_statut" /><input type="hidden" name="id" value="<?= $r->id ?>" /><input type="hidden" name="statut" value="refusee" />
                  <button class="danger" title="Refuser" type="submit"><i class="fa-solid fa-xmark"></i></button>
                </form>
              </div></td>
            </tr>
          <?php endforeach; ?>
        </tbody></table>
      </div>
    </section>

    <!-- ===== MESSAGES ===== -->
    <section data-sec="messages" style="display:none">
      <div class="admin__head"><div><h1 class="admin__title">Messages reçus</h1><p class="muted">Formulaire de contact</p></div></div>
      <div id="msgList" style="display:flex;flex-direction:column;gap:14px">
        <?php foreach ($messages as $m): ?>
          <div class="panel" style="padding:18px">
            <div class="between" style="margin-bottom:8px">
              <div style="display:flex;gap:12px;align-items:center"><div class="review__av" style="width:40px;height:40px;border-radius:50%;background:var(--green);color:#fff;display:grid;place-items:center;font-weight:800"><?= e(strtoupper(substr($m->nom, 0, 1))) ?></div>
              <div><b><?= e($m->nom . ' ' . ($m->prenom ?? '')) ?></b> <?php if ($m->sujet): ?><span class="badge badge--orange" style="font-size:.68rem"><?= e($m->sujet) ?></span><?php endif; ?><div class="muted" style="font-size:.82rem"><?= e($m->email) ?> · <?= date('d/m/Y', strtotime($m->date_envoi)) ?></div></div></div>
              <div class="tac-btns">
                <a href="mailto:<?= e($m->email) ?>" title="Répondre" class="btn btn--ghost btn--sm"><i class="fa-solid fa-reply"></i></a>
                <form method="POST" action="controllers/admin_controller.php" style="display:inline" onsubmit="return confirm('Supprimer ce message ?')">
                  <input type="hidden" name="action" value="message_delete" /><input type="hidden" name="id" value="<?= $m->id ?>" />
                  <button class="danger" title="Supprimer" type="submit"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div>
            </div>
            <p style="color:var(--ink-soft);font-size:.94rem"><?= e($m->message) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- ===== AVIS ===== -->
    <section data-sec="avis" style="display:none">
      <div class="admin__head"><div><h1 class="admin__title">Modération des avis</h1><p class="muted">Avis clients sur les plats</p></div></div>
      <div class="table-wrap">
        <table class="data"><thead><tr><th>Client</th><th>Plat</th><th>Note</th><th>Commentaire</th><th>Statut</th><th style="text-align:right">Actions</th></tr></thead>
        <tbody id="avisRows">
          <?php
            $badgeAvis = ['en_attente' => 'badge--warn', 'approuve' => 'badge--ok', 'rejete' => 'badge--ink'];
            $libAvis   = ['en_attente' => 'En attente', 'approuve' => 'Approuvé', 'rejete' => 'Rejeté'];
          ?>
          <?php foreach ($avis as $a): ?>
            <tr>
              <td><b><?= e($a->nom_client) ?></b></td>
              <td><?= e($a->plat_nom) ?></td>
              <td><?= starHtml((float) $a->note) ?></td>
              <td class="muted"><?= e($a->commentaire) ?></td>
              <td><span class="badge <?= $badgeAvis[$a->statut] ?>"><?= $libAvis[$a->statut] ?></span></td>
              <td style="text-align:right"><div class="tac-btns" style="justify-content:flex-end">
                <form method="POST" action="controllers/admin_controller.php" style="display:inline">
                  <input type="hidden" name="action" value="avis_statut" /><input type="hidden" name="id" value="<?= $a->id ?>" /><input type="hidden" name="statut" value="approuve" />
                  <button title="Approuver" type="submit"><i class="fa-solid fa-check"></i></button>
                </form>
                <form method="POST" action="controllers/admin_controller.php" style="display:inline" onsubmit="return confirm('Supprimer cet avis ?')">
                  <input type="hidden" name="action" value="avis_delete" /><input type="hidden" name="id" value="<?= $a->id ?>" />
                  <button class="danger" title="Supprimer" type="submit"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div></td>
            </tr>
          <?php endforeach; ?>
        </tbody></table>
      </div>
    </section>
  </main>
</div>

<!-- ===== MODAL : Ajouter / Modifier plat ===== -->
<div class="modal-bg" id="dishModal">
  <div class="modal">
    <div class="modal__head"><h3 id="dishModalTitle">Ajouter un plat</h3><button class="x-btn" onclick="closeDish()"><i class="fa-solid fa-xmark"></i></button></div>
    <form method="POST" action="controllers/admin_controller.php" enctype="multipart/form-data">
      <input type="hidden" name="action" value="plat_save" />
      <input type="hidden" name="id" id="dId" value="" />
      <input type="hidden" name="image_actuelle" id="dImage" value="" />
      <div class="modal__body">
        <div class="field"><label>Photo du plat</label>
          <label class="dropzone" for="imgUp"><i class="fa-solid fa-cloud-arrow-up"></i><b>Glissez une image</b> ou cliquez pour parcourir<br><span style="font-size:.82rem">JPG / PNG — max 2 Mo</span></label>
          <input type="file" id="imgUp" name="photo" accept="image/*" hidden onchange="previewImg(event)" />
          <img id="imgPrev" style="display:none;margin-top:12px;border-radius:var(--r);max-height:160px;object-fit:cover;width:100%" alt="" />
        </div>
        <div class="field"><label>Nom du plat <span class="req">*</span></label><input class="input" id="dName" name="nom" required placeholder="ex : Poulet à la moambé" /></div>
        <div class="row-2">
          <div class="field"><label>Catégorie <span class="req">*</span></label>
            <select class="select" id="dCat" name="categorie">
              <?php foreach ($categories as $c): ?>
                <option value="<?= e($c->nom) ?>"><?= e($c->nom) ?></option>
              <?php endforeach; ?>
            </select></div>
          <div class="field"><label>Prix (FCFA) <span class="req">*</span></label><input class="input" id="dPrice" name="prix" type="number" required placeholder="4500" /></div>
        </div>
        <div class="field"><label>Description</label><textarea class="textarea" id="dDesc" name="description" style="min-height:80px" placeholder="Ingrédients, accompagnement…"></textarea></div>
        <p class="php-hint"><b>PHP&nbsp;:</b> move_uploaded_file($_FILES['photo']) → INSERT / UPDATE plats</p>
      </div>
      <div class="modal__foot"><button type="button" class="btn btn--ghost" onclick="closeDish()">Annuler</button><button type="submit" class="btn btn--primary"><i class="fa-solid fa-check"></i> Enregistrer</button></div>
    </form>
  </div>
</div>

<script src="assets/app.js?v=4"></script>
<script>
  // changement de section
  document.querySelectorAll("#anav button").forEach(b => b.addEventListener("click", () => {
    document.querySelectorAll("#anav button").forEach(x => x.classList.remove("active"));
    b.classList.add("active");
    document.querySelectorAll(".admin__main > section").forEach(s => s.style.display = s.dataset.sec === b.dataset.sec ? "block" : "none");
  }));

  // modale plat : ouverture (le bouton « Modifier » porte les données du plat)
  function openDish(btn){
    const t = document.getElementById("dishModalTitle");
    const prev = document.getElementById("imgPrev");
    if (btn) {
      t.textContent = "Modifier le plat";
      dId.value = btn.dataset.id;
      dName.value = btn.dataset.nom;
      dCat.value = btn.dataset.cat;
      dPrice.value = btn.dataset.prix;
      dDesc.value = btn.dataset.desc;
      document.getElementById("dImage").value = btn.dataset.image || "";
      prev.src = btn.dataset.image; prev.style.display = btn.dataset.image ? "block" : "none";
    } else {
      t.textContent = "Ajouter un plat";
      dId.value = ""; dName.value = ""; dPrice.value = ""; dDesc.value = "";
      document.getElementById("dImage").value = "";
      prev.style.display = "none";
    }
    document.getElementById("dishModal").classList.add("open");
  }
  function closeDish(){ document.getElementById("dishModal").classList.remove("open"); }
  function previewImg(e){ const f = e.target.files[0]; if(!f) return; const p = document.getElementById("imgPrev"); p.src = URL.createObjectURL(f); p.style.display = "block"; }
</script>
</body>
</html>
