<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/message_model.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.php');
    exit;
}

$nom     = trim($_POST['nom'] ?? '');
$prenom  = trim($_POST['prenom'] ?? '');
$email   = trim($_POST['email'] ?? '');
$tel     = trim($_POST['tel'] ?? '');
$sujet   = trim($_POST['sujet'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($nom === '' || $email === '' || $message === '') {
    flash('Nom, email et message sont obligatoires.', 'err');
    header('Location: ../contact.php');
    exit;
}

$repo = new messageRepository();
$repo->creer([
    'nom'       => $nom,
    'prenom'    => $prenom !== '' ? $prenom : null,
    'email'     => $email,
    'telephone' => $tel !== '' ? $tel : null,
    'sujet'     => $sujet !== '' ? $sujet : null,
    'message'   => $message,
]);

flash('Message envoyé, merci ' . $nom . ' ! Nous vous répondrons sous 24h.');
header('Location: ../contact.php');
exit;
