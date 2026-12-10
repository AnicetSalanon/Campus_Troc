<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Contrôleur des pages d'erreur 404 (introuvable) et 403 (accès interdit).
 * Appelé par index.php quand un contrôleur lève PageIntrouvable ou AccesInterdit.
 */

class ErreurControleur extends Controleur
{
    public function afficherErreur(int $code): void
    {
        // Une vue commencée avant l'erreur ne doit pas s'afficher
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code($code);
        if ($code === 403) {
            $this->afficher('erreurs/403', [], 'Accès interdit');
        } else {
            $this->afficher('erreurs/404', [], 'Page introuvable');
        }
    }
}
