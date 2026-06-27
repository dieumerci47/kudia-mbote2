<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Maquettes — Kudia Mboté</title>
<link rel="stylesheet" href="assets/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="style/maquettes.css" />
</head>
<body data-screen-label="Maquettes">

<div class="shell hub-head">
  <img src="images/logo.png" alt="Kudia Mboté" />
  <span class="eyebrow" style="color:var(--orange);justify-content:center">Projet de groupe · Passage au PHP</span>
  <h1>Kudia Mboté — Maquettes</h1>
  <p>Toutes les interfaces des 10 nouvelles fonctionnalités, prêtes à être branchées au backend PHP/MySQL. Cliquez sur une maquette pour la visualiser.</p>
</div>

<main class="shell" style="padding-bottom:60px">
  <div class="group-title"><span>Client</span> Espace public & client</div>
  <div class="hub-grid">
    <a class="hub-card" href="index.php"><div class="hub-card__top"><img src="images/restaurant.jpg" alt=""><div class="hub-card__ic"><i class="fa-solid fa-house"></i></div></div>
      <div class="hub-card__b"><h3>Accueil</h3><p>Page vitrine modernisée : hero, à propos, plats populaires, équipe, CTA.</p><div class="feat-tags"><span>Vitrine</span></div></div>
      <div class="hub-card__go">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="menu.php"><div class="hub-card__top"><img src="images/riz_compose.jpg" alt=""><div class="hub-card__ic"><i class="fa-solid fa-utensils"></i></div></div>
      <div class="hub-card__b"><h3>Menu & commande</h3><p>Recherche dynamique, filtres par catégorie, ajout au panier.</p><div class="feat-tags"><span>3 · Commande</span><span>7 · Recherche</span></div></div>
      <div class="hub-card__go">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="plat.php?id=2"><div class="hub-card__top"><img src="images/poisson_riz.jpg" alt=""><div class="hub-card__ic"><i class="fa-solid fa-star"></i></div></div>
      <div class="hub-card__b"><h3>Détail plat & avis</h3><p>Fiche plat, notes, distribution des étoiles et avis clients.</p><div class="feat-tags"><span>6 · Avis & notes</span></div></div>
      <div class="hub-card__go">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="panier.php"><div class="hub-card__top"><img src="images/brochette.jpg" alt=""><div class="hub-card__ic"><i class="fa-solid fa-basket-shopping"></i></div></div>
      <div class="hub-card__b"><h3>Panier & validation</h3><p>Récapitulatif, type de commande, validation et infos client.</p><div class="feat-tags"><span>3 · Commande</span></div></div>
      <div class="hub-card__go">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="facture.php"><div class="hub-card__top"><img src="images/riz_viande.jpg" alt=""><div class="hub-card__ic"><i class="fa-solid fa-file-invoice"></i></div></div>
      <div class="hub-card__b"><h3>Facture</h3><p>Facture HTML imprimable / exportable en PDF après commande.</p><div class="feat-tags"><span>9 · Facture PDF</span></div></div>
      <div class="hub-card__go">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="reservation.php"><div class="hub-card__top"><img src="images/restaurant.jpg" alt=""><div class="hub-card__ic"><i class="fa-regular fa-calendar-check"></i></div></div>
      <div class="hub-card__b"><h3>Réservation</h3><p>Nom, téléphone, date, heure, nombre de personnes + confirmation.</p><div class="feat-tags"><span>2 · Réservation</span></div></div>
      <div class="hub-card__go">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="contact.php"><div class="hub-card__top"><img src="images/banane_poulet.jpg" alt=""><div class="hub-card__ic"><i class="fa-regular fa-envelope"></i></div></div>
      <div class="hub-card__b"><h3>Contact</h3><p>Formulaire de contact dynamique avec message de confirmation.</p><div class="feat-tags"><span>1 · Contact</span></div></div>
      <div class="hub-card__go">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="connexion.php"><div class="hub-card__top"><img src="images/poisson_riz.jpg" alt=""><div class="hub-card__ic"><i class="fa-solid fa-right-to-bracket"></i></div></div>
      <div class="hub-card__b"><h3>Connexion</h3><p>Authentification : email / mot de passe, connexion sociale.</p><div class="feat-tags"><span>4 · Auth</span></div></div>
      <div class="hub-card__go">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="inscription.php"><div class="hub-card__top"><img src="images/riz_compose.jpg" alt=""><div class="hub-card__ic"><i class="fa-solid fa-user-plus"></i></div></div>
      <div class="hub-card__b"><h3>Inscription</h3><p>Création de compte avec indicateur de force du mot de passe.</p><div class="feat-tags"><span>4 · Auth</span></div></div>
      <div class="hub-card__go">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="compte.php"><div class="hub-card__top"><img src="images/riz_saka.jpg" alt=""><div class="hub-card__ic"><i class="fa-solid fa-user"></i></div></div>
      <div class="hub-card__b"><h3>Espace client</h3><p>Mes commandes, mes réservations et publication d'avis.</p><div class="feat-tags"><span>4 · Espace</span><span>6 · Avis</span></div></div>
      <div class="hub-card__go">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>
  </div>

  <div class="group-title"><span style="background:var(--green);color:#fff">Admin</span> Espace administrateur</div>
  <div class="hub-grid">
    <a class="hub-card" href="admin.php"><div class="hub-card__top"><img src="images/haricot.jpg" alt=""><div class="hub-card__ic" style="background:var(--green)"><i class="fa-solid fa-chart-line"></i></div></div>
      <div class="hub-card__b"><h3>Tableau de bord</h3><p>Statistiques : commandes, CA, utilisateurs, plats les plus commandés.</p><div class="feat-tags"><span>10 · Statistiques</span></div></div>
      <div class="hub-card__go" style="color:#7fd1a3">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="admin.php"><div class="hub-card__top"><img src="images/trois_pieces.jpg" alt=""><div class="hub-card__ic" style="background:var(--green)"><i class="fa-solid fa-pen-to-square"></i></div></div>
      <div class="hub-card__b"><h3>Gestion des plats</h3><p>Ajouter / modifier / supprimer un plat, changer le prix, upload photo.</p><div class="feat-tags"><span>5 · Admin</span><span>8 · Upload</span></div></div>
      <div class="hub-card__go" style="color:#7fd1a3">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>

    <a class="hub-card" href="admin.php"><div class="hub-card__top"><img src="images/banane_braise.jpg" alt=""><div class="hub-card__ic" style="background:var(--green)"><i class="fa-solid fa-inbox"></i></div></div>
      <div class="hub-card__b"><h3>Messages & réservations</h3><p>Consulter les messages de contact et gérer les réservations.</p><div class="feat-tags"><span>5 · Admin</span></div></div>
      <div class="hub-card__go" style="color:#7fd1a3">Ouvrir <i class="fa-solid fa-arrow-right"></i></div></a>
  </div>

  <div class="legend">
    <h4><i class="fa-solid fa-list-check accent"></i> Les 10 fonctionnalités couvertes</h4>
    <ol>
      <li>Contact dynamique → <a href="contact.php" style="color:var(--orange)">contact</a></li>
      <li>Réservation de table → <a href="reservation.php" style="color:var(--orange)">reservation</a></li>
      <li>Commande de plats (panier) → <a href="menu.php" style="color:var(--orange)">menu</a> / <a href="panier.php" style="color:var(--orange)">panier</a></li>
      <li>Authentification → <a href="connexion.php" style="color:var(--orange)">connexion</a> / <a href="inscription.php" style="color:var(--orange)">inscription</a></li>
      <li>Espace administrateur → <a href="admin.php" style="color:var(--orange)">admin</a></li>
      <li>Avis & commentaires → <a href="plat.php?id=2" style="color:var(--orange)">détail plat</a></li>
      <li>Recherche de plats → <a href="menu.php" style="color:var(--orange)">menu</a></li>
      <li>Upload d'images → <a href="admin.php" style="color:var(--orange)">admin · plats</a></li>
      <li>Génération de facture → <a href="facture.php" style="color:var(--orange)">facture</a></li>
      <li>Tableau de bord statistiques → <a href="admin.php" style="color:var(--orange)">admin</a></li>
    </ol>
  </div>
</main>

<footer style="border-top:1px solid rgba(255,255,255,.1);padding:24px 0;text-align:center;color:#948c7d">
  © 2026 Kudia-Mbote · Maquettes design — Le goût du Congo à votre table
</footer>
</body>
</html>
