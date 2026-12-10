<?php
// Fait par : Yoann (administration)
/*
 * Modèle : requêtes de statistiques du tableau de bord d'administration.
 * Ces requêtes lisent plusieurs tables à la fois (annonce, categorie, photo, utilisateur, message).
 * Responsable : Yoann
 */

class StatistiqueRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    // Chiffres généraux du tableau de bord
    public function chiffresGeneraux(): array
    {
        return $this->pdo->query("SELECT
                                    (SELECT COUNT(*) FROM utilisateur) AS nb_utilisateurs,
                                    (SELECT COUNT(*) FROM annonce) AS nb_annonces,
                                    (SELECT COUNT(*) FROM annonce WHERE statut = 'en_ligne') AS nb_en_ligne,
                                    (SELECT COUNT(*) FROM message) AS nb_messages")->fetch();
    }

    // Prix moyen des annonces en ligne par catégorie (sans les dons)
    public function prixMoyenParCategorie(): array
    {
        return $this->pdo->query("SELECT c.id_categorie, c.nom, ROUND(AVG(a.prix), 2) AS prix_moyen
                                  FROM annonce a
                                  JOIN categorie c ON a.id_categorie = c.id_categorie
                                  WHERE a.statut = 'en_ligne' AND a.prix > 0
                                  GROUP BY c.id_categorie, c.nom
                                  ORDER BY c.nom")->fetchAll();
    }

    // Annonces en ligne sans aucune photo
    public function annoncesEnLigneSansPhoto(): array
    {
        return $this->pdo->query("SELECT a.id_annonce, a.titre, a.date_publication, u.prenom, u.nom
                                  FROM annonce a
                                  JOIN utilisateur u ON a.id_utilisateur = u.id_utilisateur
                                  LEFT JOIN photo p ON a.id_annonce = p.id_annonce
                                  WHERE a.statut = 'en_ligne' AND p.id_photo IS NULL
                                  ORDER BY a.date_publication DESC")->fetchAll();
    }
}
