<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Exception levée quand l'utilisateur n'a pas le droit d'accéder à une page ou à une donnée
 * (annonce d'un autre, administration...). index.php l'attrape et affiche la page 403.
 */

class AccesInterdit extends Exception
{
}
