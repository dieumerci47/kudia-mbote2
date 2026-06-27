<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/plat_model.php";

$platRepository = new platRepository();
$plats = $platRepository->getAllPlatMieuxNote();

if (isset($_GET['id'])) {
    $plat = $platRepository->getPlat($_GET['id']);
}
