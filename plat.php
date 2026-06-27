<?php require_once("controllers/index_controllers.php"); ?>
<?php require_once("functions/helper.php"); ?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plat — Kudia Mboté</title>
  <link rel="stylesheet" href="assets/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="style/plat.css" />
</head>

<body data-screen-label="Détail plat">

  <?php require_once("widget/nav.php"); ?>
  <!-- <?php print_r($plat) ?> -->
  <main class="shell" style="padding-top:32px;padding-bottom:50px" id="main">
    <div class="crumbs">
      <a href="index.php">Accueil</a><i class="fa-solid fa-chevron-right"></i><a href="menu.php">Menu</a><i class="fa-solid fa-chevron-right"></i>
      <span><?php echo $plat[0]->nom ?></span>
    </div>
    <div class="pd">
      <div class="pd__media">
        <img src="<?php echo $plat[0]->image ?>" alt="<?php echo $plat[0]->nom ?>" />
      </div>
      <div>
        <span class="badge badge--orange"><?php echo $plat[0]->categorie ?></span>
        <h1 class="pd__name"><?php echo $plat[0]->nom ?></h1>
        <div class="dish__rating" style="font-size:.95rem;margin:8px 0"><?php echo $plat[0]->note ?> <b><?php echo $plat[0]->note ?></b> <span class="muted">· <?php echo $plat[0]->nb_avis ?> avis</span></div>
        <div class="pd__price"><?php echo $plat[0]->prix ?> <small style="font-size:1rem;color:var(--muted)"><?php echo "FCFA" ?></small></div>
        <p style="color:var(--ink-soft);font-size:1.05rem;max-width:48ch"><?php echo $plat[0]->description ?></p>
        <form class="pd__buy" method="POST" action="controllers/panier_controller.php" data-cart-add>
          <input type="hidden" name="action" value="ajouter" />
          <input type="hidden" name="id" value="<?= $plat[0]->id ?>" />
          <input type="hidden" name="retour" value="plat.php?id=<?= $plat[0]->id ?>" />
          <input type="hidden" name="quantite" id="quantite" value="1" />
          <div class="qty"><button type="button" onclick="setQ(-1)">−</button><span id="q">1</span><button type="button" onclick="setQ(1)">+</button></div>
          <button class="btn btn--primary btn--lg" type="submit"><i class="fa-solid fa-basket-shopping"></i> Ajouter — <span id="lineTotal"><?php echo fmt($plat[0]->prix) ?></span> FCFA</button>
        </form>
        <div class="wrap-gap" style="font-size:.88rem;color:var(--muted)">
          <span><i class="fa-solid fa-leaf green"></i> Produits frais</span>
          <span><i class="fa-solid fa-fire accent"></i> Préparé à la commande</span>
          <span><i class="fa-solid fa-motorcycle"></i> Livraison 30 min</span>
        </div>
      </div>
    </div>

    <section class="reviews">
      <div>
        <div class="rating-big">
          <div class="num"><?php echo $plat[0]->note ?></div>
          <?= starHtml($plat[0]->note) ?>
          <!-- <?php echo $plat[0]->note ?> -->
          <p class="muted" style="margin-top:6px"><?php echo $plat[0]->nb_avis ?> avis</p>
          <hr class="divider" />
          <?php echo $plat[0]->note ?>
        </div>
        <button class="btn btn--dark btn--block" style="margin-top:14px" onclick="document.getElementById('rev').scrollTop=0;document.querySelector('#reviewForm [name=comment]').focus()"><i class="fa-solid fa-pen"></i> Écrire un avis</button>
      </div>
      <div id="rev">
        <h2 style="font-size:1.6rem;margin-bottom:6px">Avis des clients</h2>
        <!-- <div id="reviewList"> -->

        <?php $aDesAvis = false; ?>
        <?php foreach ($plat as $avis): ?>
          <?php if (empty($avis->client)) continue; // ligne sans avis (LEFT JOIN) 
          ?>
          <?php $aDesAvis = true; ?>
          <div class="review">
            <div class="review__head">
              <div class="review__av"><?php echo ($avis->client[0]) ?></div>
              <b><?= $avis->client ?></b>
              <span class="muted" style="font-size:.82rem"><?= $avis->date_avis ?></span>
            </div>
            <div class="dish__ratings"><?= starHtml($avis->note_client) ?></div>
            <p style="color:var(--ink-soft)"><?= $avis->commentaire ?></p>
          </div>
        <?php endforeach; ?>
        <?php if (!$aDesAvis): ?>
          <p class="muted">Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
        <?php endif; ?>
        <!-- </div> -->

        <!-- <div id="reviewList">${sampleReviews.map(r=>reviewHtml(r)).join("")}</div> -->

        <div class="panel" style="margin-top:24px">
          <h3 style="font-size:1.3rem;margin-bottom:6px">Laisser un avis</h3>
          <div id="feedback"></div>
          <form id="reviewForm" method="POST" action="controllers/avis_controller.php">
            <input type="hidden" name="plat_id" value="<?= $plat[0]->id ?>">
            <!-- La note choisie est écrite ici par le JS, puis envoyée à PHP -->
            <input type="hidden" name="note" id="noteValue" value="0">

            <div class="field"><label>Votre note <span class="req">*</span></label>
              <div class="star-input" id="stars">
                <?php for ($v = 1; $v <= 5; $v++): ?>
                  <i class="fa-solid fa-star" data-v="<?= $v ?>"></i>
                <?php endfor; ?>
              </div>
            </div>
            <div class="field"><label>Votre nom <span class="req">*</span></label><input class="input" name="nom" required placeholder="Votre nom" /></div>
            <div class="field"><label>Commentaire <span class="req">*</span></label><textarea class="textarea" name="comment" required placeholder="Partagez votre expérience…"></textarea></div>
            <button class="btn btn--primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Publier</button>
            <span class="php-hint" style="margin-left:10px"><b>PHP&nbsp;:</b> INSERT INTO avis</span>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="shell">
      <div class="footer__bottom" style="border:none"><span>© 2026 Kudia-Mbote</span><a href="maquettes.php" style="color:var(--orange)">Toutes les maquettes</a></div>
    </div>
  </footer>

  <script>
    // --- Quantité de la commande ---
    const prixUnitaire = <?php echo (int) $plat[0]->prix ?>; // prix d'un plat (FCFA), fourni par PHP
    let quantite = 1; // quantité actuelle (min. 1)

    const qSpan = document.getElementById("q");          // affichage de la quantité
    const lineTotal = document.getElementById("lineTotal"); // total de la ligne
    const champQuantite = document.getElementById("quantite"); // champ envoyé à PHP

    // delta = +1 (bouton +) ou -1 (bouton −)
    function setQ(delta) {
      quantite = Math.max(1, quantite + delta); // jamais en dessous de 1
      qSpan.textContent = quantite;
      champQuantite.value = quantite;           // synchronise le champ du formulaire
      lineTotal.textContent = (quantite * prixUnitaire).toLocaleString("fr-FR"); // total affiché
    }

    // --- Sélection de la note par étoiles ---
    const stars = document.querySelectorAll("#stars i"); // les 5 étoiles
    const noteValue = document.getElementById("noteValue"); // <input hidden name="note">
    let rating = 0; // note choisie (clic)

    // Allume les étoiles jusqu'à n (ajoute/retire la classe .on => couleur dorée)
    function paint(n) {
      stars.forEach(s => s.classList.toggle("on", +s.dataset.v <= n));
    }

    stars.forEach(star => {
      // survol : aperçu jusqu'à l'étoile pointée
      star.addEventListener("mouseenter", () => paint(+star.dataset.v));
      // clic : on fixe la note + on l'écrit dans le champ caché pour PHP
      star.addEventListener("click", () => {
        rating = +star.dataset.v;
        noteValue.value = rating;
      });
    });

    // quand la souris quitte la zone, on revient à la note réellement choisie
    document.getElementById("stars")
      .addEventListener("mouseleave", () => paint(rating));

    // empêche l'envoi si aucune étoile n'a été cliquée
    document.getElementById("reviewForm").addEventListener("submit", (e) => {
      if (rating < 1) {
        e.preventDefault();
        alert("Merci de donner une note en cliquant sur les étoiles.");
      }
    });
  </script>
  <script src="assets/app.js?v=4"></script>
</body>

</html>