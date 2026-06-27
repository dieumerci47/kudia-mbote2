<?php
/* ============================================================
   Fonctions utilitaires (helpers)
   ============================================================ */

/* Échappe une valeur pour un affichage HTML sûr */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/* Formate un prix entier à la française : 4500 -> « 4 500 » */
function fmt($n): string
{
    return number_format((float) $n, 0, ',', ' ');
}

/* Renvoie l'utilisateur connecté (objet) ou null */
function utilisateurConnecte()
{
    return $_SESSION['utilisateur'] ?? null;
}

/* Vrai si un utilisateur est connecté */
function estConnecte(): bool
{
    return isset($_SESSION['utilisateur']);
}

/* Enregistre un message flash (affiché au prochain chargement de page) */
function flash(string $message, string $type = 'ok'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

/* Récupère et efface le message flash courant, ou null */
function flashGet(): ?array
{
    if (!isset($_SESSION['flash'])) return null;
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

/* Affiche les étoiles d'une note (0.0 – 5.0) */
function starHtml(float $note): string
{
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($note)) {
            $html .= '<i class="fa-solid fa-star"></i>';        // étoile pleine
        } elseif ($i - $note < 1) {
            $html .= '<i class="fa-solid fa-star-half-stroke"></i>'; // demi-étoile
        } else {
            $html .= '<i class="fa-regular fa-star"></i>';      // étoile vide
        }
    }
    return '<span class="stars">' . $html . '</span>';
}
