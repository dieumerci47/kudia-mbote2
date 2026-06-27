<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/commande_model.php";

$numero = $_GET['num'] ?? '';

$commandeRepository = new commandeRepository();
$commande = $numero !== '' ? $commandeRepository->getParNumero($numero) : null;
