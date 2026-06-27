<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Inscription — Kudia Mboté</title>
<link rel="stylesheet" href="assets/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="style/inscription.css" />
</head>
<body data-screen-label="Inscription">

<?php require_once("widget/nav.php"); ?>

<div class="auth">
  <div class="auth__visual">
    <img src="images/riz_compose.jpg" alt="" />
    <a href="index.php" class="brand" style="gap:12px"><img src="images/logo.png" style="height:52px;width:52px" alt="" /><span class="brand__name" style="color:#fff;font-size:1.5rem"><b style="color:var(--orange)">K</b>udia <b style="color:var(--orange)">M</b>boté</span></a>
    <div>
      <h2 style="color:#fff;font-size:2.4rem;line-height:1.1">Rejoignez la table.</h2>
      <p style="color:#cfc7b8;margin-top:12px;max-width:40ch">Créez votre compte pour commander en ligne, réserver et garder l'historique de vos visites.</p>
      <ul style="list-style:none;margin-top:20px;display:flex;flex-direction:column;gap:10px;color:#e9e2d4">
        <li><i class="fa-solid fa-check accent"></i> Commande en ligne en 2 clics</li>
        <li><i class="fa-solid fa-check accent"></i> Suivi de vos réservations</li>
        <li><i class="fa-solid fa-check accent"></i> Laissez vos avis sur les plats</li>
      </ul>
    </div>
    <span></span>
  </div>

  <div class="auth__form-wrap">
    <div class="auth__form">
      <span class="eyebrow">Espace client</span>
      <h1 class="section-title" style="font-size:2.2rem;margin:8px 0 6px">Créer un compte</h1>
      <p class="muted" style="margin-bottom:22px">Déjà inscrit ? <a href="connexion.php" style="color:var(--orange-deep);font-weight:700">Se connecter</a></p>
      <form id="regForm" method="POST" action="controllers/auth_controller.php">
        <input type="hidden" name="action" value="register" />
        <div class="row-2">
          <div class="field"><label>Nom <span class="req">*</span></label><input class="input" name="nom" required placeholder="Nom" /></div>
          <div class="field"><label>Prénom <span class="req">*</span></label><input class="input" name="prenom" required placeholder="Prénom" /></div>
        </div>
        <div class="field"><label>Email <span class="req">*</span></label>
          <div class="input-icon"><i class="fa-solid fa-envelope"></i><input class="input" name="email" type="email" required placeholder="vous@email.com" /></div></div>
        <div class="field"><label>Téléphone</label>
          <div class="input-icon"><i class="fa-solid fa-phone"></i><input class="input" name="tel" type="tel" placeholder="+242 …" /></div></div>
        <div class="field"><label>Mot de passe <span class="req">*</span></label>
          <div class="input-icon"><i class="fa-solid fa-lock"></i><input class="input" name="pass" type="password" required id="pw" placeholder="Au moins 8 caractères" /></div>
          <div class="pw-meter"><span id="pwbar"></span></div>
          <div class="hint" id="pwhint">Force du mot de passe</div></div>
        <label style="display:flex;gap:9px;align-items:flex-start;font-weight:500;margin:6px 0 18px;font-size:.9rem">
          <input type="checkbox" required style="margin-top:3px" /> J'accepte les conditions d'utilisation et la politique de confidentialité.</label>
        <button class="btn btn--primary btn--block btn--lg" type="submit"><i class="fa-solid fa-user-plus"></i> Créer mon compte</button>
      </form>
      <p class="php-hint" style="margin-top:18px"><b>PHP&nbsp;:</b> password_hash() · INSERT INTO utilisateurs</p>
    </div>
  </div>
</div>

<script src="assets/app.js?v=4"></script>
<script>
  const pw = document.getElementById("pw"), bar = document.getElementById("pwbar"), hint = document.getElementById("pwhint");
  pw.addEventListener("input", () => {
    const v = pw.value; let s = 0;
    if (v.length >= 8) s++; if (/[A-Z]/.test(v)) s++; if (/[0-9]/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
    const w = [0,25,50,75,100][s], c = ["var(--err)","var(--err)","var(--warn)","var(--gold)","var(--ok)"][s];
    const lbl = ["Trop court","Faible","Moyen","Bon","Excellent"][s];
    bar.style.width = w+"%"; bar.style.background = c; hint.textContent = "Force : " + lbl;
  });
</script>
</body>
</html>
