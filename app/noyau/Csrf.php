<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Protection CSRF : chaque formulaire POST contient un jeton secret propre à la session.
 * Dans une vue :        <?= Csrf::champ() ?>
 * Dans un contrôleur :  $this->estPost() vérifie le jeton.
 */

class Csrf
{
    public static function jeton(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    // Champ caché à placer dans chaque formulaire en POST
    public static function champ(): string
    {
        return '<input type="hidden" name="csrf" value="' . e(self::jeton()) . '">';
    }

    public static function valide(mixed $jeton): bool
    {
        return is_string($jeton) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $jeton);
    }
}
