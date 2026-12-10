<?php
// Fait par : Kylian (favoris et messagerie)
/*
 * Modèle : toutes les requêtes de la table favori.
 * Responsable : Kylian
 */

class FavoriRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function existe(int $id_utilisateur, int $id_annonce): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM favori WHERE id_utilisateur = :u AND id_annonce = :a');
        $stmt->execute(['u' => $id_utilisateur, 'a' => $id_annonce]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // Renvoie false si l'annonce était déjà en favori (clé primaire id_utilisateur + id_annonce)
    public function ajouter(int $id_utilisateur, int $id_annonce): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO favori (id_utilisateur, id_annonce) VALUES (:u, :a)');
        try {
            $stmt->execute(['u' => $id_utilisateur, 'a' => $id_annonce]);
        } catch (PDOException $e) {
            if (BaseDeDonnees::estDoublon($e)) {
                return false;
            }
            throw $e;
        }
        return true;
    }

    public function retirer(int $id_utilisateur, int $id_annonce): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM favori WHERE id_utilisateur = :u AND id_annonce = :a');
        $stmt->execute(['u' => $id_utilisateur, 'a' => $id_annonce]);
    }

    // Mes favoris : du plus récemment ajouté au plus ancien, avec le statut actuel
    public function deUtilisateur(int $id_utilisateur): array
    {
        $stmt = $this->pdo->prepare('SELECT a.id_annonce, a.titre, a.prix, a.ville, a.statut, a.date_publication,
                                            c.nom AS nom_categorie, p.chemin AS photo_principale, f.date_ajout
                                     FROM favori f
                                     JOIN annonce a ON f.id_annonce = a.id_annonce
                                     JOIN categorie c ON a.id_categorie = c.id_categorie
                                     LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
                                     WHERE f.id_utilisateur = :u
                                     ORDER BY f.date_ajout DESC');
        $stmt->execute(['u' => $id_utilisateur]);
        return $stmt->fetchAll();
    }
}
