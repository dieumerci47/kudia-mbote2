<?php
/* ============================================================
   Bootstrap — inclus en tête de chaque contrôleur.
   Démarre la session, charge la connexion DB et les helpers.
   ============================================================ */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../db/database.php";
require_once __DIR__ . "/helper.php";
