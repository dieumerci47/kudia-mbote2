<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/plat_model.php";
require_once __DIR__ . "/panier_controller.php";

$q    = trim($_GET['q'] ?? '');
$cat  = $_GET['cat'] ?? 'Tous';
$tri  = $_GET['sort'] ?? 'pop';

$platRepository      = new platRepository();
$categorieRepository = new categorieRepository();

$plats      = $platRepository->rechercher($q, $cat, $tri);
$categories = $categorieRepository->getNoms();
