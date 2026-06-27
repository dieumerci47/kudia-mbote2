<?php
require_once __DIR__ . "/../db/database.php";

class messageRepository
{
    public function creer(array $d): void
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "INSERT INTO messages (nom, prenom, email, telephone, sujet, message)
             VALUES (:nom, :prenom, :email, :telephone, :sujet, :message)"
        );
        $stmt->execute([
            'nom'       => $d['nom'],
            'prenom'    => $d['prenom'],
            'email'     => $d['email'],
            'telephone' => $d['telephone'],
            'sujet'     => $d['sujet'],
            'message'   => $d['message'],
        ]);
    }

    public function getAll()
    {
        $database = getConnection();
        return $database->query("SELECT * FROM messages ORDER BY date_envoi DESC")->fetchAll();
    }

    public function supprimer(int $id): void
    {
        $database = getConnection();
        $stmt = $database->prepare("DELETE FROM messages WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
