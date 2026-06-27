<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/plat_model.php";
require_once __DIR__ . "/../model/commande_model.php";
require_once __DIR__ . "/../model/reservation_model.php";
require_once __DIR__ . "/../model/avis_model.php";
require_once __DIR__ . "/../model/message_model.php";
require_once __DIR__ . "/../model/utilisateur_model.php";

/* ------------------------------------------------------------
   Accès réservé aux administrateurs
   ------------------------------------------------------------ */
$utilisateur = utilisateurConnecte();
if (!$utilisateur) {
    flash('Veuillez vous connecter avec un compte administrateur.', 'err');
    header('Location: ../connexion.php');
    exit;
}
if (($utilisateur->role ?? 'client') !== 'admin') {
    flash('Accès refusé : espace réservé aux administrateurs.', 'err');
    header('Location: ../index.php');
    exit;
}

$platRepository        = new platRepository();
$categorieRepository   = new categorieRepository();
$commandeRepository    = new commandeRepository();
$reservationRepository = new reservationRepository();
$avisRepository        = new avisRepository();
$messageRepository     = new messageRepository();
$utilisateurRepository = new utilisateurRepository();

/* ------------------------------------------------------------
   Traitement des actions admin (POST), puis redirection (PRG)
   ------------------------------------------------------------ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {

        /* ---- Plats : enregistrer (ajout ou modification) ---- */
        case 'plat_save':
            $id          = (int) ($_POST['id'] ?? 0);
            $categorieId = $categorieRepository->getIdParNom($_POST['categorie'] ?? '');
            $donnees = [
                'categorie_id' => $categorieId ?: 1,
                'nom'          => trim($_POST['nom'] ?? ''),
                'description'  => trim($_POST['description'] ?? ''),
                'prix'         => (int) ($_POST['prix'] ?? 0),
                'image'        => trim($_POST['image_actuelle'] ?? ''),
            ];

            // Upload d'image éventuel
            if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                    $nomFichier = 'images/plat_' . uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/../' . $nomFichier);
                    $donnees['image'] = $nomFichier;
                }
            }

            if ($donnees['nom'] === '') {
                flash('Le nom du plat est obligatoire.', 'err');
            } elseif ($id > 0) {
                $platRepository->modifier($id, $donnees);
                flash('Plat modifié.');
            } else {
                $platRepository->creer($donnees);
                flash('Plat ajouté.');
            }
            break;

        case 'plat_delete':
            try {
                $platRepository->supprimer((int) ($_POST['id'] ?? 0));
                flash('Plat supprimé.');
            } catch (Throwable $ex) {
                flash('Impossible de supprimer ce plat : il est lié à des commandes existantes.', 'err');
            }
            break;

        /* ---- Commandes ---- */
        case 'commande_statut':
            $commandeRepository->changerStatut((int) $_POST['id'], $_POST['statut'] ?? '');
            flash('Statut de la commande mis à jour.');
            break;

        /* ---- Réservations ---- */
        case 'resa_statut':
            $reservationRepository->changerStatut((int) $_POST['id'], $_POST['statut'] ?? '');
            flash('Réservation mise à jour.');
            break;

        /* ---- Avis ---- */
        case 'avis_statut':
            $avisRepository->changerStatut((int) $_POST['id'], $_POST['statut'] ?? '');
            flash('Avis modéré.');
            break;
        case 'avis_delete':
            $avisRepository->supprimer((int) $_POST['id']);
            flash('Avis supprimé.');
            break;

        /* ---- Messages ---- */
        case 'message_delete':
            $messageRepository->supprimer((int) $_POST['id']);
            flash('Message supprimé.');
            break;
    }

    header('Location: ../admin.php');
    exit;
}

/* ------------------------------------------------------------
   Données pour l'affichage
   ------------------------------------------------------------ */
$stats        = $commandeRepository->statistiques();
$nbUtilisateurs = $utilisateurRepository->compter();
$plats        = $platRepository->getAll();
$topPlats     = $platRepository->getTop(5);
$commandes    = $commandeRepository->getAll();
$reservations = $reservationRepository->getAll();
$messages     = $messageRepository->getAll();
$avis         = $avisRepository->getAll();
$categories   = $categorieRepository->getAll();
