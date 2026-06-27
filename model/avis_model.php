<?php
require_once __DIR__ . "/../db/database.php";

class avisRepository
{
    public function creer(array $d): void
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "INSERT INTO avis (plat_id, utilisateur_id, nom_client, note, commentaire)
             VALUES (:plat_id, :utilisateur_id, :nom_client, :note, :commentaire)"
        );
        $stmt->execute([
            'plat_id'        => $d['plat_id'],
            'utilisateur_id' => $d['utilisateur_id'],
            'nom_client'     => $d['nom_client'],
            'note'           => $d['note'],
            'commentaire'    => $d['commentaire'],
        ]);
    }

    /* Tous les avis (admin) avec le nom du plat */
    public function getAll()
    {
        $database = getConnection();
        return $database->query(
            "SELECT a.*, p.nom AS plat_nom
             FROM avis a
             JOIN plats p ON p.id = a.plat_id
             ORDER BY a.date_avis DESC"
        )->fetchAll();
    }

    public function changerStatut(int $id, string $statut): void
    {
        $autorises = ['en_attente', 'approuve', 'rejete'];
        if (!in_array($statut, $autorises, true)) return;
        $database = getConnection();
        $stmt = $database->prepare("UPDATE avis SET statut = :s WHERE id = :id");
        $stmt->execute(['s' => $statut, 'id' => $id]);
    }

    public function supprimer(int $id): void
    {
        $database = getConnection();
        $stmt = $database->prepare("DELETE FROM avis WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
