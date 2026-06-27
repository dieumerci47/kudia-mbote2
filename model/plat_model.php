<?php
require_once __DIR__ . "/../db/database.php";

class platRepository
{
    /* Les 4 plats les mieux notés (aperçu accueil) */
    public function getAllPlatMieuxNote()
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "SELECT plats.*, c.nom AS categorie
             FROM plats
             JOIN categories c ON plats.categorie_id = c.id
             WHERE plats.populaire = 1
             ORDER BY plats.note DESC
             LIMIT 4"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /* Détail d'un plat + ses avis approuvés (LEFT JOIN) */
    public function getPlat(string $id)
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "SELECT p.*, a.nom_client AS client, a.note AS note_client, a.commentaire, a.date_avis,
                    c.nom AS categorie
             FROM plats p
             JOIN categories c ON p.categorie_id = c.id
             LEFT JOIN avis a ON a.plat_id = p.id AND a.statut = 'approuve'
             WHERE p.id = :id"
        );
        $stmt->execute(["id" => $id]);
        return $stmt->fetchAll();
    }

    /* Un seul plat (sans les avis) */
    public function getById($id)
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "SELECT p.*, c.nom AS categorie
             FROM plats p
             JOIN categories c ON p.categorie_id = c.id
             WHERE p.id = :id"
        );
        $stmt->execute(["id" => $id]);
        return $stmt->fetch();
    }

    /* Tous les plats, avec recherche / filtre catégorie / tri (menu) */
    public function rechercher(string $q = '', string $categorie = 'Tous', string $tri = 'pop')
    {
        $database = getConnection();
        $sql = "SELECT p.*, c.nom AS categorie
                FROM plats p
                JOIN categories c ON p.categorie_id = c.id
                WHERE p.disponible = 1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND (p.nom LIKE :q OR p.description LIKE :q2 OR c.nom LIKE :q3)";
            $like = '%' . $q . '%';
            $params['q'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }
        if ($categorie !== '' && $categorie !== 'Tous') {
            $sql .= " AND c.nom = :cat";
            $params['cat'] = $categorie;
        }

        switch ($tri) {
            case 'price-asc':  $sql .= " ORDER BY p.prix ASC"; break;
            case 'price-desc': $sql .= " ORDER BY p.prix DESC"; break;
            case 'rating':     $sql .= " ORDER BY p.note DESC"; break;
            default:           $sql .= " ORDER BY p.populaire DESC, p.nb_avis DESC"; break;
        }

        $stmt = $database->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /* Liste de tous les plats (admin) */
    public function getAll()
    {
        $database = getConnection();
        $stmt = $database->query(
            "SELECT p.*, c.nom AS categorie
             FROM plats p
             JOIN categories c ON p.categorie_id = c.id
             ORDER BY p.id"
        );
        return $stmt->fetchAll();
    }

    /* Plats les plus commentés (admin : top plats) */
    public function getTop(int $limit = 5)
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "SELECT p.*, c.nom AS categorie
             FROM plats p
             JOIN categories c ON p.categorie_id = c.id
             ORDER BY p.nb_avis DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function creer(array $d): int
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "INSERT INTO plats (categorie_id, nom, description, prix, image)
             VALUES (:categorie_id, :nom, :description, :prix, :image)"
        );
        $stmt->execute([
            'categorie_id' => $d['categorie_id'],
            'nom'          => $d['nom'],
            'description'  => $d['description'],
            'prix'         => $d['prix'],
            'image'        => $d['image'],
        ]);
        return (int) $database->lastInsertId();
    }

    public function modifier(int $id, array $d): void
    {
        $database = getConnection();
        $stmt = $database->prepare(
            "UPDATE plats
             SET categorie_id = :categorie_id, nom = :nom, description = :description,
                 prix = :prix, image = :image
             WHERE id = :id"
        );
        $stmt->execute([
            'categorie_id' => $d['categorie_id'],
            'nom'          => $d['nom'],
            'description'  => $d['description'],
            'prix'         => $d['prix'],
            'image'        => $d['image'],
            'id'           => $id,
        ]);
    }

    public function supprimer(int $id): void
    {
        $database = getConnection();
        $stmt = $database->prepare("DELETE FROM plats WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}

class categorieRepository
{
    /* Toutes les catégories */
    public function getAll()
    {
        $database = getConnection();
        return $database->query("SELECT * FROM categories ORDER BY id")->fetchAll();
    }

    /* Noms des catégories pour les filtres : ['Tous', 'Plats', ...] */
    public function getNoms(): array
    {
        $noms = ['Tous'];
        foreach ($this->getAll() as $c) {
            $noms[] = $c->nom;
        }
        return $noms;
    }

    public function getIdParNom(string $nom)
    {
        $database = getConnection();
        $stmt = $database->prepare("SELECT id FROM categories WHERE nom = :nom");
        $stmt->execute(['nom' => $nom]);
        $row = $stmt->fetch();
        return $row ? (int) $row->id : null;
    }
}
