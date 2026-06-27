<?php
require_once("controllers/panier_controller.php");
$items     = panierItems();
$sousTotal = panierSousTotal();
$type      = ($_GET['type'] ?? 'livraison') === 'surplace' ? 'surplace' : 'livraison';
$frais     = $type === 'livraison' ? 1000 : 0;
$total     = $sousTotal + $frais;
$utilisateur = utilisateurConnecte();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Mon panier — Kudia Mboté</title>
<link rel="stylesheet" href="assets/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="style/panier.css" />
</head>
<body data-screen-label="Panier">

<?php require_once("widget/nav.php"); ?>

<div class="shell page-head">
  <div class="crumbs"><a href="index.php">Accueil</a><i class="fa-solid fa-chevron-right"></i><a href="menu.php">Menu</a><i class="fa-solid fa-chevron-right"></i><span>Panier</span></div>
  <h1 class="section-title" style="margin:0">Mon panier</h1>
</div>

<main class="shell" style="padding-bottom:40px" id="main" data-panier data-init-type="<?= e($type) ?>">
<?php if (!$items): ?>
  <div class="panel empty-cart"><i class="fa-solid fa-basket-shopping"></i>
    <h2 style="font-size:1.8rem;margin:14px 0 6px">Votre panier est vide</h2>
    <p class="muted" style="margin-bottom:22px">Parcourez notre carte et ajoutez vos plats préférés.</p>
    <a href="menu.php" class="btn btn--primary btn--lg">Voir le menu</a></div>
<?php else: ?>
  <div class="cart-layout">
    <div class="panel">
      <div class="between" style="margin-bottom:6px"><h2 style="font-size:1.4rem"><span data-count><?= count($items) ?></span> article(s)</h2>
        <button class="btn btn--ghost btn--sm" type="button" data-clear><i class="fa-solid fa-trash"></i> Vider</button>
      </div>
      <div id="lines">
        <?php foreach ($items as $item): $d = $item->plat; $qty = $item->qty; ?>
          <div class="line" data-line data-id="<?= $d->id ?>" data-price="<?= $d->prix ?>" data-qty="<?= $qty ?>">
            <img src="<?= e($d->image) ?>" alt="" />
            <div>
              <div class="line__name"><?= e($d->nom) ?></div>
              <div class="line__cat"><?= e($d->categorie) ?> · <?= fmt($d->prix) ?> FCFA</div>
              <div class="qty" style="margin-top:8px">
                <button type="button" data-dec>−</button>
                <span data-qty><?= $qty ?></span>
                <button type="button" data-inc>+</button>
              </div>
            </div>
            <div class="line__sub"><span data-line-sub><?= fmt($d->prix * $qty) ?></span> <small style="color:var(--muted);font-weight:600">FCFA</small></div>
            <button class="x-btn" type="button" data-remove><i class="fa-solid fa-xmark"></i></button>
          </div>
        <?php endforeach; ?>
      </div>
      <a href="menu.php" class="btn btn--ghost btn--sm" style="margin-top:18px"><i class="fa-solid fa-arrow-left"></i> Continuer mes achats</a>
    </div>

    <div class="summary">
      <div class="panel">
        <h2 style="font-size:1.4rem;margin-bottom:16px">Récapitulatif</h2>
        <div class="order-type">
          <button type="button" class="ot <?= $type === 'livraison' ? 'active' : '' ?>" data-type="livraison"><i class="fa-solid fa-motorcycle"></i><b>Livraison</b></button>
          <button type="button" class="ot <?= $type === 'surplace' ? 'active' : '' ?>" data-type="surplace"><i class="fa-solid fa-utensils"></i><b>Sur place</b></button>
        </div>
        <div class="sum-row"><span class="muted">Sous-total</span><span data-soustotal><?= fmt($sousTotal) ?> FCFA</span></div>
        <div class="sum-row"><span class="muted">Livraison</span><span data-livraison><?= $frais ? fmt($frais) . ' FCFA' : 'Gratuit' ?></span></div>
        <div class="sum-row total"><span>Total</span><span class="v" data-total><?= fmt($total) ?> <small style="font-size:.9rem">FCFA</small></span></div>

        <form id="orderForm" method="POST" action="controllers/commande_controller.php" style="margin-top:18px">
          <input type="hidden" name="type_commande" data-type-input value="<?= e($type) ?>" />
          <div class="field"><label>Nom complet <span class="req">*</span></label>
            <input class="input" name="nom" required placeholder="Votre nom" value="<?= $utilisateur ? e($utilisateur->prenom . ' ' . $utilisateur->nom) : '' ?>" /></div>
          <div class="field"><label>Téléphone <span class="req">*</span></label>
            <input class="input" name="tel" required type="tel" placeholder="+242 …" /></div>
          <div class="field" data-addr style="<?= $type === 'livraison' ? '' : 'display:none' ?>"><label>Adresse de livraison <span class="req">*</span></label>
            <input class="input" name="adresse" <?= $type === 'livraison' ? 'required' : '' ?> placeholder="Quartier, rue…" /></div>
          <button class="btn btn--primary btn--block btn--lg" type="submit"><i class="fa-solid fa-circle-check"></i> Valider la commande</button>
        </form>
        <p class="php-hint" style="margin-top:14px"><b>PHP&nbsp;:</b> INSERT INTO commandes (...) → facture.php</p>
      </div>
    </div>
  </div>
<?php endif; ?>
</main>

<footer class="footer">
  <div class="shell"><div class="footer__bottom" style="border:none"><span>© 2026 Kudia-Mbote</span><a href="maquettes.php" style="color:var(--orange)">Toutes les maquettes</a></div></div>
</footer>

<script src="assets/app.js?v=4"></script>
</body>
</html>
