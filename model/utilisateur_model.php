<?php
require_once __DIR__ . "/../db/database.php";

class utilisateurRepository
{
    public function getParEmail(string $email)
    {
        $database = getConnection();
        $stmt = $database->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function emailExiste(string $email): bool
    {
        return (bool) $this->getParEmail($email);
    }

    /* Inscription : le mot de passe est déjà haché par le contrôleur */
    public function creer(array $d): int
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone)
             VALUES (:nom, :prenom, :email, :mot_de_passe, :telephone)"
        );
        $stmt->execute([
            'nom'          => $d['nom'],
            'prenom'       => $d['prenom'],
            'email'        => $d['email'],
            'mot_de_passe' => $d['mot_de_passe'],
            'telephone'    => $d['telephone'],
        ]);
        return (int) $database->lastInsertId();
    }

    public function compter(): int
    {
        $database = getConnection();
        return (int) $database->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
    }
}
