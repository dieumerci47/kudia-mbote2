<?php
require_once __DIR__ . "/../functions/bootstrap.php";
require_once __DIR__ . "/../model/plat_model.php";

/* ============================================================
   Panier stocké en session : $_SESSION['panier'] = [plat_id => quantite]
   ============================================================ */

function panier(): array
{
    return $_SESSION['panier'] ?? [];
}

function panierAjouter(int $id, int $qte = 1): void
{
    $p = panier();
    $p[$id] = ($p[$id] ?? 0) + max(1, $qte);
    $_SESSION['panier'] = $p;
}

function panierDefinirQte(int $id, int $qte): void
{
    $p = panier();
    if ($qte <= 0) {
        unset($p[$id]);
    } else {
        $p[$id] = $qte;
    }
    $_SESSION['panier'] = $p;
}

function panierRetirer(int $id): void
{
    $p = panier();
    unset($p[$id]);
    $_SESSION['panier'] = $p;
}

function panierVider(): void
{
    $_SESSION['panier'] = [];
}

/* Nombre total d'articles (pour le badge du panier) */
function panierNombre(): int
{
    return array_sum(panier());
}

/* Lignes du panier enrichies avec les infos plat (depuis la DB) */
function panierItems(): array
{
    $p = panier();
    if (!$p) return [];

    $repo = new platRepository();
    $items = [];
    foreach ($p as $id => $qte) {
        $plat = $repo->getById($id);
        if ($plat) {
            $items[] = (object) ['plat' => $plat, 'qty' => (int) $qte];
        }
    }
    return $items;
}

function panierSousTotal(): int
{
    $total = 0;
    foreach (panierItems() as $item) {
        $total += $item->plat->prix * $item->qty;
    }
    return $total;
}

/* ------------------------------------------------------------
   Traitement des actions (ajout / modif / suppression)
   Déclenché uniquement quand le formulaire poste une « action ».
   ------------------------------------------------------------ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id     = (int) ($_POST['id'] ?? 0);
    $retour = $_POST['retour'] ?? 'menu.php';

    switch ($action) {
        case 'ajouter':
            $qte = (int) ($_POST['quantite'] ?? 1);
            if ($id) panierAjouter($id, $qte);
            flash('Plat ajouté au panier.');
            break;
        case 'definir':
            panierDefinirQte($id, (int) ($_POST['quantite'] ?? 1));
            break;
        case 'retirer':
            panierRetirer($id);
            break;
        case 'vider':
            panierVider();
            break;
    }

    // Requête AJAX : on répond en JSON (pas de rechargement de page)
    if (!empty($_POST['ajax'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok'        => true,
            'count'     => panierNombre(),
            'sousTotal' => panierSousTotal(),
        ]);
        exit;
    }

    header('Location: ../' . $retour);
    exit;
}
