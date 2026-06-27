<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/commande_model.php";
require_once __DIR__ . "/panier_controller.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../panier.php');
    exit;
}

$panier = panier();
if (!$panier) {
    flash('Votre panier est vide.', 'err');
    header('Location: ../panier.php');
    exit;
}

$nom     = trim($_POST['nom'] ?? '');
$tel     = trim($_POST['tel'] ?? '');
$type    = ($_POST['type_commande'] ?? 'livraison') === 'surplace' ? 'surplace' : 'livraison';
$adresse = trim($_POST['adresse'] ?? '');

if ($nom === '' || $tel === '') {
    flash('Nom et téléphone sont obligatoires.', 'err');
    header('Location: ../panier.php');
    exit;
}
if ($type === 'livraison' && $adresse === '') {
    flash('Adresse de livraison requise.', 'err');
    header('Location: ../panier.php');
    exit;
}

$utilisateur = utilisateurConnecte();

$repo = new commandeRepository();
$numero = $repo->creer([
    'utilisateur_id'    => $utilisateur->id ?? null,
    'nom_client'        => $nom,
    'telephone'         => $tel,
    'type_commande'     => $type,
    'adresse_livraison' => $type === 'livraison' ? $adresse : null,
], $panier);

panierVider();
header('Location: ../facture.php?num=' . urlencode($numero));
exit;
