<?php
// Fait par : Kylian (favoris et messagerie)
/*
 * Contrôleur de la messagerie : la liste des conversations et une conversation.
 * Responsable : Kylian
 */

class MessagerieControleur extends Controleur
{
    // Les conversations de l'utilisateur : annonce, interlocuteur, dernier message, non lus
    public function liste(): void
    {
        $this->auth->exigerConnexion();

        $this->afficher('messagerie/messagerie_Kylian', [
            'conversations' => (new MessageRepository($this->pdo))->conversations($this->auth->id()),
        ], 'Messagerie');
    }

    /*
     * index.php?route=conversation&annonce=ID&avec=ID_INTERLOCUTEUR
     * Une conversation se déroule toujours entre l'auteur de l'annonce et un autre utilisateur.
     * Seuls ces deux utilisateurs peuvent la lire. Les messages reçus passent à « lu » à l'ouverture.
     */
    public function conversation(): void
    {
        $this->auth->exigerConnexion();

        $messages = new MessageRepository($this->pdo);
        $id_annonce = $this->lireId($_GET, 'annonce');
        $id_autre = $this->lireId($_GET, 'avec');
        $moi = $this->auth->id();

        $annonce = $id_annonce !== null ? (new AnnonceRepository($this->pdo))->trouver($id_annonce) : null;
        $prenom_autre = $id_autre !== null ? (new UtilisateurRepository($this->pdo))->prenom($id_autre) : null;
        if ($annonce === null || $prenom_autre === null) {
            $this->introuvable();
        }

        // Contrôle des droits : l'un des deux est l'auteur de l'annonce, l'autre non, et on n'écrit pas à soi-même
        $id_auteur = (int) $annonce['id_utilisateur'];
        if ($id_autre === $moi || ($moi !== $id_auteur && $id_autre !== $id_auteur)) {
            $this->interdit();
        }

        $erreurs = [];
        $contenu = '';

        if ($this->estPost()) {
            $contenu = trim((string) ($_POST['contenu'] ?? ''));
            $v = (new Validateur())
                ->obligatoire($contenu, 'Le message ne peut pas être vide.')
                ->si(mb_strlen($contenu) > 2000, 'Le message ne doit pas dépasser 2000 caractères.');
            // Un acheteur ne démarre pas de conversation sur une annonce qui n'est plus en ligne
            if ($v->estValide() && $moi !== $id_auteur && $annonce['statut'] !== 'en_ligne'
                && empty($messages->conversation($id_annonce, $moi, $id_autre))) {
                $v->ajouter('Cette annonce n\'est plus en ligne : vous ne pouvez pas démarrer de conversation.');
            }

            if ($v->estValide()) {
                $messages->envoyer($contenu, $moi, $id_autre, $id_annonce);
                Flash::ajouter('succes', 'Message envoyé.');
                rediriger('conversation', ['annonce' => $id_annonce, 'avec' => $id_autre]);
            }
            $erreurs = $v->erreurs();
        }

        $liste = $messages->conversation($id_annonce, $moi, $id_autre);

        // L'auteur ne peut pas ouvrir une conversation que l'autre n'a jamais commencée
        if (empty($liste) && $moi === $id_auteur) {
            $this->introuvable();
        }

        // Avant l'affichage, pour que le compteur du menu soit déjà à jour
        $messages->marquerLus($id_annonce, $moi, $id_autre);

        $this->afficher('messagerie/conversation_Kylian', [
            'annonce'      => $annonce,
            'id_annonce'   => $id_annonce,
            'id_autre'     => $id_autre,
            'prenom_autre' => $prenom_autre,
            'moi'          => $moi,
            'messages'     => $liste,
            'erreurs'      => $erreurs,
            'contenu'      => $contenu,
        ], 'Conversation avec ' . $prenom_autre);
    }
}
