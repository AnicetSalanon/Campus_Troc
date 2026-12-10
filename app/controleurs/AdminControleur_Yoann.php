<?php
// Fait par : Yoann (administration)
/*
 * Contrôleur de l'administration : tableau de bord, catégories, retrait d'une annonce.
 * Toutes les méthodes sont réservées aux administrateurs (sinon 403).
 * Responsable : Yoann
 */

class AdminControleur extends Controleur
{
    public function tableauDeBord(): void
    {
        $this->auth->exigerAdmin();

        $statistiques = new StatistiqueRepository($this->pdo);

        // Prix moyen indexé par catégorie pour l'afficher dans le même tableau
        $prix_moyens = [];
        foreach ($statistiques->prixMoyenParCategorie() as $ligne) {
            $prix_moyens[(int) $ligne['id_categorie']] = $ligne['prix_moyen'];
        }

        $this->afficher('admin/tableau_de_bord_Yoann', [
            'chiffres'      => $statistiques->chiffresGeneraux(),
            'par_categorie' => (new CategorieRepository($this->pdo))->avecNombreAnnonces(),
            'prix_moyens'   => $prix_moyens,
            'sans_photo'    => $statistiques->annoncesEnLigneSansPhoto(),
        ], 'Administration');
    }

    // Catégories : ajout, renommage, suppression
    public function categories(): void
    {
        $this->auth->exigerAdmin();

        $categories = new CategorieRepository($this->pdo);
        $nouveau_nom = '';
        $erreurs = [];
        $erreur_ligne = []; // erreurs de renommage, par catégorie
        $noms_saisis = [];  // noms saisis pour le renommage, à réafficher

        if ($this->estPost()) {
            $action = $_POST['action'] ?? '';

            if ($action === 'ajouter') {
                $nouveau_nom = trim((string) ($_POST['nom'] ?? ''));
                $erreurs = $this->validerNom($categories, $nouveau_nom);
                if (empty($erreurs)) {
                    if ($categories->ajouter($nouveau_nom)) {
                        Flash::ajouter('succes', 'La catégorie « ' . $nouveau_nom . ' » a été ajoutée.');
                        rediriger('admin-categories');
                    }
                    $erreurs[] = 'Une catégorie porte déjà ce nom.';
                }
            } else {
                $id = $this->lireId($_POST, 'id_categorie');
                $categorie = $id !== null ? $categories->trouver($id) : null;
                if ($categorie === null) {
                    $this->introuvable();
                }

                if ($action === 'renommer') {
                    $nom = trim((string) ($_POST['nom'] ?? ''));
                    $noms_saisis[$id] = $nom;
                    $erreur_ligne[$id] = $this->validerNom($categories, $nom, $id);
                    if (empty($erreur_ligne[$id])) {
                        if ($categories->renommer($id, $nom)) {
                            Flash::ajouter('succes', '« ' . $categorie['nom'] . ' » s\'appelle maintenant « ' . $nom . ' ».');
                            rediriger('admin-categories');
                        }
                        $erreur_ligne[$id][] = 'Une catégorie porte déjà ce nom.';
                    }
                } elseif ($action === 'supprimer') {
                    if ($categories->supprimer($id)) {
                        Flash::ajouter('succes', 'La catégorie « ' . $categorie['nom'] . ' » a été supprimée.');
                    } else {
                        Flash::ajouter('erreur', 'La catégorie « ' . $categorie['nom'] . ' » contient encore des annonces : elle ne peut pas être supprimée.');
                    }
                    rediriger('admin-categories');
                }
            }
        }

        $this->afficher('admin/categories_Yoann', [
            'categories'   => $categories->avecNombreAnnonces(),
            'nouveau_nom'  => $nouveau_nom,
            'erreurs'      => $erreurs,
            'erreur_ligne' => $erreur_ligne,
            'noms_saisis'  => $noms_saisis,
        ], 'Catégories');
    }

    // Modération : traitement seul, POST depuis la page d'une annonce ou le tableau de bord
    public function retirerAnnonce(): void
    {
        $this->auth->exigerAdmin();
        if (!$this->estPost()) {
            rediriger('admin');
        }

        $annonces = new AnnonceRepository($this->pdo);
        $id = $this->lireId($_POST, 'id_annonce');
        $annonce = $id !== null ? $annonces->trouver($id) : null;
        if ($annonce === null) {
            $this->introuvable();
        }

        if ($annonce['statut'] === 'retiree') {
            Flash::ajouter('erreur', 'Cette annonce est déjà retirée.');
        } else {
            $annonces->retirerParAdmin($id);
            Flash::ajouter('succes', 'L\'annonce « ' . $annonce['titre'] . ' » a été retirée.');
        }

        if (($_POST['retour'] ?? '') === 'admin') {
            rediriger('admin');
        }
        rediriger('annonce', ['id' => $id]);
    }

    // Contrôle le nom saisi ; renvoie la liste des erreurs
    private function validerNom(CategorieRepository $categories, string $nom, ?int $sauf_id = null): array
    {
        $v = (new Validateur())->texte($nom, 50, 'Le nom de la catégorie est obligatoire (50 caractères maximum).');
        if ($v->estValide()) {
            $v->si($categories->nomExiste($nom, $sauf_id), 'Une catégorie porte déjà ce nom.');
        }
        return $v->erreurs();
    }
}
