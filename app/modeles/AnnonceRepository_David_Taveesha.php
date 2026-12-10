<?php
// Fait par : David (lecture des annonces) et Taveesha (gestion des annonces)
/*
 * Modèle : toutes les requêtes de la table annonce.
 * Une seule classe par table, en deux parties :
 *   - lecture pour les pages publiques : David ;
 *   - publication, modification et statut par l'auteur : Taveesha.
 * Le retrait par un administrateur (Yoann) utilise aussi cette classe.
 *     $annonces = new AnnonceRepository($pdo);
 */

class AnnonceRepository
{
    public const ETATS = ['comme_neuf', 'tres_bon', 'bon', 'correct'];
    public const STATUTS = ['en_ligne', 'reservee', 'vendue', 'retiree'];

    // Colonnes communes aux listes d'annonces (cartes)
    private const SQL_CARTE = 'SELECT a.id_annonce, a.titre, a.prix, a.ville, a.statut, a.date_publication,
           c.nom AS nom_categorie, p.chemin AS photo_principale
    FROM annonce a
    JOIN categorie c ON a.id_categorie = c.id_categorie
    LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1';

    public function __construct(private PDO $pdo)
    {
    }

    /* =====================================================================
     * Partie David : lecture pour les pages publiques
     * ===================================================================== */

    // Accueil : les annonces en ligne, des plus récentes aux plus anciennes (une page)
    public function dernieres(int $limite, int $decalage = 0): array
    {
        $stmt = $this->pdo->prepare(self::SQL_CARTE . "
            WHERE a.statut = 'en_ligne'
            ORDER BY a.date_publication DESC
            LIMIT :limite OFFSET :decalage");
        $stmt->bindValue('limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue('decalage', $decalage, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Accueil : nombre total d'annonces en ligne (pour la pagination)
    public function compterEnLigne(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM annonce WHERE statut = 'en_ligne'");
        return (int) $stmt->fetchColumn();
    }

    // Catégorie : annonces en ligne, de la moins chère à la plus chère (une page)
    public function parCategorie(int $id_categorie, int $limite, int $decalage = 0): array
    {
        $stmt = $this->pdo->prepare(self::SQL_CARTE . "
            WHERE a.statut = 'en_ligne' AND a.id_categorie = :id_categorie
            ORDER BY a.prix ASC, a.date_publication DESC
            LIMIT :limite OFFSET :decalage");
        $stmt->bindValue('id_categorie', $id_categorie, PDO::PARAM_INT);
        $stmt->bindValue('limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue('decalage', $decalage, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function compterParCategorie(int $id_categorie): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM annonce WHERE statut = 'en_ligne' AND id_categorie = :id_categorie");
        $stmt->execute(['id_categorie' => $id_categorie]);
        return (int) $stmt->fetchColumn();
    }

    // Recherche : une page de résultats, les plus récents d'abord
    public function rechercher(string $mot, ?float $prix_max, ?int $id_categorie, int $limite, int $decalage = 0): array
    {
        [$where, $params] = $this->conditionsRecherche($mot, $prix_max, $id_categorie);
        $stmt = $this->pdo->prepare(self::SQL_CARTE . ' ' . $where . '
            ORDER BY a.date_publication DESC
            LIMIT :limite OFFSET :decalage');
        foreach ($params as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur);
        }
        $stmt->bindValue('limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue('decalage', $decalage, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function compterRecherche(string $mot, ?float $prix_max, ?int $id_categorie): int
    {
        [$where, $params] = $this->conditionsRecherche($mot, $prix_max, $id_categorie);
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM annonce a ' . $where);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /*
     * Recherche : conditions communes à la liste et au comptage.
     * Mot (titre ou description), prix maximum et catégorie facultatifs.
     * Renvoie [clause WHERE, paramètres].
     */
    private function conditionsRecherche(string $mot, ?float $prix_max, ?int $id_categorie): array
    {
        $where = "WHERE a.statut = 'en_ligne'
              AND (a.titre LIKE :mot_titre OR a.description LIKE :mot_description)";
        $params = [
            'mot_titre'       => '%' . $mot . '%',
            'mot_description' => '%' . $mot . '%',
        ];
        if ($prix_max !== null) {
            $where .= ' AND a.prix <= :prix_max';
            $params['prix_max'] = $prix_max;
        }
        if ($id_categorie !== null) {
            $where .= ' AND a.id_categorie = :id_categorie';
            $params['id_categorie'] = $id_categorie;
        }
        return [$where, $params];
    }

    // Annonce : toutes les informations, la catégorie et le vendeur (quel que soit le statut)
    public function trouver(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT a.id_annonce, a.titre, a.description, a.prix, a.etat, a.ville,
                                            a.statut, a.date_publication, a.id_utilisateur, a.id_categorie,
                                            c.nom AS nom_categorie, u.prenom AS prenom_vendeur, u.telephone
                                     FROM annonce a
                                     JOIN categorie c ON a.id_categorie = c.id_categorie
                                     JOIN utilisateur u ON a.id_utilisateur = u.id_utilisateur
                                     WHERE a.id_annonce = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /* =====================================================================
     * Partie Taveesha : gestion des annonces par leur auteur
     * ===================================================================== */

    // Annonce brute (pour vérifier l'auteur et préremplir le formulaire)
    public function pourModification(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id_annonce, titre, description, prix, etat, ville, statut, id_utilisateur, id_categorie
                                     FROM annonce WHERE id_annonce = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Mes annonces : tous statuts confondus, les plus récentes d'abord
    public function deUtilisateur(int $id_utilisateur): array
    {
        $stmt = $this->pdo->prepare(self::SQL_CARTE . '
            WHERE a.id_utilisateur = :u
            ORDER BY a.date_publication DESC');
        $stmt->execute(['u' => $id_utilisateur]);
        return $stmt->fetchAll();
    }

    // Crée l'annonce et renvoie son identifiant
    public function creer(array $donnees, int $id_utilisateur): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO annonce (titre, description, prix, etat, ville, id_utilisateur, id_categorie)
                                     VALUES (:titre, :description, :prix, :etat, :ville, :u, :categorie)');
        $stmt->execute([
            'titre'       => $donnees['titre'],
            'description' => $donnees['description'],
            'prix'        => $donnees['prix'],
            'etat'        => $donnees['etat'],
            'ville'       => $donnees['ville'],
            'u'           => $id_utilisateur,
            'categorie'   => $donnees['id_categorie'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    // Modifie l'annonce ; la condition sur id_utilisateur garantit que seul l'auteur modifie
    public function modifier(int $id_annonce, array $donnees, int $id_utilisateur): void
    {
        $stmt = $this->pdo->prepare('UPDATE annonce
                                     SET titre = :titre, description = :description, prix = :prix, etat = :etat,
                                         ville = :ville, id_categorie = :categorie
                                     WHERE id_annonce = :id AND id_utilisateur = :u');
        $stmt->execute([
            'titre'       => $donnees['titre'],
            'description' => $donnees['description'],
            'prix'        => $donnees['prix'],
            'etat'        => $donnees['etat'],
            'ville'       => $donnees['ville'],
            'categorie'   => $donnees['id_categorie'],
            'id'          => $id_annonce,
            'u'           => $id_utilisateur,
        ]);
    }

    public function changerStatut(int $id_annonce, string $statut, int $id_utilisateur): void
    {
        $stmt = $this->pdo->prepare('UPDATE annonce SET statut = :statut WHERE id_annonce = :id AND id_utilisateur = :u');
        $stmt->execute(['statut' => $statut, 'id' => $id_annonce, 'u' => $id_utilisateur]);
    }

    /* =====================================================================
     * Modération (Yoann) : un administrateur retire n'importe quelle annonce
     * ===================================================================== */

    public function retirerParAdmin(int $id_annonce): void
    {
        $stmt = $this->pdo->prepare("UPDATE annonce SET statut = 'retiree' WHERE id_annonce = :id");
        $stmt->execute(['id' => $id_annonce]);
    }
}
