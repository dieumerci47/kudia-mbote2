<?php require_once("controllers/menu_controller.php"); ?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Menu — Kudia Mboté</title>
  <link rel="stylesheet" href="assets/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="style/menu.css" />
</head>

<body data-screen-label="Menu">

  <?php require_once("widget/nav.php"); ?>
  <section class="menu-hero">
    <div class="shell">
      <span class="eyebrow" style="color:var(--orange)">Notre carte</span>
      <h1>Commandez vos plats préférés</h1>
      <p>Recherchez un plat, filtrez par catégorie, ajoutez au panier et validez votre commande en ligne.</p>
    </div>
  </section>

  <!-- Recherche & tri (envoyés au serveur en GET) -->
  <form class="search-bar" method="GET" action="menu.php" id="searchForm">
    <input type="hidden" name="cat" value="<?= e($cat) ?>" />
    <div class="search-card">
      <div class="input-icon">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input class="input" name="q" type="search" value="<?= e($q) ?>"
               placeholder="Rechercher un plat… ex : « poulet », « poisson », « banane »" autocomplete="off" />
      </div>
      <select class="select sel-sort" name="sort" onchange="this.form.submit()">
        <option value="pop"        <?= $tri === 'pop' ? 'selected' : '' ?>>Trier : Popularité</option>
        <option value="price-asc"  <?= $tri === 'price-asc' ? 'selected' : '' ?>>Prix croissant</option>
        <option value="price-desc" <?= $tri === 'price-desc' ? 'selected' : '' ?>>Prix décroissant</option>
        <option value="rating"     <?= $tri === 'rating' ? 'selected' : '' ?>>Mieux notés</option>
      </select>
    </div>
  </form>

  <main class="shell" style="padding-top:28px">
    <div class="filters" id="filters">
      <?php foreach ($categories as $c): ?>
        <a class="chip <?= $cat === $c ? 'active' : '' ?>"
           href="menu.php?cat=<?= urlencode($c) ?>&q=<?= urlencode($q) ?>&sort=<?= urlencode($tri) ?>"><?= e($c) ?></a>
      <?php endforeach; ?>
    </div>
    <div class="results-meta">
      <span class="muted"><b id="count"><?= count($plats) ?></b> plat(s) trouvé(s)</span>
      <span class="php-hint"><b>PHP&nbsp;:</b> SELECT * FROM plats WHERE nom LIKE '%<?= e($q) ?>%'</span>
    </div>

    <div class="grid-dishes" id="grid">
      <?php foreach ($plats as $plat): ?>
        <article class="dish">
          <a href="plat.php?id=<?= $plat->id ?>" class="dish__media">
            <img src="<?= e($plat->image) ?>" alt="<?= e($plat->nom) ?>" />
            <span class="dish__cat"><?= e($plat->categorie) ?></span>
          </a>
          <div class="dish__body">
            <h3 class="dish__name"><?= e($plat->nom) ?></h3>
            <p class="dish__desc"><?= e($plat->description) ?></p>
            <div class="dish__rating"><?= starHtml((float) $plat->note) ?> <?= e($plat->note) ?> <span class="muted">(<?= $plat->nb_avis ?>)</span></div>
            <div class="dish__foot">
              <span class="price"><?= fmt($plat->prix) ?> <small>FCFA</small></span>
              <form method="POST" action="controllers/panier_controller.php" style="margin:0" data-cart-add>
                <input type="hidden" name="action" value="ajouter" />
                <input type="hidden" name="id" value="<?= $plat->id ?>" />
                <input type="hidden" name="retour" value="menu.php" />
                <button class="btn btn--primary btn--sm" type="submit"><i class="fa-solid fa-plus"></i> Panier</button>
              </form>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if (!$plats): ?>
      <div class="empty" id="empty">
        <i class="fa-solid fa-utensils"></i>
        <h3 style="font-size:1.5rem">Aucun plat trouvé</h3>
        <p>Essayez un autre mot-clé ou une autre catégorie.</p>
      </div>
    <?php endif; ?>
  </main>

  <footer class="footer">
    <div class="shell">
      <div class="footer__bottom" style="border:none"><span>© 2026 Kudia-Mbote</span><a href="maquettes.php" style="color:var(--orange)">Toutes les maquettes</a></div>
    </div>
  </footer>

  <script src="assets/app.js?v=4"></script>
</body>

</html>
