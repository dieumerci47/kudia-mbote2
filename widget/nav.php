<?php
require_once __DIR__ . "/../functions/bootstrap.php";
$page = basename($_SERVER['PHP_SELF']);
$nbPanier = array_sum($_SESSION['panier'] ?? []);
$utilisateur = utilisateurConnecte();
$flash = flashGet();
?>
<!-- ============ NAV ============ -->
<nav class="nav">
  <div class="nav__inner">
    <a href="index.php" class="brand">
      <img src="images/logo.png" alt="Kudia Mboté" />
      <span><span class="brand__name"><b>K</b>udia <b>M</b>boté</span><span class="brand__tag">Le goût du Congo</span></span>
    </a>
    <div class="nav__links">
      <a href="index.php" class="<?= $page === 'index.php' ? 'active' : '' ?>">Accueil</a>
      <a href="menu.php" class="<?= $page === 'menu.php' ? 'active' : '' ?>">Menu</a>
      <a href="reservation.php" class="<?= $page === 'reservation.php' ? 'active' : '' ?>">Réservation</a>
      <a href="contact.php" class="<?= $page === 'contact.php' ? 'active' : '' ?>">Contact</a>
    </div>
    <div class="nav__right">
      <a href="panier.php" class="icon-btn" aria-label="Panier"><i class="fa-solid fa-basket-shopping"></i><span class="cart-count" data-cart-count style="<?= $nbPanier > 0 ? '' : 'display:none' ?>"><?= $nbPanier ?></span></a>
      <a href="compte.php" class="icon-btn" aria-label="Mon compte"><i class="fa-solid fa-user"></i></a>
      <?php if ($utilisateur): ?>
        <a href="controllers/auth_controller.php?action=logout" class="btn btn--dark btn--sm">Déconnexion</a>
      <?php else: ?>
        <a href="connexion.php" class="btn btn--dark btn--sm">Connexion</a>
      <?php endif; ?>
      <button class="nav__burger" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
    </div>
  </div>
</nav>
<div class="drawer">
  <div class="drawer__bg"></div>
  <div class="drawer__panel">
    <a href="index.php" class="<?= $page === 'index.php' ? 'active' : '' ?>">Accueil</a>
    <a href="menu.php" class="<?= $page === 'menu.php' ? 'active' : '' ?>">Menu</a>
    <a href="reservation.php" class="<?= $page === 'reservation.php' ? 'active' : '' ?>">Réservation</a>
    <a href="contact.php" class="<?= $page === 'contact.php' ? 'active' : '' ?>">Contact</a>
    <a href="compte.php" class="<?= $page === 'compte.php' ? 'active' : '' ?>">Mon compte</a>
    <?php if ($utilisateur): ?>
      <a href="controllers/auth_controller.php?action=logout" class="btn btn--dark" style="margin-top:8px">Déconnexion</a>
    <?php else: ?>
      <a href="connexion.php" class="btn btn--dark" style="margin-top:8px">Connexion</a>
    <?php endif; ?>
  </div>
</div>
<?php if ($flash): ?>
  <div class="shell" style="padding-top:16px">
    <div class="alert alert--<?= $flash['type'] === 'err' ? 'err' : 'ok' ?>">
      <i class="fa-solid <?= $flash['type'] === 'err' ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
      <div><?= e($flash['message']) ?></div>
    </div>
  </div>
<?php endif; ?>
