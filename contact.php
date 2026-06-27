<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Contact — Kudia Mboté</title>
<link rel="stylesheet" href="assets/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="style/contact.css" />
</head>
<body data-screen-label="Contact">

<?php require_once("widget/nav.php"); ?>

<div class="shell page-head">
  <div class="crumbs"><a href="index.php">Accueil</a><i class="fa-solid fa-chevron-right"></i><span>Contact</span></div>
  <span class="eyebrow">Une question ?</span>
  <h1 class="section-title" style="margin:8px 0 0">Contactez-nous</h1>
  <p class="section-sub">Une réservation de groupe, un événement, un retour sur votre visite ? Écrivez-nous, nous répondons sous 24h.</p>
</div>

<main class="shell" style="padding-bottom:50px">
  <div class="contact-grid">
    <div class="panel">
      <h2 style="font-size:1.5rem;margin-bottom:6px">Nos coordonnées</h2>
      <div class="ci-card"><div class="ic"><i class="fa-solid fa-location-dot"></i></div><div><b>Adresse</b><span>Avenue de la Cuisine, Brazzaville — Congo</span></div></div>
      <div class="ci-card"><div class="ic"><i class="fa-solid fa-phone"></i></div><div><b>Téléphone</b><span>+242 06 000 0000</span></div></div>
      <div class="ci-card"><div class="ic"><i class="fa-solid fa-envelope"></i></div><div><b>Email</b><span><a href="mailto:contact@kudia-mbote.cg">contact@kudia-mbote.cg</a></span></div></div>
      <div class="ci-card"><div class="ic"><i class="fa-solid fa-clock"></i></div><div><b>Horaires</b><span>Tous les jours · 11h00 – 23h00</span></div></div>
      <div class="map"><span><i class="fa-solid fa-map-location-dot"></i> Carte / plan d'accès</span></div>
    </div>

    <div class="panel">
      <h2 style="font-size:1.5rem;margin-bottom:16px">Envoyez un message</h2>
      <form id="contactForm" method="POST" action="controllers/contact_controller.php">
        <div class="row-2">
          <div class="field"><label>Nom <span class="req">*</span></label><input class="input" name="nom" required placeholder="Votre nom" /></div>
          <div class="field"><label>Prénom</label><input class="input" name="prenom" placeholder="Votre prénom" /></div>
        </div>
        <div class="row-2">
          <div class="field"><label>Email <span class="req">*</span></label><input class="input" name="email" required type="email" placeholder="vous@email.com" /></div>
          <div class="field"><label>Téléphone</label><input class="input" name="tel" type="tel" placeholder="+242 …" /></div>
        </div>
        <div class="field"><label>Sujet</label>
          <select class="select" name="sujet"><option>Question générale</option><option>Réservation de groupe</option><option>Événement privé</option><option>Réclamation</option><option>Autre</option></select></div>
        <div class="field"><label>Message <span class="req">*</span></label><textarea class="textarea" name="message" required placeholder="Votre message…"></textarea></div>
        <button class="btn btn--primary btn--lg" type="submit"><i class="fa-solid fa-paper-plane"></i> Envoyer le message</button>
        <span class="php-hint" style="margin-left:12px"><b>PHP&nbsp;:</b> INSERT INTO messages</span>
      </form>
    </div>
  </div>
</main>

<footer class="footer">
  <div class="shell"><div class="footer__bottom" style="border:none"><span>© 2026 Kudia-Mbote</span><a href="maquettes.php" style="color:var(--orange)">Toutes les maquettes</a></div></div>
</footer>

<script src="assets/app.js?v=4"></script>
</body>
</html>
