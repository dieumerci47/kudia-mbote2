<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/reservation_model.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../reservation.php');
    exit;
}

$nom       = trim($_POST['nom'] ?? '');
$tel       = trim($_POST['tel'] ?? '');
$date      = $_POST['date'] ?? '';
$heure     = $_POST['heure'] ?? '';
$personnes = (int) ($_POST['personnes'] ?? 2);
$note      = trim($_POST['note'] ?? '');

if ($nom === '' || $tel === '' || $date === '' || $heure === '') {
    flash('Merci de remplir tous les champs obligatoires.', 'err');
    header('Location: ../reservation.php');
    exit;
}
if (strtotime($date) < strtotime(date('Y-m-d'))) {
    flash('Date invalide : choisissez une date à partir d\'aujourd\'hui.', 'err');
    header('Location: ../reservation.php');
    exit;
}

$utilisateur = utilisateurConnecte();

$repo = new reservationRepository();
$repo->creer([
    'utilisateur_id'   => $utilisateur->id ?? null,
    'nom'              => $nom,
    'telephone'        => $tel,
    'date_reservation' => $date,
    'heure'            => $heure,
    'nb_personnes'     => max(1, $personnes),
    'note'             => $note !== '' ? $note : null,
]);

flash('Réservation confirmée ! Un SMS de confirmation vous sera envoyé.');
header('Location: ../reservation.php');
exit;
