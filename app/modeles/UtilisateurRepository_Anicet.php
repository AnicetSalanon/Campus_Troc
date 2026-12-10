<?php
// Fait par : Anicet (compte et droits)
/*
 * Modèle : toutes les requêtes de la table utilisateur.
 * Responsable : Anicet
 *     $utilisateurs = new UtilisateurRepository($pdo);
 */

class UtilisateurRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /* ---------- Lecture ---------- */

    public function trouverParEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id_utilisateur, nom, prenom, email, mot_de_passe, telephone, role
                                     FROM utilisateur WHERE email = :email');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public function trouverParId(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id_utilisateur, nom, prenom, email, mot_de_passe, telephone, role, date_inscription
                                     FROM utilisateur WHERE id_utilisateur = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Prénom d'un utilisateur (interlocuteur d'une conversation), null s'il n'existe pas
    public function prenom(int $id): ?string
    {
        $stmt = $this->pdo->prepare('SELECT prenom FROM utilisateur WHERE id_utilisateur = :id');
        $stmt->execute(['id' => $id]);
        $prenom = $stmt->fetchColumn();
        return $prenom === false ? null : $prenom;
    }

    // Vrai si l'email est déjà pris (par un autre compte que $sauf_id)
    public function emailDejaUtilise(string $email, ?int $sauf_id = null): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE email = :email AND id_utilisateur <> :sauf_id');
        $stmt->execute(['email' => $email, 'sauf_id' => $sauf_id ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /* ---------- Écriture ---------- */

    // Crée le compte et renvoie son identifiant, ou null si l'email est déjà utilisé
    public function creer(string $nom, string $prenom, string $email, ?string $telephone, string $mot_de_passe): ?int
    {
        $stmt = $this->pdo->prepare('INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, telephone)
                                     VALUES (:nom, :prenom, :email, :mot_de_passe, :telephone)');
        try {
            $stmt->execute([
                'nom'          => $nom,
                'prenom'       => $prenom,
                'email'        => $email,
                'mot_de_passe' => password_hash($mot_de_passe, PASSWORD_DEFAULT),
                'telephone'    => $telephone,
            ]);
        } catch (PDOException $e) {
            if (BaseDeDonnees::estDoublon($e)) {
                return null;
            }
            throw $e;
        }
        return (int) $this->pdo->lastInsertId();
    }

    // Modifie les informations du compte ; renvoie false si l'email est déjà utilisé
    public function modifier(int $id, string $nom, string $prenom, string $email, ?string $telephone): bool
    {
        $stmt = $this->pdo->prepare('UPDATE utilisateur
                                     SET nom = :nom, prenom = :prenom, email = :email, telephone = :telephone
                                     WHERE id_utilisateur = :id');
        try {
            $stmt->execute([
                'nom'       => $nom,
                'prenom'    => $prenom,
                'email'     => $email,
                'telephone' => $telephone,
                'id'        => $id,
            ]);
        } catch (PDOException $e) {
            if (BaseDeDonnees::estDoublon($e)) {
                return false;
            }
            throw $e;
        }
        return true;
    }

    public function modifierMotDePasse(int $id, string $nouveau): void
    {
        $stmt = $this->pdo->prepare('UPDATE utilisateur SET mot_de_passe = :mdp WHERE id_utilisateur = :id');
        $stmt->execute(['mdp' => password_hash($nouveau, PASSWORD_DEFAULT), 'id' => $id]);
    }

    /*
     * Supprime le compte. Les clés étrangères (ON DELETE CASCADE) suppriment aussi
     * ses annonces, leurs photos, ses favoris et ses messages : plusieurs tables
     * changent, d'où la transaction.
     */
    public function supprimer(int $id): void
    {
        $this->pdo->beginTransaction();
        try {
            // Messages échangés au sujet de ses annonces avec d'autres utilisateurs
            $stmt = $this->pdo->prepare('DELETE m FROM message m JOIN annonce a ON m.id_annonce = a.id_annonce
                                         WHERE a.id_utilisateur = :id');
            $stmt->execute(['id' => $id]);

            $stmt = $this->pdo->prepare('DELETE FROM utilisateur WHERE id_utilisateur = :id');
            $stmt->execute(['id' => $id]);

            $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
