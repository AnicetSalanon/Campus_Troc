<?php
// Fait par : Anicet (compte et droits)
/*
 * Classe Authentification : la session de l'utilisateur et le contrôle des droits.
 * Responsable : Anicet
 *
 * À la connexion, la session contient :
 *     $_SESSION['utilisateur'] = ['id' => ..., 'prenom' => ..., 'role' => 'membre' | 'admin'];
 *
 * Dans un contrôleur, en haut d'une méthode protégée :
 *     $this->auth->exigerConnexion();   // pages des utilisateurs connectés
 *     $this->auth->exigerAdmin();       // pages d'administration
 */

class Authentification
{
    /* ---------- Lecture de la session ---------- */

    public function utilisateur(): ?array
    {
        return $_SESSION['utilisateur'] ?? null;
    }

    public function estConnecte(): bool
    {
        return isset($_SESSION['utilisateur']['id']);
    }

    public function estAdmin(): bool
    {
        return $this->estConnecte() && ($_SESSION['utilisateur']['role'] ?? '') === 'admin';
    }

    public function id(): ?int
    {
        return $this->estConnecte() ? (int) $_SESSION['utilisateur']['id'] : null;
    }

    // Vrai si l'utilisateur connecté est l'auteur de l'annonce
    public function estAuteur(array $annonce): bool
    {
        return $this->estConnecte() && (int) $annonce['id_utilisateur'] === $this->id();
    }

    /* ---------- Connexion et déconnexion ---------- */

    // Enregistre l'utilisateur dans la session après une connexion réussie
    public function connecter(array $utilisateur): void
    {
        // Nouvel identifiant de session à la connexion (contre la fixation de session)
        session_regenerate_id(true);

        $_SESSION['utilisateur'] = [
            'id'     => (int) $utilisateur['id_utilisateur'],
            'prenom' => $utilisateur['prenom'],
            'role'   => $utilisateur['role'],
        ];
    }

    // Vide la session puis en ouvre une nouvelle (pour pouvoir afficher un message flash)
    public function deconnecter(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }

        session_destroy();
        session_start();
        session_regenerate_id(true);
    }

    // Met à jour le prénom affiché dans le menu après une modification du compte
    public function rafraichirPrenom(string $prenom): void
    {
        if ($this->estConnecte()) {
            $_SESSION['utilisateur']['prenom'] = $prenom;
        }
    }

    /* ---------- Contrôle des droits ---------- */

    // Page réservée aux utilisateurs connectés : sinon, renvoi vers la connexion
    public function exigerConnexion(): void
    {
        if (!$this->estConnecte()) {
            // On retient la page demandée pour y revenir après la connexion
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $this->memoriserRetour($_SERVER['REQUEST_URI'] ?? null);
            }
            Flash::ajouter('erreur', 'Vous devez être connecté pour accéder à cette page.');
            rediriger('connexion');
        }
    }

    // Page réservée aux administrateurs : sinon, page 403
    public function exigerAdmin(): void
    {
        $this->exigerConnexion();
        if (!$this->estAdmin()) {
            throw new AccesInterdit();
        }
    }

    // Page réservée aux visiteurs (inscription, connexion) : un connecté repart à l'accueil
    public function exigerVisiteur(): void
    {
        if ($this->estConnecte()) {
            rediriger();
        }
    }

    /* ---------- Retour après la connexion ---------- */

    // Retient une page du site où revenir après la connexion
    public function memoriserRetour(?string $adresse): void
    {
        if (adresse_du_site($adresse)) {
            $_SESSION['retour'] = $adresse;
        }
    }

    // Après la connexion : page retenue, sinon l'accueil
    public function redirigerApresConnexion(): void
    {
        $retour = $_SESSION['retour'] ?? null;
        unset($_SESSION['retour']);
        if (adresse_du_site($retour)) {
            rediriger_adresse($retour);
        }
        rediriger();
    }
}
