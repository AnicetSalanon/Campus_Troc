<?php
// Fait par : Taveesha (annonces)
/*
 * Contrôleur des annonces de l'utilisateur : publier, mes annonces, modifier, changer le statut,
 * gérer les photos (ajout, ordre, suppression).
 * Personne d'autre que l'auteur ne peut modifier une annonce ou changer son statut.
 * Responsable : Taveesha
 */

class AnnonceControleur extends Controleur
{
    private AnnonceRepository $annonces;
    private CategorieRepository $categories;

    public function __construct(PDO $pdo, Authentification $auth)
    {
        parent::__construct($pdo, $auth);
        $this->annonces = new AnnonceRepository($pdo);
        $this->categories = new CategorieRepository($pdo);
    }

    public function publier(): void
    {
        $this->auth->exigerConnexion();

        $valeurs = $this->lireFormulaire([]);
        $erreurs = [];

        if ($this->estPost()) {
            $valeurs = $this->lireFormulaire($_POST);
            [$erreurs, $donnees] = $this->valider($valeurs);

            // Photos facultatives envoyées avec le formulaire (5 au plus)
            $envoi = new EnvoiPhotos($_FILES['photos'] ?? null);
            $v = new Validateur();
            $envoi->valider($v, PHOTOS_MAX);
            $erreurs = array_merge($erreurs, $v->erreurs());
            if (!empty($erreurs) && !$envoi->estVide()) {
                $erreurs[] = 'Pour votre sécurité, le navigateur ne garde pas les photos : choisissez-les à nouveau.';
            }

            if (empty($erreurs)) {
                // L'annonce et ses photos sont enregistrées ensemble (plusieurs tables : transaction)
                $chemins = [];
                $this->pdo->beginTransaction();
                try {
                    $id = $this->annonces->creer($donnees, $this->auth->id());
                    $chemins = $this->enregistrerPhotos($envoi, $id);
                    $this->pdo->commit();
                } catch (Throwable $e) {
                    $this->pdo->rollBack();
                    array_map([EnvoiPhotos::class, 'supprimerFichier'], $chemins);
                    throw $e;
                }
                Flash::ajouter('succes', 'Votre annonce est publiée.');
                rediriger('annonce', ['id' => $id]);
            }
        }

        $this->afficher('annonces/publier_Taveesha', [
            'valeurs'    => $valeurs,
            'erreurs'    => $erreurs,
            'categories' => $this->categories->toutes(),
        ], 'Publier une annonce');
    }

    // Mes annonces : tous statuts confondus, avec modification et changement de statut
    public function mesAnnonces(): void
    {
        $this->auth->exigerConnexion();

        $this->afficher('annonces/mes_annonces_Taveesha', [
            'annonces' => $this->annonces->deUtilisateur($this->auth->id()),
        ], 'Mes annonces');
    }

    public function modifier(): void
    {
        $this->auth->exigerConnexion();
        $id = $this->lireId($_GET);
        $annonce = $this->annonceDeLAuteur($id);

        $prix = (float) $annonce['prix'];
        $valeurs = $this->lireFormulaire([
            'titre'        => $annonce['titre'],
            'description'  => $annonce['description'],
            'prix'         => $prix == floor($prix) ? (string) (int) $prix : (string) $annonce['prix'],
            'etat'         => $annonce['etat'] ?? '',
            'ville'        => $annonce['ville'],
            'id_categorie' => $annonce['id_categorie'],
        ]);
        $erreurs = [];

        if ($this->estPost()) {
            $valeurs = $this->lireFormulaire($_POST);
            [$erreurs, $donnees] = $this->valider($valeurs);

            if (empty($erreurs)) {
                $this->annonces->modifier($id, $donnees, $this->auth->id());
                Flash::ajouter('succes', 'Votre annonce a été modifiée.');
                rediriger('annonce', ['id' => $id]);
            }
        }

        $this->afficher('annonces/modifier_Taveesha', [
            'annonce'    => $annonce,
            'nb_photos'  => (new PhotoRepository($this->pdo))->compter($id),
            'valeurs'    => $valeurs,
            'erreurs'    => $erreurs,
            'categories' => $this->categories->toutes(),
        ], 'Modifier une annonce');
    }

    // Traitement seul (pas de vue) : POST depuis « Mes annonces », puis redirection
    public function changerStatut(): void
    {
        $this->auth->exigerConnexion();
        if (!$this->estPost()) {
            rediriger('mes-annonces');
        }

        $id = $this->lireId($_POST, 'id_annonce');
        $annonce = $this->annonceDeLAuteur($id);

        $statut = $_POST['statut'] ?? '';
        if (!in_array($statut, AnnonceRepository::STATUTS, true)) {
            Flash::ajouter('erreur', 'Ce statut n\'existe pas.');
        } elseif ($statut === $annonce['statut']) {
            Flash::ajouter('succes', 'Le statut était déjà « ' . libelle_statut($statut) . ' ».');
        } else {
            $this->annonces->changerStatut($id, $statut, $this->auth->id());
            Flash::ajouter('succes', '« ' . $annonce['titre'] . ' » est maintenant : ' . libelle_statut($statut) . '.');
        }
        rediriger('mes-annonces');
    }

    /*
     * Gérer les photos d'une annonce : ajouter (5 au plus), changer l'ordre, supprimer.
     * index.php?route=photos-annonce&id=ID   Seul l'auteur y a accès.
     * Trois formulaires POST distingués par le champ caché « action » : ajouter, deplacer, supprimer.
     */
    public function photos(): void
    {
        $this->auth->exigerConnexion();
        $id = $this->lireId($_GET);
        $annonce = $this->annonceDeLAuteur($id);
        $photos = new PhotoRepository($this->pdo);
        $erreurs = [];

        if ($this->estPost()) {
            $action = $_POST['action'] ?? '';

            if ($action === 'ajouter') {
                $envoi = new EnvoiPhotos($_FILES['photos'] ?? null);
                $v = new Validateur();
                $v->si($envoi->estVide(), 'Choisissez au moins une photo.');
                $envoi->valider($v, PHOTOS_MAX - $photos->compter($id));
                if ($v->estValide()) {
                    $chemins = [];
                    $this->pdo->beginTransaction();
                    try {
                        $chemins = $this->enregistrerPhotos($envoi, $id);
                        $this->pdo->commit();
                    } catch (Throwable $e) {
                        $this->pdo->rollBack();
                        array_map([EnvoiPhotos::class, 'supprimerFichier'], $chemins);
                        throw $e;
                    }
                    $nb = count($chemins);
                    Flash::ajouter('succes', $nb > 1 ? $nb . ' photos ont été ajoutées.' : 'La photo a été ajoutée.');
                    rediriger('photos-annonce', ['id' => $id]);
                }
                $erreurs = $v->erreurs();
            } else {
                // Déplacer ou supprimer : la photo doit appartenir à cette annonce
                $id_photo = $this->lireId($_POST, 'id_photo');
                $photo = $id_photo !== null ? $photos->trouver($id_photo) : null;
                if ($photo === null || (int) $photo['id_annonce'] !== $id) {
                    $this->introuvable();
                }

                if ($action === 'supprimer') {
                    $this->pdo->beginTransaction();
                    try {
                        $photos->supprimer($photo);
                        $this->pdo->commit();
                    } catch (Throwable $e) {
                        $this->pdo->rollBack();
                        throw $e;
                    }
                    EnvoiPhotos::supprimerFichier($photo['chemin']);
                    Flash::ajouter('succes', 'La photo a été supprimée.');
                } elseif ($action === 'deplacer') {
                    $voisine = $photos->voisine($photo, ($_POST['sens'] ?? '') === 'monter' ? -1 : 1);
                    if ($voisine !== null) {
                        $this->pdo->beginTransaction();
                        try {
                            $photos->echanger($photo, $voisine);
                            $this->pdo->commit();
                        } catch (Throwable $e) {
                            $this->pdo->rollBack();
                            throw $e;
                        }
                        Flash::ajouter('succes', 'L\'ordre des photos a été modifié.');
                    }
                }
                rediriger('photos-annonce', ['id' => $id]);
            }
        }

        $this->afficher('annonces/photos_Taveesha', [
            'annonce' => $annonce,
            'photos'  => $photos->deAnnonce($id),
            'erreurs' => $erreurs,
        ], 'Photos de l\'annonce');
    }

    /* ---------- Outils du contrôleur ---------- */

    // Enregistre les fichiers envoyés et ajoute leurs lignes dans la table photo ; renvoie les chemins
    private function enregistrerPhotos(EnvoiPhotos $envoi, int $id_annonce): array
    {
        $photos = new PhotoRepository($this->pdo);
        $chemins = [];
        foreach ($envoi->fichiers() as $fichier) {
            $chemin = $envoi->enregistrer($fichier, $id_annonce);
            $chemins[] = $chemin;
            $photos->ajouter($id_annonce, $chemin);
        }
        return $chemins;
    }

    // L'annonce si elle existe (sinon 404) et si l'utilisateur en est l'auteur (sinon 403)
    private function annonceDeLAuteur(?int $id): array
    {
        $annonce = $id !== null ? $this->annonces->pourModification($id) : null;
        if ($annonce === null) {
            $this->introuvable();
        }
        if (!$this->auth->estAuteur($annonce)) {
            $this->interdit();
        }
        return $annonce;
    }

    // Valeurs du formulaire telles que saisies (pour les réafficher)
    private function lireFormulaire(array $source): array
    {
        return [
            'titre'        => trim((string) ($source['titre'] ?? '')),
            'description'  => trim((string) ($source['description'] ?? '')),
            'prix'         => trim((string) ($source['prix'] ?? '')),
            'etat'         => (string) ($source['etat'] ?? ''),
            'ville'        => trim((string) ($source['ville'] ?? '')),
            'id_categorie' => (string) ($source['id_categorie'] ?? ''),
        ];
    }

    /*
     * Contrôle les valeurs saisies.
     * Renvoie [liste des erreurs, données prêtes pour la base].
     */
    private function valider(array $valeurs): array
    {
        $v = (new Validateur())
            ->texte($valeurs['titre'], 100, 'Le titre est obligatoire (100 caractères maximum).')
            ->obligatoire($valeurs['description'], 'La description est obligatoire.');
        $prix = $v->nombrePositif($valeurs['prix'], 999999.99, 'Le prix doit être un nombre positif ou nul (0 pour un don).');
        $v->texte($valeurs['ville'], 50, 'La ville est obligatoire (50 caractères maximum).');

        $id_categorie = filter_var($valeurs['id_categorie'], FILTER_VALIDATE_INT);
        $categorie = $id_categorie !== false ? $this->categories->trouver($id_categorie) : null;

        // L'état est obligatoire pour un objet, interdit pour un logement ou un service
        $etat = $valeurs['etat'] !== '' ? $valeurs['etat'] : null;
        if ($categorie === null) {
            $v->ajouter('Choisissez une catégorie existante.');
        } elseif (CategorieRepository::sansEtat($categorie)) {
            $v->si($etat !== null, "Un logement ou un service n'a pas d'état : choisissez « Sans objet ».");
        } else {
            $v->choix($etat, AnnonceRepository::ETATS, "Indiquez l'état de l'objet.");
        }

        $donnees = [
            'titre'        => $valeurs['titre'],
            'description'  => $valeurs['description'],
            'prix'         => $prix === null ? 0 : round($prix, 2),
            'etat'         => $etat,
            'ville'        => $valeurs['ville'],
            'id_categorie' => $id_categorie === false ? 0 : $id_categorie,
        ];
        return [$v->erreurs(), $donnees];
    }
}
