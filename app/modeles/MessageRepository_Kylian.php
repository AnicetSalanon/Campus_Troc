<?php
// Fait par : Kylian (favoris et messagerie)
/*
 * Modèle : toutes les requêtes de la table message.
 * Responsable : Kylian
 * nombreNonLus() est appelée par la classe Controleur pour le compteur du menu, sur toutes les pages.
 */

class MessageRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    // Menu : nombre de messages non lus de l'utilisateur
    public function nombreNonLus(int $id_utilisateur): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM message WHERE id_destinataire = :u AND lu = 0');
        $stmt->execute(['u' => $id_utilisateur]);
        return (int) $stmt->fetchColumn();
    }

    /*
     * Messagerie : une ligne par conversation (annonce + interlocuteur),
     * avec la date du dernier message et le nombre de messages non lus.
     */
    public function conversations(int $id_utilisateur): array
    {
        $stmt = $this->pdo->prepare('SELECT conv.id_annonce, a.titre, conv.id_interlocuteur,
                                            u.prenom AS prenom_interlocuteur, u.nom AS nom_interlocuteur,
                                            conv.dernier_message, conv.nb_non_lus
                                     FROM (
                                         SELECT m.id_annonce,
                                                IF(m.id_expediteur = :u1, m.id_destinataire, m.id_expediteur) AS id_interlocuteur,
                                                MAX(m.date_envoi) AS dernier_message,
                                                SUM(m.id_destinataire = :u2 AND m.lu = 0) AS nb_non_lus
                                         FROM message m
                                         WHERE m.id_expediteur = :u3 OR m.id_destinataire = :u4
                                         GROUP BY m.id_annonce, id_interlocuteur
                                     ) AS conv
                                     JOIN annonce a ON conv.id_annonce = a.id_annonce
                                     JOIN utilisateur u ON conv.id_interlocuteur = u.id_utilisateur
                                     ORDER BY conv.dernier_message DESC');
        $stmt->execute(['u1' => $id_utilisateur, 'u2' => $id_utilisateur, 'u3' => $id_utilisateur, 'u4' => $id_utilisateur]);
        return $stmt->fetchAll();
    }

    // Conversation : messages entre deux utilisateurs au sujet d'une annonce, du plus ancien au plus récent
    public function conversation(int $id_annonce, int $moi, int $interlocuteur): array
    {
        $stmt = $this->pdo->prepare('SELECT m.id_message, m.contenu, m.date_envoi, m.lu,
                                            m.id_expediteur, exp.prenom AS prenom_expediteur,
                                            m.id_destinataire, dest.prenom AS prenom_destinataire
                                     FROM message m
                                     JOIN utilisateur exp  ON m.id_expediteur   = exp.id_utilisateur
                                     JOIN utilisateur dest ON m.id_destinataire = dest.id_utilisateur
                                     WHERE m.id_annonce = :a
                                       AND ((m.id_expediteur = :moi1 AND m.id_destinataire = :autre1)
                                         OR (m.id_expediteur = :autre2 AND m.id_destinataire = :moi2))
                                     ORDER BY m.date_envoi ASC, m.id_message ASC');
        $stmt->execute([
            'a'      => $id_annonce,
            'moi1'   => $moi,
            'autre1' => $interlocuteur,
            'autre2' => $interlocuteur,
            'moi2'   => $moi,
        ]);
        return $stmt->fetchAll();
    }

    // Les messages reçus dans une conversation passent à « lu »
    public function marquerLus(int $id_annonce, int $moi, int $interlocuteur): void
    {
        $stmt = $this->pdo->prepare('UPDATE message SET lu = 1
                                     WHERE id_annonce = :a AND id_expediteur = :autre AND id_destinataire = :moi AND lu = 0');
        $stmt->execute(['a' => $id_annonce, 'autre' => $interlocuteur, 'moi' => $moi]);
    }

    public function envoyer(string $contenu, int $id_expediteur, int $id_destinataire, int $id_annonce): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO message (contenu, id_expediteur, id_destinataire, id_annonce)
                                     VALUES (:contenu, :exp, :dest, :a)');
        $stmt->execute([
            'contenu' => $contenu,
            'exp'     => $id_expediteur,
            'dest'    => $id_destinataire,
            'a'       => $id_annonce,
        ]);
    }
}
