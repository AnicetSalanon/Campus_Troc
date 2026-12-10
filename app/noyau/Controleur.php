<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Classe mère de tous les contrôleurs.
 * Un contrôleur reçoit la demande, appelle les modèles (classes Repository), puis :
 *   - soit affiche une vue :      $this->afficher('public/accueil_David', ['annonces' => $annonces], 'Accueil');
 *   - soit redirige (après un POST) :  rediriger('mes-annonces');
 *   - soit signale une erreur :   $this->introuvable();  (404)   $this->interdit();  (403)
 */

abstract class Controleur
{
    public function __construct(protected PDO $pdo, protected Authentification $auth)
    {
    }

    /*
     * Affiche une vue de app/vues/ dans le gabarit commun (en-tête, menu, messages flash, pied de page).
     * Les clés de $donnees deviennent des variables dans la vue.
     */
    protected function afficher(string $vue, array $donnees = [], string $titre = ''): void
    {
        $auth = $this->auth;
        extract($donnees, EXTR_SKIP);

        // 1. La vue de la page, mise de côté dans $contenu
        ob_start();
        require __DIR__ . '/../vues/' . $vue . '.php';
        $contenu = ob_get_clean();

        // 2. Le gabarit commun, qui affiche $contenu au milieu
        $titre_page = $titre !== '' ? $titre . ' – Campus Troc' : 'Campus Troc';
        $utilisateur = $this->auth->utilisateur();
        $nb_non_lus = $utilisateur !== null
            ? (new MessageRepository($this->pdo))->nombreNonLus((int) $utilisateur['id'])
            : 0;
        $flashs = Flash::lire();
        require __DIR__ . '/../vues/gabarit.php';
    }

    /*
     * Vrai si la page a été appelée en POST avec un jeton CSRF valide.
     * Un POST sans jeton valide (formulaire venu d'un autre site, ou page restée ouverte
     * après la fin de la session) est refusé : message d'erreur et retour sur la page.
     */
    protected function estPost(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        }
        $retour = adresse_du_site($_SERVER['REQUEST_URI'] ?? null) ? $_SERVER['REQUEST_URI'] : url();
        // Envoi plus lourd que post_max_size : PHP vide $_POST et $_FILES
        if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            Flash::ajouter('erreur', 'Les fichiers envoyés sont trop lourds. Envoyez moins de photos à la fois (2 Mo au plus chacune).');
            rediriger_adresse($retour);
        }
        if (!Csrf::valide($_POST['csrf'] ?? null)) {
            Flash::ajouter('erreur', 'Le formulaire a expiré. Merci de recommencer.');
            rediriger_adresse($retour);
        }
        return true;
    }

    protected function introuvable(): void
    {
        throw new PageIntrouvable();
    }

    protected function interdit(): void
    {
        throw new AccesInterdit();
    }

    // Identifiant numérique positif lu dans $_GET ou $_POST, sinon null
    protected function lireId(array $source, string $cle = 'id'): ?int
    {
        $id = filter_var($source[$cle] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? null : $id;
    }

    // Numéro de page lu dans l'adresse (&page=2), 1 par défaut
    protected function lirePage(): int
    {
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $page === false ? 1 : $page;
    }

    protected function nombreDePages(int $nb_elements): int
    {
        return max(1, (int) ceil($nb_elements / NB_PAR_PAGE));
    }
}
