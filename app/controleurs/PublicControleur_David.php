<?php
// Fait par : David (pages publiques)
/*
 * Contrôleur des pages publiques : accueil, catégories, recherche, page d'une annonce.
 * Responsable : David
 */

class PublicControleur extends Controleur
{
    // Accueil : les 10 annonces en ligne les plus récentes (pagination 10 par page)
    public function accueil(): void
    {
        $annonces = new AnnonceRepository($this->pdo);

        $page = $this->lirePage();
        $nb_pages = $this->nombreDePages($annonces->compterEnLigne());
        if ($page > $nb_pages) {
            $this->introuvable();
        }

        $this->afficher('public/accueil_David', [
            'categories' => (new CategorieRepository($this->pdo))->toutes(),
            'annonces'   => $annonces->dernieres(NB_PAR_PAGE, ($page - 1) * NB_PAR_PAGE),
            'page'       => $page,
            'nb_pages'   => $nb_pages,
        ], 'Accueil');
    }

    /*
     * Catégories. Sans id : la liste des catégories.
     * Avec id : les annonces en ligne de la catégorie, de la moins chère à la plus chère.
     */
    public function categorie(): void
    {
        $categories = new CategorieRepository($this->pdo);
        $donnees = ['categories' => $categories->toutes(), 'categorie' => null];

        if (isset($_GET['id'])) {
            $id = $this->lireId($_GET);
            $categorie = $id !== null ? $categories->trouver($id) : null;
            if ($categorie === null) {
                $this->introuvable();
            }
            $annonces = new AnnonceRepository($this->pdo);
            $nb_annonces = $annonces->compterParCategorie($id);
            $page = $this->lirePage();
            $nb_pages = $this->nombreDePages($nb_annonces);
            if ($page > $nb_pages) {
                $this->introuvable();
            }
            $donnees['categorie'] = $categorie;
            $donnees += [
                'nb_annonces' => $nb_annonces,
                'annonces'    => $annonces->parCategorie($id, NB_PAR_PAGE, ($page - 1) * NB_PAR_PAGE),
                'page'        => $page,
                'nb_pages'    => $nb_pages,
            ];
        }

        $this->afficher('public/categorie_David', $donnees,
            $donnees['categorie'] !== null ? $donnees['categorie']['nom'] : 'Catégories');
    }

    // Recherche : formulaire en GET (mot, prix maximum facultatif, catégorie facultative)
    public function recherche(): void
    {
        $categories = new CategorieRepository($this->pdo);

        $valeurs = [
            'mot'       => trim((string) ($_GET['mot'] ?? '')),
            'prix_max'  => trim((string) ($_GET['prix_max'] ?? '')),
            'categorie' => (string) ($_GET['categorie'] ?? ''),
        ];
        $donnees = ['categories' => $categories->toutes(), 'valeurs' => $valeurs, 'erreurs' => [], 'annonces' => null];

        // Une recherche est lancée dès qu'un des champs est présent dans l'adresse
        if (isset($_GET['mot']) || isset($_GET['prix_max']) || isset($_GET['categorie'])) {
            $v = new Validateur();

            $prix_max = null;
            if ($valeurs['prix_max'] !== '') {
                $prix_max = $v->nombrePositif($valeurs['prix_max'], PHP_FLOAT_MAX, 'Le prix maximum doit être un nombre positif.');
            }

            $id_categorie = null;
            if ($valeurs['categorie'] !== '') {
                $id_categorie = $this->lireId($_GET, 'categorie');
                $v->si($id_categorie === null || $categories->trouver($id_categorie) === null,
                    "Cette catégorie n'existe pas.");
            }

            if ($v->estValide()) {
                $annonces = new AnnonceRepository($this->pdo);
                $nb_resultats = $annonces->compterRecherche($valeurs['mot'], $prix_max, $id_categorie);
                $page = $this->lirePage();
                $nb_pages = $this->nombreDePages($nb_resultats);
                if ($page > $nb_pages) {
                    $this->introuvable();
                }
                $donnees['annonces'] = $annonces->rechercher($valeurs['mot'], $prix_max, $id_categorie,
                    NB_PAR_PAGE, ($page - 1) * NB_PAR_PAGE);
                $donnees += ['nb_resultats' => $nb_resultats, 'page' => $page, 'nb_pages' => $nb_pages];
            }
            $donnees['erreurs'] = $v->erreurs();
        }

        $this->afficher('public/recherche_David', $donnees, 'Recherche');
    }

    /*
     * Page d'une annonce.
     * Une annonce qui n'est pas en ligne n'est visible que par son auteur et les administrateurs.
     * Le téléphone du vendeur n'est affiché qu'aux utilisateurs connectés (dans la vue).
     */
    public function annonce(): void
    {
        $id = $this->lireId($_GET);
        $annonce = $id !== null ? (new AnnonceRepository($this->pdo))->trouver($id) : null;
        if ($annonce === null) {
            $this->introuvable();
        }

        $auteur = $this->auth->estAuteur($annonce);
        if ($annonce['statut'] !== 'en_ligne' && !$auteur && !$this->auth->estAdmin()) {
            $this->interdit();
        }

        $favori = $this->auth->estConnecte() && !$auteur
            && (new FavoriRepository($this->pdo))->existe($this->auth->id(), $id);

        $this->afficher('public/annonce_David', [
            'annonce' => $annonce,
            'photos'  => (new PhotoRepository($this->pdo))->deAnnonce($id),
            'auteur'  => $auteur,
            'favori'  => $favori,
            // Après la connexion, l'utilisateur revient sur cette annonce
            'lien_connexion' => url('connexion', ['retour' => url('annonce', ['id' => $id])]),
        ], $annonce['titre']);
    }
}
