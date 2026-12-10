<?php
// Fait par : David (lecture des photos) et Taveesha (photos envoyées par l'auteur)
/*
 * Modèle : toutes les requêtes de la table photo.
 *   - lecture pour la page d'une annonce : David ;
 *   - ajout, suppression et ordre des photos par l'auteur : Taveesha.
 *
 * Rappel des contraintes de la table : ordre entre 1 et 5, unique par annonce
 * (UNIQUE id_annonce + ordre). Pour respecter ces contraintes :
 *   - pour échanger deux photos, on échange leurs chemins (l'ordre ne bouge pas) ;
 *   - après une suppression, on décale les photos suivantes une par une vers le haut.
 * Les méthodes d'écriture sont appelées dans une transaction ouverte par le contrôleur.
 */

class PhotoRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /* =====================================================================
     * Partie David : lecture
     * ===================================================================== */

    // Les photos d'une annonce dans l'ordre d'affichage
    public function deAnnonce(int $id_annonce): array
    {
        $stmt = $this->pdo->prepare('SELECT id_photo, chemin, ordre FROM photo WHERE id_annonce = :id ORDER BY ordre');
        $stmt->execute(['id' => $id_annonce]);
        return $stmt->fetchAll();
    }

    /* =====================================================================
     * Partie Taveesha : photos envoyées par l'auteur
     * ===================================================================== */

    public function compter(int $id_annonce): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM photo WHERE id_annonce = :id');
        $stmt->execute(['id' => $id_annonce]);
        return (int) $stmt->fetchColumn();
    }

    // Une photo, avec l'annonce à laquelle elle appartient (pour vérifier l'auteur)
    public function trouver(int $id_photo): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id_photo, chemin, ordre, id_annonce FROM photo WHERE id_photo = :id');
        $stmt->execute(['id' => $id_photo]);
        return $stmt->fetch() ?: null;
    }

    // Ajoute une photo à la fin de la liste (ordre = dernier + 1)
    public function ajouter(int $id_annonce, string $chemin): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO photo (chemin, ordre, id_annonce)
                                     SELECT :chemin, COALESCE(MAX(ordre), 0) + 1, :id_annonce
                                     FROM photo WHERE id_annonce = :id_annonce2');
        $stmt->execute(['chemin' => $chemin, 'id_annonce' => $id_annonce, 'id_annonce2' => $id_annonce]);
    }

    // Supprime la photo puis remonte d'un rang les photos qui la suivaient
    public function supprimer(array $photo): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM photo WHERE id_photo = :id');
        $stmt->execute(['id' => $photo['id_photo']]);

        $suivantes = $this->pdo->prepare('SELECT id_photo, ordre FROM photo
                                          WHERE id_annonce = :a AND ordre > :ordre ORDER BY ordre');
        $suivantes->execute(['a' => $photo['id_annonce'], 'ordre' => $photo['ordre']]);
        $decaler = $this->pdo->prepare('UPDATE photo SET ordre = ordre - 1 WHERE id_photo = :id');
        foreach ($suivantes->fetchAll() as $suivante) {
            $decaler->execute(['id' => $suivante['id_photo']]);
        }
    }

    // La photo voisine (ordre - 1 pour monter, ordre + 1 pour descendre), null s'il n'y en a pas
    public function voisine(array $photo, int $decalage): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id_photo, chemin, ordre, id_annonce FROM photo
                                     WHERE id_annonce = :a AND ordre = :ordre');
        $stmt->execute(['a' => $photo['id_annonce'], 'ordre' => (int) $photo['ordre'] + $decalage]);
        return $stmt->fetch() ?: null;
    }

    // Échange la place de deux photos de la même annonce (on échange leurs chemins)
    public function echanger(array $photo_a, array $photo_b): void
    {
        $stmt = $this->pdo->prepare('UPDATE photo SET chemin = :chemin WHERE id_photo = :id');
        $stmt->execute(['chemin' => $photo_b['chemin'], 'id' => $photo_a['id_photo']]);
        $stmt->execute(['chemin' => $photo_a['chemin'], 'id' => $photo_b['id_photo']]);
    }

    // Chemins de toutes les photos des annonces d'un utilisateur (avant la suppression de son compte)
    public function cheminsDeUtilisateur(int $id_utilisateur): array
    {
        $stmt = $this->pdo->prepare('SELECT p.chemin FROM photo p
                                     JOIN annonce a ON p.id_annonce = a.id_annonce
                                     WHERE a.id_utilisateur = :u');
        $stmt->execute(['u' => $id_utilisateur]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
