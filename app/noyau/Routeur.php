<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Routeur : associe le nom de la route (index.php?route=...) à un contrôleur et à une méthode.
 * Une route inconnue donne une page 404.
 */

class Routeur
{
    /** @param array<string, array{0: class-string, 1: string}> $routes */
    public function __construct(private array $routes)
    {
    }

    public function executer(string $route, PDO $pdo, Authentification $auth): void
    {
        if (!isset($this->routes[$route])) {
            throw new PageIntrouvable();
        }
        [$classe, $methode] = $this->routes[$route];
        $controleur = new $classe($pdo, $auth);
        $controleur->$methode();
    }
}
