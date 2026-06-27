<?php
require_once __DIR__ . "/../db/database.php";

class reservationRepository
{
    public function creer(array $d): void
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "INSERT INTO reservations
                (utilisateur_id, nom, telephone, date_reservation, heure, nb_personnes, note)
             VALUES
                (:utilisateur_id, :nom, :telephone, :date, :heure, :personnes, :note)"
        );
        $stmt->execute([
            'utilisateur_id' => $d['utilisateur_id'],
            'nom'            => $d['nom'],
            'telephone'      => $d['telephone'],
            'date'           => $d['date_reservation'],
            'heure'          => $d['heure'],
            'personnes'      => $d['nb_personnes'],
            'note'           => $d['note'],
        ]);
    }

    public function getParUtilisateur(int $utilisateurId)
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "SELECT * FROM reservations WHERE utilisateur_id = :id ORDER BY date_reservation DESC, heure DESC"
        );
        $stmt->execute(['id' => $utilisateurId]);
        return $stmt->fetchAll();
    }

    public function getAll()
    {
        $database = getConnection();
        return $database->query(
            "SELECT * FROM reservations ORDER BY date_reservation DESC, heure DESC"
        )->fetchAll();
    }

    public function changerStatut(int $id, string $statut): void
    {
        $autorises = ['en_attente', 'confirmee', 'refusee', 'annulee'];
        if (!in_array($statut, $autorises, true)) return;
        $database = getConnection();
        $stmt = $database->prepare("UPDATE reservations SET statut = :s WHERE id = :id");
        $stmt->execute(['s' => $statut, 'id' => $id]);
    }
}
