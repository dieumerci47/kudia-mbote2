<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/avis_model.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../menu.php');
    exit;
}

$platId      = (int) ($_POST['plat_id'] ?? 0);
$note        = (int) ($_POST['note'] ?? 0);
$commentaire = trim($_POST['comment'] ?? '');
$retour      = $_POST['retour'] ?? ('plat.php?id=' . $platId);

$utilisateur = utilisateurConnecte();
$nom = trim($_POST['nom'] ?? '');
if ($nom === '' && $utilisateur) {
    $nom = $utilisateur->prenom . ' ' . $utilisateur->nom;
}

if ($platId < 1 || $note < 1 || $note > 5 || $commentaire === '' || $nom === '') {
    flash('Merci de choisir un plat, une note (1 à 5) et d\'écrire un commentaire.', 'err');
    header('Location: ../' . $retour);
    exit;
}

$repo = new avisRepository();
$repo->creer([
    'plat_id'        => $platId,
    'utilisateur_id' => $utilisateur->id ?? null,
    'nom_client'     => $nom,
    'note'           => $note,
    'commentaire'    => $commentaire,
]);

flash('Merci pour votre avis ! Il sera publié après validation.');
header('Location: ../' . $retour);
exit;
