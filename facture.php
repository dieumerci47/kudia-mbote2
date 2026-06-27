<?php
require_once("controllers/facture_controller.php");
$dateAffichee = $commande
    ? date('d F Y', strtotime($commande->date_commande))
    : date('d F Y');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Facture — Kudia Mboté</title>
<link rel="stylesheet" href="assets/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="style/facture.css" />
</head>
<body data-screen-label="Facture">

<div class="inv-actions no-print">
  <div class="shell">
    <h2><i class="fa-solid fa-file-invoice accent"></i> Facture générée</h2>
    <div class="wrap-gap">
      <a href="menu.php" class="btn btn--ghost btn--sm" style="color:#fff;border-color:rgba(255,255,255,.4)"><i class="fa-solid fa-arrow-left"></i> Retour au menu</a>
      <button class="btn btn--primary btn--sm" onclick="window.print()"><i class="fa-solid fa-print"></i> Imprimer / PDF</button>
    </div>
  </div>
</div>

<div class="invoice" id="invoice">
<?php if (!$commande): ?>
  <div class="inv-body" style="text-align:center;padding:60px 20px">
    <h2 style="font-size:1.6rem;margin-bottom:8px">Facture introuvable</h2>
    <p class="muted">Aucune commande ne correspond à ce numéro.</p>
    <a href="menu.php" class="btn btn--primary" style="margin-top:18px">Retour au menu</a>
  </div>
<?php else: ?>
  <div class="inv-head">
    <div style="display:flex;gap:14px;align-items:center">
      <img src="images/logo.png" alt="" />
      <div><div class="brand__name serif">Kudia Mboté</div><div style="font-size:.72rem;letter-spacing:.18em;text-transform:uppercase;color:#cfc7b8;margin-top:4px">Le goût du Congo à votre table</div></div>
    </div>
    <div class="meta"><div style="font-size:.72rem;letter-spacing:.14em;text-transform:uppercase;color:#cfc7b8">Facture N°</div>
      <div class="num"><?= e($commande->numero) ?></div>
      <div style="font-size:.88rem;color:#cfc7b8;margin-top:4px"><?= e($dateAffichee) ?></div></div>
  </div>
  <div class="inv-body">
    <div class="inv-parties">
      <div><h4>Émise par</h4><p><b>Restaurant Kudia-Mbote</b><br>Avenue de la Cuisine, Brazzaville<br>République du Congo<br>+242 06 000 0000</p></div>
      <div><h4>Facturé à</h4><p><b><?= e($commande->nom_client) ?></b><br><?= e($commande->telephone) ?><br>Mode : <?= $commande->type_commande === 'livraison' ? 'Livraison' : 'Sur place' ?><br>Statut : <span class="badge badge--ok" style="font-size:.7rem">Payé</span></p></div>
    </div>
    <table class="inv">
      <thead><tr><th>Plat</th><th class="r">P.U.</th><th class="r">Qté</th><th class="r">Total</th></tr></thead>
      <tbody>
        <?php foreach ($commande->lignes as $l): ?>
          <tr>
            <td><span class="nm"><?= e($l->plat_nom) ?></span><br><span class="muted" style="font-size:.82rem"><?= e($l->categorie) ?></span></td>
            <td class="r"><?= fmt($l->prix_unitaire) ?></td>
            <td class="r"><?= $l->quantite ?></td>
            <td class="r"><b><?= fmt($l->prix_unitaire * $l->quantite) ?></b></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="inv-totals">
      <div class="row"><span class="muted">Sous-total</span><span><?= fmt($commande->sous_total) ?> FCFA</span></div>
      <div class="row"><span class="muted">Livraison</span><span><?= fmt($commande->frais_livraison) ?> FCFA</span></div>
      <div class="row grand"><span>Total à payer</span><span class="v"><?= fmt($commande->total) ?> <small style="font-size:.9rem">FCFA</small></span></div>
    </div>
  </div>
  <div class="inv-foot">
    <div><b>Merci pour votre commande !</b><br><span class="muted" style="font-size:.88rem">Conservez cette facture comme justificatif.</span></div>
    <span class="paid-stamp"><i class="fa-solid fa-circle-check"></i> PAYÉ</span>
  </div>
<?php endif; ?>
</div>

<p class="center no-print muted" style="margin:-18px 0 40px;font-size:.88rem">
  <span class="php-hint"><b>PHP&nbsp;:</b> facture.php génère ce HTML puis Dompdf → facture.pdf</span>
</p>
</body>
</html>
