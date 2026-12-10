<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Chargement automatique des classes (autoload).
 * Quand le code utilise une classe, par exemple AnnonceRepository, PHP appelle cette fonction,
 * qui cherche le fichier dans app/noyau, app/modeles puis app/controleurs.
 * Les fichiers portent le prénom de leur auteur : AnnonceRepository_David_Taveesha.php
 * contient la classe AnnonceRepository. Les fichiers communs n'ont pas de prénom (Routeur.php).
 */

spl_autoload_register(function (string $classe): void {
    if (!preg_match('/^[A-Za-z]+$/', $classe)) {
        return;
    }
    foreach (['noyau', 'modeles', 'controleurs'] as $dossier) {
        $base = __DIR__ . '/../' . $dossier . '/' . $classe;
        if (is_file($base . '.php')) {
            require_once $base . '.php';
            return;
        }
        $fichiers = glob($base . '_*.php');
        if (!empty($fichiers)) {
            require_once $fichiers[0];
            return;
        }
    }
});
