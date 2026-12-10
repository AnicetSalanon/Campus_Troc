<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Messages flash : un message enregistré dans la session avant une redirection,
 * affiché une seule fois par le gabarit sur la page suivante.
 *     Flash::ajouter('succes', 'Votre annonce est publiée.');
 */

class Flash
{
    // $type : 'succes' ou 'erreur'
    public static function ajouter(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    // Renvoie les messages en attente et les efface (appelée par le gabarit)
    public static function lire(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $messages;
    }
}
