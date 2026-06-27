<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Réserver une table — Kudia Mboté</title>
<link rel="stylesheet" href="assets/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="style/reservation.css" />
</head>
<body data-screen-label="Réservation">

<?php require_once("widget/nav.php"); ?>
<!-- <div class="drawer"><div class="drawer__bg"></div><div class="drawer__panel"><a href="index.php">Accueil</a><a href="menu.php">Menu</a><a href="reservation.php">Réservation</a><a href="contact.php">Contact</a><a href="compte.php">Mon compte</a></div></div> -->

<div class="shell page-head">
  <div class="crumbs"><a href="index.php">Accueil</a><i class="fa-solid fa-chevron-right"></i><span>Réservation</span></div>
  <span class="eyebrow">Réserver une table</span>
  <h1 class="section-title" style="margin:8px 0 0">Votre table vous attend</h1>
</div>

<main class="shell" style="padding-bottom:50px">
  <div class="resa">
    <div class="resa__visual">
      <img src="images/restaurant.jpg" alt="" />
      <div>
        <span class="eyebrow" style="color:var(--orange)">Kudia Mboté</span>
        <h2>Un moment d'exception, sans attente.</h2>
      </div>
      <div class="resa__info">
        <div><i class="fa-solid fa-clock"></i> Ouvert tous les jours, 11h – 23h</div>
        <div><i class="fa-solid fa-location-dot"></i> Brazzaville, République du Congo</div>
        <div><i class="fa-solid fa-phone"></i> +242 06 000 0000</div>
        <div><i class="fa-solid fa-users"></i> Groupes de 1 à 12 personnes en ligne</div>
      </div>
    </div>

    <div class="resa__form">
      <form id="resaForm" method="POST" action="controllers/reservation_controller.php">
        <div class="field"><label>Nom complet <span class="req">*</span></label>
          <div class="input-icon"><i class="fa-solid fa-user"></i><input class="input" name="nom" required placeholder="Votre nom" /></div></div>
        <div class="field"><label>Numéro de téléphone <span class="req">*</span></label>
          <div class="input-icon"><i class="fa-solid fa-phone"></i><input class="input" name="tel" required type="tel" placeholder="+242 06 000 0000" /></div></div>
        <div class="row-2">
          <div class="field"><label>Date <span class="req">*</span></label>
            <input class="input" name="date" required type="date" id="dateInput" /></div>
          <div class="field"><label>Heure <span class="req">*</span></label>
            <select class="select" name="heure" required>
              <option value="">— Choisir —</option>
              <option>12:00</option><option>12:30</option><option>13:00</option><option>13:30</option>
              <option>19:00</option><option>19:30</option><option>20:00</option><option>20:30</option><option>21:00</option>
            </select></div>
        </div>
        <div class="field"><label>Nombre de personnes <span class="req">*</span></label>
          <div class="people" id="people"></div>
          <input type="hidden" name="personnes" id="personnes" value="2" />
        </div>
        <div class="field"><label>Demande particulière</label>
          <textarea class="textarea" name="note" rows="3" placeholder="Allergies, occasion spéciale, emplacement…" style="min-height:80px"></textarea></div>
        <button class="btn btn--primary btn--block btn--lg" type="submit"><i class="fa-regular fa-calendar-check"></i> Confirmer ma réservation</button>
        <p class="php-hint" style="margin-top:14px"><b>PHP&nbsp;:</b> INSERT INTO reservations → email de confirmation</p>
      </form>
    </div>
  </div>
</main>

<footer class="footer">
  <div class="shell"><div class="footer__bottom" style="border:none"><span>© 2026 Kudia-Mbote</span><a href="maquettes.php" style="color:var(--orange)">Toutes les maquettes</a></div></div>
</footer>

<script src="assets/app.js?v=4"></script>
<script>
  // date min = aujourd'hui
  const di = document.getElementById("dateInput");
  di.min = new Date().toISOString().split("T")[0];

  // sélecteur du nombre de personnes (écrit la valeur dans le champ caché envoyé à PHP)
  const pbox = document.getElementById("people");
  pbox.innerHTML = [1,2,3,4,5,6,8,10,12].map(n=>`<button type="button" class="chip ${n===2?'active':''}" data-n="${n}">${n}</button>`).join("");
  pbox.querySelectorAll(".chip").forEach(b=>b.addEventListener("click",()=>{
    pbox.querySelectorAll(".chip").forEach(x=>x.classList.remove("active"));
    b.classList.add("active"); document.getElementById("personnes").value=b.dataset.n;
  }));
</script>
</body>
</html>
