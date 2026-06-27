<?php require_once("controllers/index_controllers.php"); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Kudia Mboté — Le goût du Congo à votre table</title>
<link rel="stylesheet" href="assets/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="style/index.css" />
</head>
<body data-screen-label="Accueil">


<?php require_once("widget/nav.php"); ?>

<!-- ============ HERO ============ -->
<header class="hero">
  <div class="hero__bg"><img src="images/restaurant.jpg" alt="" /></div>
  <div class="shell">
    <div class="hero__inner">
      <span class="eyebrow" style="color:var(--orange)">Restaurant • Brazzaville</span>
      <h1>Des plats qui font <em>parler d'eux.</em></h1>
      <p>Une cuisine créative, des saveurs audacieuses, et une ambiance qui donne envie de revenir. Bienvenue là où chaque assiette a du style.</p>
      <div class="hero__cta">
        <a href="menu.php" class="btn btn--primary btn--lg"><i class="fa-solid fa-utensils"></i> Voir le menu</a>
        <a href="reservation.php" class="btn btn--ghost btn--lg" style="color:#fff;border-color:rgba(255,255,255,.4)"><i class="fa-regular fa-calendar"></i> Réserver une table</a>
      </div>
      <div class="hero__stats">
        <div><div class="n">12+</div><div class="l">Plats signature</div></div>
        <div><div class="n">4.8★</div><div class="l">Note moyenne</div></div>
        <div><div class="n">2 500+</div><div class="l">Clients régalés</div></div>
      </div>
    </div>
  </div>
</header>

<!-- ============ À PROPOS ============ -->
<section class="about shell" id="propos">
  <div class="about__grid">
    <div class="about__img">
      <img src="images/poisson_riz.jpg" alt="Plat signature" />
      <div class="about__badge">
        <img src="images/logo.png" alt="" />
        <div><b>Depuis 2026</b><div class="muted" style="font-size:.85rem">Tradition & innovation</div></div>
      </div>
    </div>
    <div>
      <span class="eyebrow">À propos de nous</span>
      <h2 class="section-title">Tradition et innovation dans l'assiette</h2>
      <p class="section-sub">Chez Kudia-Mbote, nous revisitons les recettes africaines avec une touche moderne, en intégrant des techniques culinaires innovantes et des ingrédients de qualité. Plus qu'un repas : une découverte, une fusion entre héritage et modernité.</p>
      <div class="feature-row">
        <div class="feature"><i class="fa-solid fa-leaf"></i><div><b>Produits frais</b><span>Marché local chaque matin</span></div></div>
        <div class="feature"><i class="fa-solid fa-fire"></i><div><b>Cuisine au feu</b><span>Braisé & grillé maison</span></div></div>
        <div class="feature"><i class="fa-solid fa-heart"></i><div><b>Recettes du pays</b><span>Saka-saka, moambé, liboké</span></div></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ MENU PREVIEW ============ -->
<section class="section" style="padding-top:0">
  <div class="shell">
    <div class="head-center">
      <span class="eyebrow">Notre carte</span>
      <h2 class="section-title">Les plats les plus commandés</h2>
      <p class="section-sub center">Une sélection de nos signatures. Retrouvez la carte complète et passez commande en ligne.</p>
    </div>
    <div class="grid-dishes" id="featured">
      <?php foreach ($plats as $plat):?>
        <article class="dish">
                <a href="plat.php?id=<?= $plat->id ?>" class="dish__media"><img src="<?= e($plat->image) ?>" alt="<?= e($plat->nom) ?>" /><span class="dish__cat"><?= e($plat->categorie) ?></span></a>
                <div class="dish__body">
                  <h3 class="dish__name"><?= e($plat->nom) ?></h3>
        <p class="dish__desc"><?= e($plat->description) ?></p>
        <div class="dish__rating"><?= starHtml((float) $plat->note) ?> <?= e($plat->note) ?> <span class="muted">(<?= $plat->nb_avis ?>)</span></div>
        <div class="dish__foot">
          <span class="price"><?= fmt($plat->prix) ?> <small>FCFA</small></span>
          <form method="POST" action="controllers/panier_controller.php" style="margin:0" data-cart-add>
            <input type="hidden" name="action" value="ajouter" />
            <input type="hidden" name="id" value="<?= $plat->id ?>" />
            <input type="hidden" name="retour" value="index.php" />
            <button class="btn btn--primary btn--sm" type="submit"><i class="fa-solid fa-plus"></i> Panier</button>
          </form>
        </div>
                </div>

        </article>
      <?php endforeach;?>
    </div>
    <div class="center" style="margin-top:40px">
      <a href="menu.php" class="btn btn--dark btn--lg">Découvrir tout le menu <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- ============ EXPERTS ============ -->
<section class="section section--dark">
  <div class="shell">
    <div class="head-center">
      <span class="eyebrow" style="color:var(--orange)">Notre équipe culinaire</span>
      <h2 class="section-title">Les chefs derrière chaque saveur</h2>
    </div>
    <div class="experts-grid">
      <div class="expert-card">
        <img src="images/chef1.jpg" alt="Prince Moulaka" />
        <div><h3>Prince Moulaka</h3><div class="role">Chef Exécutif & Créateur culinaire</div>
         <p>Passionné depuis son jeune âge, Prince met en valeur la richesse de la cuisine africaine avec une touche moderne, alliant tradition et innovation.</p></div>
      </div>  
      <div class="expert-card">
        <img src="images/chef2.jpg" alt="Sarah Ngoulu" />
         <div><h3>Sarah Ngoulu</h3><div class="role">Cheffe Pâtissière & Artiste sucrière</div>
        <p>Spécialiste des douceurs raffinées, Sarah transforme chaque dessert en œuvre d'art entre précision technique et créativité sucrée.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section class="section" style="padding-top:0">
  <div class="shell">
    <div class="cta-band">
      <span class="eyebrow" style="color:#fff;justify-content:center">Réservez votre table</span>
      <h2>Une table vous attend chez Kudia-Mbote</h2>
      <p>Réservez en quelques clics et laissez-nous prendre soin du reste. Groupes, repas d'affaires ou dîners en famille.</p>
      <a href="reservation.php" class="btn btn--primary btn--lg"><i class="fa-regular fa-calendar-check"></i> Réserver maintenant</a>
    </div>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="footer">
  <div class="shell">
    <div class="footer__top">
      <div>
        <div class="footer__brand"><img src="images/logo.png" alt="" /><span class="brand__name" style="color:#fff"><b style="color:var(--orange)">K</b>udia <b style="color:var(--orange)">M</b>boté</span></div>
        <p style="max-width:34ch;font-size:.92rem">Le goût du Congo à votre table. Cuisine traditionnelle revisitée, au cœur de Brazzaville.</p>
        <div class="footer__social" style="margin-top:18px">
          <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
          <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>
      <div><h4>Navigation</h4><ul><li><a href="index.php">Accueil</a></li><li><a href="menu.php">Menu</a></li><li><a href="reservation.php">Réservation</a></li><li><a href="contact.php">Contact</a></li></ul></div>
      <div><h4>Mon espace</h4><ul><li><a href="connexion.php">Connexion</a></li><li><a href="inscription.php">Inscription</a></li><li><a href="compte.php">Mes commandes</a></li><li><a href="panier.php">Mon panier</a></li></ul></div>
      <div><h4>Contact</h4><ul><li><i class="fa-solid fa-location-dot"></i> Brazzaville, Congo</li><li><i class="fa-solid fa-phone"></i> +242 06 000 0000</li><li><i class="fa-solid fa-clock"></i> 11h – 23h, 7j/7</li></ul></div>
    </div>
    <div class="footer__bottom">
      <span>© 2026 Kudia-Mbote — Projet de groupe.</span>
      <a href="maquettes.php" style="color:var(--orange)"><i class="fa-solid fa-table-cells-large"></i> Toutes les maquettes</a>
    </div>
  </div>
</footer>

<script src="assets/app.js?v=4"></script>
</body>
</html>
