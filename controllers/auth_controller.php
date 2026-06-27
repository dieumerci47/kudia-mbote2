<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/utilisateur_model.php";

$repo   = new utilisateurRepository();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

/* ---- Déconnexion ---- */
if ($action === 'logout') {
    unset($_SESSION['utilisateur']);
    flash('Vous êtes déconnecté.');
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../connexion.php');
    exit;
}

/* ---- Connexion ---- */
if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['pass'] ?? '';

    $u = $repo->getParEmail($email);
    if (!$u || !password_verify($pass, $u->mot_de_passe)) {
        flash('Email ou mot de passe incorrect.', 'err');
        header('Location: ../connexion.php');
        exit;
    }

    $_SESSION['utilisateur'] = (object) [
        'id'     => (int) $u->id,
        'nom'    => $u->nom,
        'prenom' => $u->prenom,
        'email'  => $u->email,
        'role'   => $u->role,
    ];
    flash('Connexion réussie ! Bienvenue ' . $u->prenom . '.');
    header('Location: ' . ($u->role === 'admin' ? '../admin.php' : '../compte.php'));
    exit;
}

/* ---- Inscription ---- */
if ($action === 'register') {
    $nom    = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $tel    = trim($_POST['tel'] ?? '');
    $pass   = $_POST['pass'] ?? '';

    if ($nom === '' || $prenom === '' || $email === '' || strlen($pass) < 8) {
        flash('Champs obligatoires manquants ou mot de passe trop court (8 caractères min.).', 'err');
        header('Location: ../inscription.php');
        exit;
    }
    if ($repo->emailExiste($email)) {
        flash('Un compte existe déjà avec cet email.', 'err');
        header('Location: ../inscription.php');
        exit;
    }

    $id = $repo->creer([
        'nom'          => $nom,
        'prenom'       => $prenom,
        'email'        => $email,
        'mot_de_passe' => password_hash($pass, PASSWORD_DEFAULT),
        'telephone'    => $tel !== '' ? $tel : null,
    ]);

    $_SESSION['utilisateur'] = (object) [
        'id'     => $id,
        'nom'    => $nom,
        'prenom' => $prenom,
        'email'  => $email,
        'role'   => 'client',
    ];
    flash('Compte créé ! Bienvenue chez Kudia Mboté.');
    header('Location: ../compte.php');
    exit;
}

header('Location: ../connexion.php');
exit;
