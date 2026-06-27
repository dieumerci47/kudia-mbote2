<?php
require_once __DIR__ . "/../db/database.php";

class commandeRepository
{
    /* Crée une commande + ses lignes de détail dans une transaction.
       $panier = [plat_id => quantite]. Renvoie le numéro généré. */
    public function creer(array $infos, array $panier): string
    {
        $database = getConnection();
        $database->beginTransaction();
        try {
            // Recalcul des prix côté serveur (sécurité : on ne fait pas confiance au client)
            $sousTotal = 0;
            $lignes = [];
            $stmtPlat = $database->prepare("SELECT id, prix FROM plats WHERE id = :id");
            foreach ($panier as $platId => $quantite) {
                $stmtPlat->execute(['id' => $platId]);
                $plat = $stmtPlat->fetch();
                if (!$plat) continue;
                $quantite = max(1, (int) $quantite);
                $sousTotal += $plat->prix * $quantite;
                $lignes[] = ['plat_id' => $plat->id, 'quantite' => $quantite, 'prix' => $plat->prix];
            }

            $frais = ($infos['type_commande'] === 'livraison') ? 1000 : 0;
            $total = $sousTotal + $frais;
            $numero = 'KM-' . random_int(100000, 999999);

            $stmt = $database->prepare(
                "INSERT INTO commandes
                    (numero, utilisateur_id, nom_client, telephone, type_commande,
                     adresse_livraison, sous_total, frais_livraison, total)
                 VALUES
                    (:numero, :utilisateur_id, :nom_client, :telephone, :type_commande,
                     :adresse, :sous_total, :frais, :total)"
            );
            $stmt->execute([
                'numero'         => $numero,
                'utilisateur_id' => $infos['utilisateur_id'],
                'nom_client'     => $infos['nom_client'],
                'telephone'      => $infos['telephone'],
                'type_commande'  => $infos['type_commande'],
                'adresse'        => $infos['adresse_livraison'],
                'sous_total'     => $sousTotal,
                'frais'          => $frais,
                'total'          => $total,
            ]);
            $commandeId = (int) $database->lastInsertId();

            $stmtDetail = $database->prepare(
                "INSERT INTO details_commande (commande_id, plat_id, quantite, prix_unitaire)
                 VALUES (:commande_id, :plat_id, :quantite, :prix)"
            );
            foreach ($lignes as $l) {
                $stmtDetail->execute([
                    'commande_id' => $commandeId,
                    'plat_id'     => $l['plat_id'],
                    'quantite'    => $l['quantite'],
                    'prix'        => $l['prix'],
                ]);
            }

            $database->commit();
            return $numero;
        } catch (Throwable $ex) {
            $database->rollBack();
            throw $ex;
        }
    }

    /* Une commande par son numéro (+ ses lignes) */
    public function getParNumero(string $numero)
    {
        $database = getConnection();
        $stmt = $database->prepare("SELECT * FROM commandes WHERE numero = :numero");
        $stmt->execute(['numero' => $numero]);
        $commande = $stmt->fetch();
        if (!$commande) return null;

        $stmtD = $database->prepare(
            "SELECT d.*, p.nom AS plat_nom, p.image AS plat_image, c.nom AS categorie
             FROM details_commande d
             JOIN plats p ON p.id = d.plat_id
             JOIN categories c ON c.id = p.categorie_id
             WHERE d.commande_id = :id"
        );
        $stmtD->execute(['id' => $commande->id]);
        $commande->lignes = $stmtD->fetchAll();
        return $commande;
    }

    /* Commandes d'un utilisateur (espace client) */
    public function getParUtilisateur(int $utilisateurId)
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "SELECT * FROM commandes WHERE utilisateur_id = :id ORDER BY date_commande DESC"
        );
        $stmt->execute(['id' => $utilisateurId]);
        $commandes = $stmt->fetchAll();

        $stmtD = $database->prepare(
            "SELECT d.*, p.nom AS plat_nom, p.image AS plat_image
             FROM details_commande d
             JOIN plats p ON p.id = d.plat_id
             WHERE d.commande_id = :id"
        );
        foreach ($commandes as $c) {
            $stmtD->execute(['id' => $c->id]);
            $c->lignes = $stmtD->fetchAll();
        }
        return $commandes;
    }

    /* Toutes les commandes (admin) */
    public function getAll()
    {
        $database = getConnection();
        return $database->query(
            "SELECT c.*, (SELECT COALESCE(SUM(quantite),0) FROM details_commande d WHERE d.commande_id = c.id) AS nb_articles
             FROM commandes c
             ORDER BY c.date_commande DESC"
        )->fetchAll();
    }

    public function changerStatut(int $id, string $statut): void
    {
        $autorises = ['nouvelle', 'en_preparation', 'livree', 'annulee'];
        if (!in_array($statut, $autorises, true)) return;
        $database = getConnection();
        $stmt = $database->prepare("UPDATE commandes SET statut = :s WHERE id = :id");
        $stmt->execute(['s' => $statut, 'id' => $id]);
    }

    /* Statistiques pour le tableau de bord admin */
    public function statistiques(): object
    {
        $database = getConnection();
        $row = $database->query(
            "SELECT COUNT(*) AS nb_commandes, COALESCE(SUM(total),0) AS chiffre_affaires
             FROM commandes WHERE statut <> 'annulee'"
        )->fetch();
        return $row;
    }
}
