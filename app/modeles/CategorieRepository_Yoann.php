<?php
// Fait par : Yoann (administration)
/*
 * Modèle : toutes les requêtes de la table categorie.
 * Responsable : Yoann (aussi utilisé par les pages publiques et le formulaire d'annonce)
 */

class CategorieRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function toutes(): array
    {
        return $this->pdo->query('SELECT id_categorie, nom FROM categorie ORDER BY nom')->fetchAll();
    }

    public function trouver(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id_categorie, nom FROM categorie WHERE id_categorie = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Vrai si une annonce de cette catégorie n'a pas d'état (logement, service)
    public static function sansEtat(array $categorie): bool
    {
        return in_array($categorie['nom'], CATEGORIES_SANS_ETAT, true);
    }

    // Catégories avec leur nombre d'annonces, tous statuts (catégories vides comprises)
    public function avecNombreAnnonces(): array
    {
        return $this->pdo->query('SELECT c.id_categorie, c.nom, COUNT(a.id_annonce) AS nb_annonces
                                  FROM categorie c
                                  LEFT JOIN annonce a ON c.id_categorie = a.id_categorie
                                  GROUP BY c.id_categorie, c.nom
                                  ORDER BY c.nom')->fetchAll();
    }

    public function nomExiste(string $nom, ?int $sauf_id = null): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM categorie WHERE nom = :nom AND id_categorie <> :sauf_id');
        $stmt->execute(['nom' => $nom, 'sauf_id' => $sauf_id ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // Renvoie false si le nom est déjà pris
    public function ajouter(string $nom): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO categorie (nom) VALUES (:nom)');
        try {
            $stmt->execute(['nom' => $nom]);
        } catch (PDOException $e) {
            if (BaseDeDonnees::estDoublon($e)) {
                return false;
            }
            throw $e;
        }
        return true;
    }

    // Renvoie false si le nom est déjà pris
    public function renommer(int $id, string $nom): bool
    {
        $stmt = $this->pdo->prepare('UPDATE categorie SET nom = :nom WHERE id_categorie = :id');
        try {
            $stmt->execute(['nom' => $nom, 'id' => $id]);
        } catch (PDOException $e) {
            if (BaseDeDonnees::estDoublon($e)) {
                return false;
            }
            throw $e;
        }
        return true;
    }

    // Renvoie false si la catégorie contient encore des annonces (clé étrangère ON DELETE RESTRICT)
    public function supprimer(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM categorie WHERE id_categorie = :id');
        try {
            $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            if (BaseDeDonnees::estReferenceUtilisee($e)) {
                return false;
            }
            throw $e;
        }
        return true;
    }
}
