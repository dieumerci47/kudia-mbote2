<?php
/* ============================================================
   Connexion à la base de données (PDO / MySQL)
   ============================================================ */

function getConnection(): PDO
{
    static $database = null;          // une seule connexion par requête
    if ($database === null) {
        $database = new PDO(
            "mysql:host=localhost;dbname=kudia_mbote1;charset=utf8mb4",
            "root",
            "",
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $database;
}
