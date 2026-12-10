<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Petites fonctions d'aide utilisées par les contrôleurs et les vues :
 * adresses, redirections, affichage sécurisé et mise en forme.
 * Aucune requête SQL ici : les requêtes sont dans les classes de app/modeles/.
 */

/* ---------- Affichage sécurisé ---------- */

// À utiliser pour TOUTE donnée affichée, par exemple : echo e($annonce['titre']);
function e(?string $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

/* ---------- Adresses et redirections ---------- */

/*
 * Adresse d'une page du site (toutes passent par index.php) :
 *     url('annonce', ['id' => 3])  ->  /campus-troc/index.php?route=annonce&id=3
 *     url()                        ->  /campus-troc/            (accueil)
 */
function url(string $route = '', array $params = []): string
{
    if (($route === '' || $route === 'accueil') && empty($params)) {
        return BASE_URL;
    }
    return BASE_URL . 'index.php?' . http_build_query(['route' => $route === '' ? 'accueil' : $route] + $params);
}

// Adresse d'un fichier du site (feuille de style, script, image) : asset('css/style.css')
function asset(string $chemin): string
{
    return BASE_URL . ltrim($chemin, '/');
}

// Redirection vers une page du site puis arrêt du script (POST/Redirect/GET)
function rediriger(string $route = '', array $params = []): void
{
    rediriger_adresse(url($route, $params));
}

// Redirection vers une adresse complète du site
function rediriger_adresse(string $adresse): void
{
    header('Location: ' . $adresse);
    exit;
}

// Vrai si l'adresse est une page de ce site (pour un retour après connexion)
function adresse_du_site(?string $adresse): bool
{
    return is_string($adresse)
        && str_starts_with($adresse, BASE_URL)
        && !str_contains($adresse, '//')
        && !preg_match('/[\r\n]/', $adresse);
}

/* ---------- Vues ---------- */

// Affiche un morceau de vue réutilisable (app/vues/partiels/...) avec ses variables
function partiel(string $nom, array $donnees = []): void
{
    extract($donnees);
    require __DIR__ . '/../vues/partiels/' . $nom . '.php';
}

/* ---------- Mise en forme des annonces ---------- */

// Prix : 0 -> « Don », sinon « 25 € » ou « 12,50 € »
function format_prix($prix): string
{
    $prix = (float) $prix;
    if ($prix == 0) {
        return 'Don';
    }
    $decimales = floor($prix) == $prix ? 0 : 2;
    return number_format($prix, $decimales, ',', ' ') . ' €';
}

// Date courte comme sur la maquette : « le 02/12 »
function format_date_courte(string $date): string
{
    return 'le ' . date('d/m', strtotime($date));
}

// Date complète : « 02/12/2026 à 14h30 »
function format_date_complete(string $date): string
{
    return date('d/m/Y \à H\hi', strtotime($date));
}

// Chemin de l'image à afficher : la photo si le fichier existe, sinon l'image par défaut
function image_annonce(?string $chemin): string
{
    $fichier = __DIR__ . '/../../' . $chemin;
    if ($chemin !== null && $chemin !== '' && is_file($fichier)) {
        // ?v=date du fichier : le navigateur recharge la photo quand elle est remplacée
        return asset($chemin) . '?v=' . filemtime($fichier);
    }
    return asset(IMAGE_DEFAUT);
}

// Libellés lisibles des valeurs ENUM de la base
function libelle_etat(?string $etat): string
{
    $libelles = [
        'comme_neuf' => 'Comme neuf',
        'tres_bon'   => 'Très bon état',
        'bon'        => 'Bon état',
        'correct'    => 'État correct',
    ];
    return $libelles[$etat] ?? '';
}

function libelle_statut(string $statut): string
{
    $libelles = [
        'en_ligne' => 'En ligne',
        'reservee' => 'Réservée',
        'vendue'   => 'Vendue',
        'retiree'  => 'Retirée',
    ];
    return $libelles[$statut] ?? $statut;
}
