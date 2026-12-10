<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Classe Validateur : contrôle les champs d'un formulaire et rassemble les messages d'erreur.
 *
 *     $v = new Validateur();
 *     $v->texte($titre, 100, 'Le titre est obligatoire (100 caractères maximum).')
 *       ->email($email, "L'adresse email n'est pas valide.");
 *     if ($v->estValide()) { ... } else { $erreurs = $v->erreurs(); }
 */

class Validateur
{
    private array $erreurs = [];

    // Texte obligatoire, de $max caractères au plus
    public function texte(string $valeur, int $max, string $message): self
    {
        return $this->si($valeur === '' || mb_strlen($valeur) > $max, $message);
    }

    // Texte obligatoire, sans longueur maximale
    public function obligatoire(string $valeur, string $message): self
    {
        return $this->si($valeur === '', $message);
    }

    public function email(string $valeur, string $message): self
    {
        return $this->si(!filter_var($valeur, FILTER_VALIDATE_EMAIL) || mb_strlen($valeur) > 255, $message);
    }

    // Téléphone facultatif : vide, ou chiffres, espaces, points et +
    public function telephone(string $valeur, string $message): self
    {
        return $this->si($valeur !== '' && !preg_match('/^[0-9 +.]{6,20}$/', $valeur), $message);
    }

    // Nouveau mot de passe : 8 caractères minimum, saisi deux fois à l'identique
    public function motDePasse(string $mdp, string $confirmation): self
    {
        $this->si(mb_strlen($mdp) < 8, 'Le mot de passe doit contenir au moins 8 caractères.');
        return $this->si($mdp !== $confirmation, 'Les deux mots de passe ne sont pas identiques.');
    }

    /*
     * Nombre positif ou nul (virgule acceptée), au plus $max.
     * Renvoie le nombre, ou null s'il n'est pas valide (l'erreur est alors enregistrée).
     */
    public function nombrePositif(string $valeur, float $max, string $message): ?float
    {
        $nombre = filter_var(str_replace(',', '.', $valeur), FILTER_VALIDATE_FLOAT);
        if ($valeur === '' || $nombre === false || $nombre < 0 || $nombre > $max) {
            $this->ajouter($message);
            return null;
        }
        return $nombre;
    }

    // Valeur obligatoirement choisie dans une liste
    public function choix(?string $valeur, array $permis, string $message): self
    {
        return $this->si(!in_array($valeur, $permis, true), $message);
    }

    // Ajoute le message si la condition est vraie (règle propre à un formulaire)
    public function si(bool $condition, string $message): self
    {
        if ($condition) {
            $this->ajouter($message);
        }
        return $this;
    }

    public function ajouter(string $message): self
    {
        $this->erreurs[] = $message;
        return $this;
    }

    public function estValide(): bool
    {
        return empty($this->erreurs);
    }

    public function erreurs(): array
    {
        return $this->erreurs;
    }
}
