<?php require_once("controllers/compte_controller.php"); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Mon espace — Kudia Mboté</title>
<link rel="stylesheet" href="assets/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="style/compte.css" />
</head>
<body data-screen-label="Espace client">

<?php require_once("widget/nav.php"); ?>

<div class="shell page-head">
  <div class="panel profile" style="margin-bottom:24px">
    <div class="avatar"><?= e(strtoupper(substr($utilisateur->prenom, 0, 1))) ?></div>
    <div style="flex:1">
      <h1 style="font-size:1.8rem">Bonjour, <?= e($utilisateur->prenom) ?> 👋</h1>
      <p class="muted"><?= e($utilisateur->email) ?></p>
    </div>
    <div class="wrap-gap">
      <div class="badge badge--orange"><i class="fa-solid fa-bag-shopping"></i> <?= count($commandes) ?> commande(s)</div>
      <div class="badge badge--ok"><i class="fa-regular fa-calendar"></i> <?= count($reservations) ?> réservation(s)</div>
    </div>
  </div>
</div>

<main class="shell" style="padding-bottom:50px">
  <div class="tabs">
    <button class="active" data-tab="commandes"><i class="fa-solid fa-bag-shopping"></i> Mes commandes</button>
    <button data-tab="resas"><i class="fa-regular fa-calendar"></i> Mes réservations</button>
    <button data-tab="avis"><i class="fa-solid fa-star"></i> Laisser un avis</button>
  </div>

  <!-- COMMANDES -->
  <section data-panel="commandes" class="panel">
    <?php if (!$commandes): ?>
      <p class="muted">Vous n'avez pas encore de commande. <a href="menu.php" style="color:var(--orange)">Voir le menu</a></p>
    <?php else: ?>
      <?php
        $libelleStatut = [
          'nouvelle' => ['Nouvelle', 'badge--ink', 'fa-circle'],
          'en_preparation' => ['En préparation', 'badge--warn', 'fa-clock'],
          'livree' => ['Livrée', 'badge--ok', 'fa-circle-check'],
          'annulee' => ['Annulée', 'badge--ink', 'fa-ban'],
        ];
      ?>
      <?php foreach ($commandes as $c): $s = $libelleStatut[$c->statut]; ?>
        <div class="order">
          <div class="order__head">
            <div><b>Commande <?= e($c->numero) ?></b> <span class="muted">· <?= date('d/m/Y', strtotime($c->date_commande)) ?></span></div>
            <div class="wrap-gap"><span class="badge <?= $s[1] ?>"><i class="fa-solid <?= $s[2] ?>"></i> <?= $s[0] ?></span>
              <a href="facture.php?num=<?= urlencode($c->numero) ?>" class="btn btn--ghost btn--sm"><i class="fa-solid fa-file-invoice"></i> Facture</a></div>
          </div>
          <div class="order__items">
            <?php foreach ($c->lignes as $l): ?>
              <span class="oi"><img src="<?= e($l->plat_image) ?>" alt=""><?= e($l->plat_nom) ?> × <?= $l->quantite ?></span>
            <?php endforeach; ?>
          </div>
          <div class="between" style="margin-top:12px"><span class="muted">Total</span><b class="price"><?= fmt($c->total) ?> FCFA</b></div>
        </div>
      <?php endforeach; ?>
      <div class="center" style="margin-top:10px"><a href="menu.php" class="btn btn--primary">Commander à nouveau</a></div>
    <?php endif; ?>
  </section>

  <!-- RESERVATIONS -->
  <section data-panel="resas" class="panel" style="display:none">
    <?php if (!$reservations): ?>
      <p class="muted">Aucune réservation pour le moment.</p>
    <?php else: ?>
      <?php
        $statutResa = [
          'en_attente' => ['En attente', 'badge--warn', 'fa-clock'],
          'confirmee' => ['Confirmée', 'badge--ok', 'fa-circle-check'],
          'refusee' => ['Refusée', 'badge--ink', 'fa-xmark'],
          'annulee' => ['Annulée', 'badge--ink', 'fa-ban'],
        ];
        $mois = ['','Janv','Févr','Mars','Avril','Mai','Juin','Juil','Août','Sept','Oct','Nov','Déc'];
      ?>
      <?php foreach ($reservations as $r): $st = $statutResa[$r->statut]; $ts = strtotime($r->date_reservation); ?>
        <div class="resa-row">
          <div class="resa-date"><div class="d"><?= date('d', $ts) ?></div><div class="m"><?= $mois[(int)date('n', $ts)] ?></div></div>
          <div style="flex:1"><b><?= $r->nb_personnes ?> personne(s)</b><div class="muted"><?= substr($r->heure, 0, 5) ?><?= $r->note ? ' · ' . e($r->note) : '' ?></div></div>
          <span class="badge <?= $st[1] ?>"><i class="fa-solid <?= $st[2] ?>"></i> <?= $st[0] ?></span>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
    <div class="center" style="margin-top:18px"><a href="reservation.php" class="btn btn--primary"><i class="fa-regular fa-calendar-plus"></i> Nouvelle réservation</a></div>
  </section>

  <!-- AVIS -->
  <section data-panel="avis" class="panel" style="display:none">
    <h2 style="font-size:1.5rem;margin-bottom:4px">Notez un plat</h2>
    <p class="muted">Choisissez un plat que vous avez goûté et partagez votre avis.</p>
    <form id="reviewForm" method="POST" action="controllers/avis_controller.php">
      <input type="hidden" name="retour" value="compte.php" />
      <div class="review-pick" id="pick">
        <?php foreach ($plats as $p): ?>
          <label class="rp" data-id="<?= $p->id ?>">
            <input type="radio" name="plat_id" value="<?= $p->id ?>" hidden required>
            <img src="<?= e($p->image) ?>" alt=""><span><?= e($p->nom) ?></span>
          </label>
        <?php endforeach; ?>
      </div>
      <div class="field"><label>Votre note <span class="req">*</span></label>
        <div class="star-input" id="stars"><i class="fa-solid fa-star" data-v="1"></i><i class="fa-solid fa-star" data-v="2"></i><i class="fa-solid fa-star" data-v="3"></i><i class="fa-solid fa-star" data-v="4"></i><i class="fa-solid fa-star" data-v="5"></i></div>
        <input type="hidden" name="note" id="rating" value="0" /></div>
      <div class="field"><label>Votre commentaire <span class="req">*</span></label><textarea class="textarea" name="comment" required placeholder="Qu'avez-vous pensé de ce plat ?"></textarea></div>
      <button class="btn btn--primary btn--lg" type="submit"><i class="fa-solid fa-paper-plane"></i> Publier mon avis</button>
      <span class="php-hint" style="margin-left:12px"><b>PHP&nbsp;:</b> INSERT INTO avis (plat_id, note, commentaire)</span>
    </form>
  </section>
</main>

<footer class="footer">
  <div class="shell"><div class="footer__bottom" style="border:none"><span>© 2026 Kudia-Mbote</span><a href="maquettes.php" style="color:var(--orange)">Toutes les maquettes</a></div></div>
</footer>

<script src="assets/app.js?v=4"></script>
<script>
  // onglets
  document.querySelectorAll(".tabs button").forEach(b => b.addEventListener("click", () => {
    document.querySelectorAll(".tabs button").forEach(x => x.classList.remove("active"));
    b.classList.add("active");
    document.querySelectorAll("[data-panel]").forEach(p => p.style.display = p.dataset.panel === b.dataset.tab ? "block" : "none");
  }));

  // sélection du plat à noter
  document.querySelectorAll(".rp").forEach(el => el.addEventListener("click", () => {
    document.querySelectorAll(".rp").forEach(x => x.classList.remove("active"));
    el.classList.add("active");
  }));

  // étoiles → écrit la note dans le champ caché envoyé à PHP
  let rating = 0;
  const stars = document.querySelectorAll("#stars i");
  stars.forEach(s => {
    s.addEventListener("mouseenter", () => stars.forEach(x => x.classList.toggle("on", +x.dataset.v <= +s.dataset.v)));
    s.addEventListener("click", () => { rating = +s.dataset.v; document.getElementById("rating").value = rating; });
  });
  document.getElementById("stars").addEventListener("mouseleave", () => stars.forEach(x => x.classList.toggle("on", +x.dataset.v <= rating)));
</script>
</body>
</html>
