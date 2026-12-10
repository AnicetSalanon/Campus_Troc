<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Point d'entrée unique du site (modèle MVC).
 *
 * Toutes les pages passent par ce fichier : index.php?route=annonce&id=3
 *   1. le Routeur lit la route demandée et choisit le contrôleur et sa méthode ;
 *   2. le Contrôleur lit la demande, appelle les Modèles (classes Repository) ;
 *   3. puis il affiche une Vue dans le gabarit commun (en-tête + pied de page).
 *
 * Une page introuvable ou interdite lève une exception, affichée ici en 404 ou 403.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app/noyau/chargeur.php';
require_once __DIR__ . '/app/noyau/aides.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pdo = BaseDeDonnees::connexion();
$auth = new Authentification();

// Table des routes : nom de la route => [contrôleur, méthode]
$routeur = new Routeur([
    // Pages publiques (David)
    'accueil'          => [PublicControleur::class, 'accueil'],
    'categorie'        => [PublicControleur::class, 'categorie'],
    'recherche'        => [PublicControleur::class, 'recherche'],
    'annonce'          => [PublicControleur::class, 'annonce'],
    // Compte et droits (Anicet)
    'inscription'      => [CompteControleur::class, 'inscription'],
    'connexion'        => [CompteControleur::class, 'connexion'],
    'deconnexion'      => [CompteControleur::class, 'deconnexion'],
    'compte'           => [CompteControleur::class, 'compte'],
    // Annonces de l'utilisateur (Taveesha)
    'publier'          => [AnnonceControleur::class, 'publier'],
    'mes-annonces'     => [AnnonceControleur::class, 'mesAnnonces'],
    'modifier-annonce' => [AnnonceControleur::class, 'modifier'],
    'statut-annonce'   => [AnnonceControleur::class, 'changerStatut'],
    'photos-annonce'   => [AnnonceControleur::class, 'photos'],
    // Favoris et messagerie (Kylian)
    'favoris'          => [FavoriControleur::class, 'liste'],
    'favori'           => [FavoriControleur::class, 'basculer'],
    'messagerie'       => [MessagerieControleur::class, 'liste'],
    'conversation'     => [MessagerieControleur::class, 'conversation'],
    // Administration (Yoann)
    'admin'            => [AdminControleur::class, 'tableauDeBord'],
    'admin-categories' => [AdminControleur::class, 'categories'],
    'admin-retirer'    => [AdminControleur::class, 'retirerAnnonce'],
]);

try {
    $routeur->executer($_GET['route'] ?? 'accueil', $pdo, $auth);
} catch (PageIntrouvable $e) {
    (new ErreurControleur($pdo, $auth))->afficherErreur(404);
} catch (AccesInterdit $e) {
    (new ErreurControleur($pdo, $auth))->afficherErreur(403);
}
