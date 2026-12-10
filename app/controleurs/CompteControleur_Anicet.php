<?php
// Fait par : Anicet (compte et droits)
/*
 * Contrôleur du compte : inscription, connexion, déconnexion, mon compte.
 * Responsable : Anicet
 */

class CompteControleur extends Controleur
{
    private UtilisateurRepository $utilisateurs;

    public function __construct(PDO $pdo, Authentification $auth)
    {
        parent::__construct($pdo, $auth);
        $this->utilisateurs = new UtilisateurRepository($pdo);
    }

    public function inscription(): void
    {
        $this->auth->exigerVisiteur();

        $valeurs = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''];
        $erreurs = [];

        if ($this->estPost()) {
            $valeurs = $this->lireInfos($_POST);
            $v = $this->validerInfos($valeurs);
            $v->motDePasse($_POST['mot_de_passe'] ?? '', $_POST['confirmation'] ?? '');

            if ($v->estValide()) {
                $telephone = $valeurs['telephone'] !== '' ? $valeurs['telephone'] : null;
                $id = $this->utilisateurs->creer($valeurs['nom'], $valeurs['prenom'], $valeurs['email'],
                    $telephone, $_POST['mot_de_passe']);

                if ($id !== null) {
                    $this->auth->connecter($this->utilisateurs->trouverParId($id));
                    Flash::ajouter('succes', 'Votre compte est créé. Bienvenue sur Campus Troc !');
                    rediriger();
                }
                $v->ajouter('Cette adresse email est déjà utilisée.');
            }
            $erreurs = $v->erreurs();
        }

        $this->afficher('compte/inscription_Anicet', ['valeurs' => $valeurs, 'erreurs' => $erreurs], 'Inscription');
    }

    public function connexion(): void
    {
        $this->auth->exigerVisiteur();

        // Lien « Connectez-vous » d'une page : index.php?route=connexion&retour=/campus-troc/index.php?route=annonce...
        if (isset($_GET['retour']) && is_string($_GET['retour'])) {
            $this->auth->memoriserRetour($_GET['retour']);
        }

        $email = '';
        $erreurs = [];

        if ($this->estPost()) {
            $email = trim((string) ($_POST['email'] ?? ''));
            $mdp = (string) ($_POST['mot_de_passe'] ?? '');
            $utilisateur = $email !== '' ? $this->utilisateurs->trouverParEmail($email) : null;

            // Même message que l'email ou le mot de passe soit faux
            if ($utilisateur === null || !password_verify($mdp, $utilisateur['mot_de_passe'])) {
                $erreurs[] = 'Email ou mot de passe incorrect.';
            } else {
                $this->auth->connecter($utilisateur);   // garde la page retenue dans la session
                Flash::ajouter('succes', 'Vous êtes connecté(e). Bienvenue sur Campus Troc !');
                $this->auth->redirigerApresConnexion();
            }
        }

        $this->afficher('compte/connexion_Anicet', ['email' => $email, 'erreurs' => $erreurs], 'Connexion');
    }

    // Uniquement par le bouton du menu (POST + jeton CSRF) : un simple lien ne déconnecte pas
    public function deconnexion(): void
    {
        if (!$this->estPost()) {
            rediriger();
        }
        $this->auth->deconnecter();
        Flash::ajouter('succes', 'Vous êtes déconnecté(e). À bientôt sur Campus Troc !');
        rediriger();
    }

    /*
     * Mon compte : trois formulaires sur la même page, distingués par le champ caché « action » :
     * infos, mot_de_passe, supprimer.
     */
    public function compte(): void
    {
        $this->auth->exigerConnexion();

        $id = $this->auth->id();
        $utilisateur = $this->utilisateurs->trouverParId($id);

        // Compte supprimé entre-temps : on ferme la session
        if ($utilisateur === null) {
            $this->auth->deconnecter();
            rediriger('connexion');
        }

        $valeurs = $this->lireInfos($utilisateur);
        $erreurs = ['infos' => [], 'mot_de_passe' => [], 'supprimer' => []];

        if ($this->estPost()) {
            $action = $_POST['action'] ?? '';

            if ($action === 'infos') {
                $valeurs = $this->lireInfos($_POST);
                $v = $this->validerInfos($valeurs, $id);
                if ($v->estValide()) {
                    $telephone = $valeurs['telephone'] !== '' ? $valeurs['telephone'] : null;
                    if ($this->utilisateurs->modifier($id, $valeurs['nom'], $valeurs['prenom'], $valeurs['email'], $telephone)) {
                        $this->auth->rafraichirPrenom($valeurs['prenom']);
                        Flash::ajouter('succes', 'Vos informations ont été mises à jour.');
                        rediriger('compte');
                    }
                    $v->ajouter('Cette adresse email est déjà utilisée.');
                }
                $erreurs['infos'] = $v->erreurs();
            } elseif ($action === 'mot_de_passe') {
                $nouveau = (string) ($_POST['nouveau'] ?? '');
                $v = (new Validateur())
                    ->si(!password_verify((string) ($_POST['ancien'] ?? ''), $utilisateur['mot_de_passe']),
                        "L'ancien mot de passe est incorrect.")
                    ->motDePasse($nouveau, (string) ($_POST['confirmation'] ?? ''));
                if ($v->estValide()) {
                    $this->utilisateurs->modifierMotDePasse($id, $nouveau);
                    Flash::ajouter('succes', 'Votre mot de passe a été modifié.');
                    rediriger('compte');
                }
                $erreurs['mot_de_passe'] = $v->erreurs();
            } elseif ($action === 'supprimer') {
                if (!password_verify((string) ($_POST['mot_de_passe'] ?? ''), $utilisateur['mot_de_passe'])) {
                    $erreurs['supprimer'][] = 'Mot de passe incorrect : le compte n\'a pas été supprimé.';
                } else {
                    // Les photos envoyées pour ses annonces sont effacées du disque après la suppression
                    $chemins = (new PhotoRepository($this->pdo))->cheminsDeUtilisateur($id);
                    $this->utilisateurs->supprimer($id);
                    array_map([EnvoiPhotos::class, 'supprimerFichier'], $chemins);
                    $this->auth->deconnecter();
                    Flash::ajouter('succes', 'Votre compte et vos annonces ont été supprimés.');
                    rediriger();
                }
            }
        }

        $this->afficher('compte/compte_Anicet', ['valeurs' => $valeurs, 'erreurs' => $erreurs], 'Mon compte');
    }

    /* ---------- Formulaire d'informations (inscription et mon compte) ---------- */

    private function lireInfos(array $source): array
    {
        return [
            'nom'       => trim((string) ($source['nom'] ?? '')),
            'prenom'    => trim((string) ($source['prenom'] ?? '')),
            'email'     => trim((string) ($source['email'] ?? '')),
            'telephone' => trim((string) ($source['telephone'] ?? '')),
        ];
    }

    // Contrôle nom, prénom, email (et qu'il est libre), téléphone
    private function validerInfos(array $infos, ?int $sauf_id = null): Validateur
    {
        $v = (new Validateur())
            ->texte($infos['nom'], 50, 'Le nom est obligatoire (50 caractères maximum).')
            ->texte($infos['prenom'], 50, 'Le prénom est obligatoire (50 caractères maximum).');

        $nb_erreurs = count($v->erreurs());
        $v->email($infos['email'], "L'adresse email n'est pas valide.");
        if (count($v->erreurs()) === $nb_erreurs) {
            // Email bien écrit : on vérifie qu'aucun autre compte ne l'utilise
            $v->si($this->utilisateurs->emailDejaUtilise($infos['email'], $sauf_id), 'Cette adresse email est déjà utilisée.');
        }
        return $v->telephone($infos['telephone'], "Le numéro de téléphone n'est pas valide.");
    }
}
