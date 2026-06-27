<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Connexion — Kudia Mboté</title>
<link rel="stylesheet" href="assets/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body data-screen-label="Connexion">

<?php require_once("widget/nav.php"); ?>

<div class="auth">
  <div class="auth__visual">
    <img src="images/poisson_riz.jpg" onerror="this.src='images/poisson_riz.jpg'" alt="" />
    <a href="index.php" class="brand" style="gap:12px"><img src="images/logo.png" style="height:52px;width:52px" alt="" /><span class="brand__name" style="color:#fff;font-size:1.5rem"><b style="color:var(--orange)">K</b>udia <b style="color:var(--orange)">M</b>boté</span></a>
    <div>
      <h2 style="color:#fff;font-size:2.4rem;line-height:1.1">Heureux de vous revoir.</h2>
      <p style="color:#cfc7b8;margin-top:12px;max-width:38ch">Retrouvez vos commandes, vos réservations et vos plats favoris en un instant.</p>
    </div>
    <div style="display:flex;gap:24px">
      <div><div class="serif" style="font-size:1.8rem;color:var(--orange)">4.8★</div><div style="font-size:.82rem;color:#cfc7b8">Note moyenne</div></div>
      <div><div class="serif" style="font-size:1.8rem;color:var(--orange)">12+</div><div style="font-size:.82rem;color:#cfc7b8">Plats signature</div></div>
    </div>
  </div>

  <div class="auth__form-wrap">
    <div class="auth__form">
      <span class="eyebrow">Espace client</span>
      <h1 class="section-title" style="font-size:2.2rem;margin:8px 0 6px">Connexion</h1>
      <p class="muted" style="margin-bottom:22px">Pas encore de compte ? <a href="inscription.php" style="color:var(--orange-deep);font-weight:700">Créer un compte</a></p>
      <form id="loginForm" method="POST" action="controllers/auth_controller.php">
        <input type="hidden" name="action" value="login" />
        <div class="field"><label>Email <span class="req">*</span></label>
          <div class="input-icon"><i class="fa-solid fa-envelope"></i><input class="input" name="email" type="email" required placeholder="vous@email.com" /></div></div>
        <div class="field"><label>Mot de passe <span class="req">*</span></label>
          <div class="input-icon"><i class="fa-solid fa-lock"></i><input class="input" name="pass" type="password" required placeholder="••••••••" /></div></div>
        <div class="between" style="margin-bottom:18px">
          <label style="display:flex;gap:8px;align-items:center;font-weight:500;margin:0"><input type="checkbox" /> Se souvenir de moi</label>
          <a href="#" style="color:var(--orange-deep);font-size:.9rem;font-weight:600">Mot de passe oublié ?</a>
        </div>
        <button class="btn btn--primary btn--block btn--lg" type="submit"><i class="fa-solid fa-right-to-bracket"></i> Se connecter</button>
      </form>
      <div class="divider"></div>
      <div style="display:flex;gap:10px">
        <button class="btn btn--ghost btn--block"><i class="fa-brands fa-google"></i> Google</button>
        <button class="btn btn--ghost btn--block"><i class="fa-brands fa-facebook"></i> Facebook</button>
      </div>
      <p class="php-hint" style="margin-top:18px"><b>PHP&nbsp;:</b> session_start() · password_verify()</p>
    </div>
  </div>
</div>

<script src="assets/app.js?v=4"></script>
</body>
</html>
