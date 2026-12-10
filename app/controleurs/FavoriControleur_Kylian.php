<?php
// Fait par : Kylian (favoris et messagerie)
/*
 * Contrôleur des favoris : la page « Mes favoris » et l'ajout / retrait d'un favori.
 * Responsable : Kylian
 */

class FavoriControleur extends Controleur
{
    // Mes favoris : du plus récemment ajouté au plus ancien, avec le statut actuel de chaque annonce
    public function liste(): void
    {
        $this->auth->exigerConnexion();

        $this->afficher('favoris/favoris_Kylian', [
            'favoris' => (new FavoriRepository($this->pdo))->deUtilisateur($this->auth->id()),
        ], 'Mes favoris');
    }

    // Traitement seul : POST depuis la page d'une annonce ou « Mes favoris », puis retour sur cette page
    public function basculer(): void
    {
        $this->auth->exigerConnexion();
        if (!$this->estPost()) {
            rediriger('favoris');
        }

        $id = $this->lireId($_POST, 'id_annonce');
        $annonce = $id !== null ? (new AnnonceRepository($this->pdo))->trouver($id) : null;
        if ($annonce === null) {
            $this->introuvable();
        }

        $favoris = new FavoriRepository($this->pdo);
        $moi = $this->auth->id();
        $action = $_POST['action'] ?? '';

        if ($action === 'retirer') {
            $favoris->retirer($moi, $id);
            Flash::ajouter('succes', 'L\'annonce a été retirée de vos favoris.');
        } elseif ($this->auth->estAuteur($annonce)) {
            Flash::ajouter('erreur', 'Vous ne pouvez pas mettre votre propre annonce en favori.');
        } elseif ($annonce['statut'] !== 'en_ligne') {
            Flash::ajouter('erreur', 'Cette annonce n\'est plus en ligne.');
        } elseif ($favoris->ajouter($moi, $id)) {
            Flash::ajouter('succes', 'L\'annonce a été ajoutée à vos favoris.');
        } else {
            Flash::ajouter('erreur', 'Cette annonce est déjà dans vos favoris.');
        }

        if (($_POST['retour'] ?? '') === 'favoris') {
            rediriger('favoris');
        }
        rediriger('annonce', ['id' => $id]);
    }
}
