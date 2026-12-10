<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Configuration du site Campus Troc.
 * Adapter ces valeurs à votre installation WampServer.
 */

// Connexion à la base MySQL
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'campus_troc');
define('DB_USER', 'root');
define('DB_PASS', '');

// Adresse du site depuis la racine du serveur, calculée automatiquement
// à partir de l'emplacement de ce fichier : le dossier peut porter n'importe quel nom
// (ex. C:\wamp64\www\Campus troc\  ->  '/Campus%20troc/').
// Avec le modèle MVC, toutes les pages passent par index.php, à la racine du site.
// En cas de problème, remplacer par l'adresse écrite à la main, ex. : define('BASE_URL', '/campus-troc/');
define('BASE_URL', calculer_base_url());

function calculer_base_url(): string
{
    $site = realpath(__DIR__);
    $script = realpath($_SERVER['SCRIPT_FILENAME'] ?? '');
    $adresse_script = $_SERVER['SCRIPT_NAME'] ?? '';   // ex. /Campus troc/index.php
    if ($site === false || $script === false || $adresse_script === '') {
        return '/';
    }
    $site = str_replace('\\', '/', $site);
    $script = str_replace('\\', '/', $script);

    // Chemin du script dans le site, ex. /index.php
    if (stripos($script, $site . '/') !== 0) {
        return '/';
    }
    $relatif = substr($script, strlen($site));
    if (strcasecmp(substr($adresse_script, -strlen($relatif)), $relatif) !== 0) {
        return '/';
    }

    // Adresse de la page moins son chemin dans le site = adresse du site
    $base = trim(substr($adresse_script, 0, -strlen($relatif)), '/');
    if ($base === '') {
        return '/';
    }
    // Encode chaque partie (espaces, accents)
    return '/' . implode('/', array_map('rawurlencode', explode('/', $base))) . '/';
}

// Image affichée quand une annonce n'a pas de photo ou que le fichier n'existe pas
define('IMAGE_DEFAUT', 'images/defaut.svg');

// Photos envoyées par l'auteur d'une annonce (sujet 6.3)
define('DOSSIER_PHOTOS', 'uploads/annonces/');   // dossier des photos, depuis la racine du site
define('PHOTOS_MAX', 5);                         // 5 photos au plus par annonce
define('PHOTO_TAILLE_MAX', 2 * 1024 * 1024);     // 2 Mo par photo (valeur par défaut de upload_max_filesize)

// Catégories de logement ou de service : leurs annonces n'ont pas d'état (comme neuf, bon...)
define('CATEGORIES_SANS_ETAT', ['Logement', 'Cours particuliers']);

// Nombre d'annonces par page (accueil, catégorie, recherche)
define('NB_PAR_PAGE', 10);

// Décor de Noël (css/noel.css + js/noel.js) : mettre false après les fêtes pour le retirer
define('DECOR_NOEL', true);

// Pendant le développement : afficher les erreurs PHP.
// Les erreurs SQL ne sont jamais affichées telles quelles à l'utilisateur.
define('MODE_DEV', true);

if (MODE_DEV) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

date_default_timezone_set('Europe/Paris');
