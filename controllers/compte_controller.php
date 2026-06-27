<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/commande_model.php";
require_once __DIR__ . "/../model/reservation_model.php";
require_once __DIR__ . "/../model/plat_model.php";

/* Page réservée aux utilisateurs connectés */
if (!estConnecte()) {
    flash('Veuillez vous connecter pour accéder à votre espace.', 'err');
    header('Location: connexion.php');
    exit;
}

$utilisateur = utilisateurConnecte();

$commandeRepository    = new commandeRepository();
$reservationRepository = new reservationRepository();
$platRepository        = new platRepository();

$commandes    = $commandeRepository->getParUtilisateur($utilisateur->id);
$reservations = $reservationRepository->getParUtilisateur($utilisateur->id);
$plats        = $platRepository->getTop(6);   // plats proposés à la notation
