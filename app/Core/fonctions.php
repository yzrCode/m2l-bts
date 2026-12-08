<?php
// Petites fonctions utilisées dans les vues et les contrôleurs.

// Protège contre les failles XSS : à utiliser pour toute donnée affichée dans une page.
function echapperHtml($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Construit une adresse de l'application, par exemple index.php?page=licencies&action=fiche&id=3
function url(string $page, string $action = 'index', array $parametres = []): string
{
    $tous = array_merge(['page' => $page, 'action' => $action], $parametres);
    return 'index.php?' . http_build_query($tous);
}

// Champ caché à placer dans chaque formulaire POST (protection CSRF).
function champCsrf(): string
{
    return '<input type="hidden" name="jeton" value="' . echapperHtml($_SESSION['jeton'] ?? '') . '">';
}

// 2012-03-14 => 14/03/2012
function formaterDate(?string $date): string
{
    if ($date === null || $date === '') {
        return 'Non renseignée';
    }
    return date('d/m/Y', strtotime($date));
}

// 2026-11-29 15:00:00 => 29/11/2026 à 15h00
function formaterDateHeure(string $dateHeure): string
{
    return date('d/m/Y \à H\hi', strtotime($dateHeure));
}

// 120.5 => 120,50 €
function formaterMontant(float $montant): string
{
    return number_format($montant, 2, ',', ' ') . ' €';
}
