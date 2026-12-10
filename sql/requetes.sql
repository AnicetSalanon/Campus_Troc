-- =====================================================================
-- Campus Troc : requêtes du site
-- Chaque requête correspond à une page. Les valeurs d'exemple (5, 3,
-- 'bureau'...) deviendront des paramètres de requêtes préparées en PHP :
-- le nom du paramètre est indiqué en commentaire (:id_annonce, etc.).
-- =====================================================================

USE campus_troc;

-- ---------------------------------------------------------------------
-- Accueil : les 10 annonces en ligne les plus récentes,
-- avec catégorie et photo principale (NULL si aucune photo)
-- ---------------------------------------------------------------------
SELECT a.id_annonce, a.titre, a.prix, a.ville, a.date_publication,
       c.nom AS nom_categorie, p.chemin AS photo_principale
FROM annonce a
JOIN categorie c ON a.id_categorie = c.id_categorie
LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
WHERE a.statut = 'en_ligne'
ORDER BY a.date_publication DESC
LIMIT 10;

-- ---------------------------------------------------------------------
-- Catégorie : liste des catégories
-- ---------------------------------------------------------------------
SELECT id_categorie, nom
FROM categorie
ORDER BY nom;

-- Catégorie : annonces en ligne d'une catégorie, de la moins chère à la plus chère
-- Paramètre : :id_categorie
SELECT a.id_annonce, a.titre, a.prix, a.ville, a.date_publication,
       c.nom AS nom_categorie, p.chemin AS photo_principale
FROM annonce a
JOIN categorie c ON a.id_categorie = c.id_categorie
LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
WHERE a.statut = 'en_ligne' AND a.id_categorie = 2
ORDER BY a.prix ASC;

-- ---------------------------------------------------------------------
-- Recherche : mot recherché, prix maximum facultatif, catégorie facultative
-- Paramètres : :mot (passé sous la forme '%bureau%'), :prix_max, :id_categorie
-- En PHP, les conditions sur le prix et la catégorie ne sont ajoutées
-- que si le champ a été rempli.
-- ---------------------------------------------------------------------
SELECT a.id_annonce, a.titre, a.prix, a.ville, a.date_publication,
       c.nom AS nom_categorie, p.chemin AS photo_principale
FROM annonce a
JOIN categorie c ON a.id_categorie = c.id_categorie
LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
WHERE a.statut = 'en_ligne'
  AND (a.titre LIKE '%bureau%' OR a.description LIKE '%bureau%')
  AND a.prix <= 50          -- facultatif
  AND a.id_categorie = 4    -- facultatif
ORDER BY a.date_publication DESC;

-- ---------------------------------------------------------------------
-- Annonce : toutes les informations, la catégorie, le vendeur
-- Paramètre : :id_annonce
-- (le téléphone n'est affiché qu'aux utilisateurs connectés, et une
--  annonce hors ligne seulement à son auteur et aux admins : contrôlé en PHP)
-- ---------------------------------------------------------------------
SELECT a.id_annonce, a.titre, a.description, a.prix, a.etat, a.ville,
       a.statut, a.date_publication, a.id_utilisateur, a.id_categorie,
       c.nom AS nom_categorie, u.prenom AS prenom_vendeur, u.telephone
FROM annonce a
JOIN categorie c ON a.id_categorie = c.id_categorie
JOIN utilisateur u ON a.id_utilisateur = u.id_utilisateur
WHERE a.id_annonce = 5;

-- Annonce : ses photos dans l'ordre d'affichage
-- Paramètre : :id_annonce
SELECT chemin, ordre
FROM photo
WHERE id_annonce = 5
ORDER BY ordre;

-- ---------------------------------------------------------------------
-- Mes favoris : du plus récemment ajouté au plus ancien, avec le statut
-- Paramètre : :id_utilisateur (celui de la session)
-- ---------------------------------------------------------------------
SELECT a.id_annonce, a.titre, a.prix, a.statut, f.date_ajout
FROM favori f
JOIN annonce a ON f.id_annonce = a.id_annonce
WHERE f.id_utilisateur = 3
ORDER BY f.date_ajout DESC;

-- ---------------------------------------------------------------------
-- Menu : nombre de messages non lus de l'utilisateur connecté
-- Paramètre : :id_utilisateur
-- ---------------------------------------------------------------------
SELECT COUNT(*) AS nb_non_lus
FROM message
WHERE id_destinataire = 3 AND lu = 0;

-- ---------------------------------------------------------------------
-- Conversation : messages entre deux utilisateurs au sujet d'une annonce,
-- du plus ancien au plus récent
-- Paramètres : :id_annonce, :moi, :interlocuteur
-- ---------------------------------------------------------------------
SELECT m.id_message, m.contenu, m.date_envoi, m.lu,
       m.id_expediteur, exp.prenom AS prenom_expediteur,
       m.id_destinataire, dest.prenom AS prenom_destinataire
FROM message m
JOIN utilisateur exp  ON m.id_expediteur   = exp.id_utilisateur
JOIN utilisateur dest ON m.id_destinataire = dest.id_utilisateur
WHERE m.id_annonce = 10
  AND ((m.id_expediteur = 4 AND m.id_destinataire = 22)
    OR (m.id_expediteur = 22 AND m.id_destinataire = 4))
ORDER BY m.date_envoi ASC;

-- ---------------------------------------------------------------------
-- Administration : nombre d'annonces par catégorie (catégories vides comprises)
-- ---------------------------------------------------------------------
SELECT c.id_categorie, c.nom, COUNT(a.id_annonce) AS nb_annonces
FROM categorie c
LEFT JOIN annonce a ON c.id_categorie = a.id_categorie
GROUP BY c.id_categorie, c.nom
ORDER BY c.nom;

-- Administration : annonces en ligne sans photo
SELECT a.id_annonce, a.titre
FROM annonce a
LEFT JOIN photo p ON a.id_annonce = p.id_annonce
WHERE a.statut = 'en_ligne' AND p.id_photo IS NULL;

-- Administration : prix moyen des annonces en ligne par catégorie (sans les dons)
SELECT c.id_categorie, c.nom, ROUND(AVG(a.prix), 2) AS prix_moyen
FROM annonce a
JOIN categorie c ON a.id_categorie = c.id_categorie
WHERE a.statut = 'en_ligne' AND a.prix > 0
GROUP BY c.id_categorie, c.nom
ORDER BY c.nom;

-- =====================================================================
-- Requêtes ajoutées pendant le développement du site
-- (mêmes conventions : valeurs d'exemple = paramètres des requêtes préparées)
-- Les requêtes d'écriture sont exécutées dans une transaction annulée à la fin
-- (ROLLBACK) : lancer ce fichier ne modifie pas les données de test.
-- =====================================================================

START TRANSACTION;

-- ---------------------------------------------------------------------
-- Pagination (10 annonces par page) : nombre total de résultats
-- et page demandée (LIMIT :limite OFFSET :decalage)
-- ---------------------------------------------------------------------
SELECT COUNT(*) FROM annonce WHERE statut = 'en_ligne';

SELECT COUNT(*) FROM annonce WHERE statut = 'en_ligne' AND id_categorie = 2;

SELECT a.id_annonce, a.titre, a.prix, a.ville, a.date_publication,
       c.nom AS nom_categorie, p.chemin AS photo_principale
FROM annonce a
JOIN categorie c ON a.id_categorie = c.id_categorie
LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
WHERE a.statut = 'en_ligne'
ORDER BY a.date_publication DESC
LIMIT 10 OFFSET 10;          -- page 2

-- ---------------------------------------------------------------------
-- Compte : inscription, connexion, modification, suppression
-- ---------------------------------------------------------------------
-- Connexion : utilisateur par email (le mot de passe est vérifié en PHP avec password_verify)
-- Paramètre : :email
SELECT id_utilisateur, nom, prenom, email, mot_de_passe, telephone, role
FROM utilisateur
WHERE email = 'lea.thomas@campus.fr';

-- Inscription / modification : email déjà utilisé par un autre compte ?
-- Paramètres : :email, :sauf_id (0 pour une inscription)
SELECT COUNT(*) FROM utilisateur WHERE email = 'lea.thomas@campus.fr' AND id_utilisateur <> 0;

-- Inscription (le mot de passe est haché en PHP avec password_hash)
-- Paramètres : :nom, :prenom, :email, :mot_de_passe, :telephone
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, telephone)
VALUES ('Test', 'Alex', 'alex.test@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL);

-- Mon compte : modification des informations
-- Paramètres : :nom, :prenom, :email, :telephone, :id
UPDATE utilisateur
SET nom = 'Test', prenom = 'Alexandre', email = 'alex.test@campus.fr', telephone = '0600000000'
WHERE email = 'alex.test@campus.fr';

-- Mon compte : changement du mot de passe
-- Paramètres : :mdp (nouveau hash), :id
UPDATE utilisateur
SET mot_de_passe = '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2'
WHERE email = 'alex.test@campus.fr';

-- Mon compte : suppression (dans une transaction ; les clés étrangères
-- ON DELETE CASCADE suppriment ses annonces, photos, favoris et messages)
-- Paramètre : :id
DELETE m FROM message m
JOIN annonce a ON m.id_annonce = a.id_annonce
JOIN utilisateur u ON a.id_utilisateur = u.id_utilisateur
WHERE u.email = 'alex.test@campus.fr';

DELETE FROM utilisateur WHERE email = 'alex.test@campus.fr';

-- ---------------------------------------------------------------------
-- Annonces : publication, modification, statut, mes annonces
-- ---------------------------------------------------------------------
-- Publier une annonce
-- Paramètres : :titre, :description, :prix, :etat (NULL pour un logement ou un service),
--              :ville, :u (utilisateur connecté), :categorie
INSERT INTO annonce (titre, description, prix, etat, ville, id_utilisateur, id_categorie)
VALUES ('Lampe de bureau', 'Lampe LED, très peu servi.', 12.00, 'tres_bon', 'Lyon', 4, 4);

-- Modifier une annonce : la condition sur id_utilisateur garantit que seul l'auteur modifie
-- Paramètres : :titre, :description, :prix, :etat, :ville, :categorie, :id, :u
UPDATE annonce
SET titre = 'Lampe de bureau LED', description = 'Lampe LED, très peu servi.', prix = 10.00,
    etat = 'tres_bon', ville = 'Lyon', id_categorie = 4
WHERE id_annonce = LAST_INSERT_ID() AND id_utilisateur = 4;

-- Changer le statut (réservée, vendue, retirée, en ligne) : seulement par l'auteur
-- Paramètres : :statut, :id, :u
UPDATE annonce SET statut = 'vendue' WHERE id_annonce = LAST_INSERT_ID() AND id_utilisateur = 4;

-- Mes annonces : toutes les annonces de l'utilisateur, tous statuts confondus
-- Paramètre : :u
SELECT a.id_annonce, a.titre, a.prix, a.ville, a.statut, a.date_publication,
       c.nom AS nom_categorie, p.chemin AS photo_principale
FROM annonce a
JOIN categorie c ON a.id_categorie = c.id_categorie
LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
WHERE a.id_utilisateur = 4
ORDER BY a.date_publication DESC;

-- ---------------------------------------------------------------------
-- Favoris
-- ---------------------------------------------------------------------
-- L'annonce est-elle déjà en favori ?   Paramètres : :u, :a
SELECT COUNT(*) FROM favori WHERE id_utilisateur = 3 AND id_annonce = 10;

-- Ajouter un favori (la clé primaire empêche un doublon)   Paramètres : :u, :a
INSERT INTO favori (id_utilisateur, id_annonce) VALUES (3, 10);

-- Retirer un favori   Paramètres : :u, :a
DELETE FROM favori WHERE id_utilisateur = 3 AND id_annonce = 10;

-- Mes favoris avec catégorie et photo principale (version affichée en cartes)
-- Paramètre : :u
SELECT a.id_annonce, a.titre, a.prix, a.ville, a.statut, a.date_publication,
       c.nom AS nom_categorie, p.chemin AS photo_principale, f.date_ajout
FROM favori f
JOIN annonce a ON f.id_annonce = a.id_annonce
JOIN categorie c ON a.id_categorie = c.id_categorie
LEFT JOIN photo p ON p.id_annonce = a.id_annonce AND p.ordre = 1
WHERE f.id_utilisateur = 3
ORDER BY f.date_ajout DESC;

-- ---------------------------------------------------------------------
-- Messagerie
-- ---------------------------------------------------------------------
-- Liste des conversations (une par annonce et par interlocuteur) :
-- annonce, interlocuteur, date du dernier message, nombre de non lus
-- Paramètres : :u1, :u2, :u3, :u4 (tous = utilisateur connecté)
SELECT conv.id_annonce, a.titre, conv.id_interlocuteur,
       u.prenom AS prenom_interlocuteur, conv.dernier_message, conv.nb_non_lus
FROM (
    SELECT m.id_annonce,
           IF(m.id_expediteur = 4, m.id_destinataire, m.id_expediteur) AS id_interlocuteur,
           MAX(m.date_envoi) AS dernier_message,
           SUM(m.id_destinataire = 4 AND m.lu = 0) AS nb_non_lus
    FROM message m
    WHERE m.id_expediteur = 4 OR m.id_destinataire = 4
    GROUP BY m.id_annonce, id_interlocuteur
) AS conv
JOIN annonce a ON conv.id_annonce = a.id_annonce
JOIN utilisateur u ON conv.id_interlocuteur = u.id_utilisateur
ORDER BY conv.dernier_message DESC;

-- Ouverture d'une conversation : les messages reçus passent à « lu »
-- Paramètres : :a, :autre, :moi
UPDATE message SET lu = 1
WHERE id_annonce = 10 AND id_expediteur = 22 AND id_destinataire = 4 AND lu = 0;

-- Envoyer un message (réponse ou premier message depuis la page d'une annonce)
-- Paramètres : :contenu, :exp, :dest, :a
INSERT INTO message (contenu, id_expediteur, id_destinataire, id_annonce)
VALUES ('Bonjour, est-elle toujours disponible ?', 4, 22, 10);

-- ---------------------------------------------------------------------
-- Administration : catégories et modération
-- ---------------------------------------------------------------------
-- Une catégorie porte-t-elle déjà ce nom ?   Paramètres : :nom, :sauf_id
SELECT COUNT(*) FROM categorie WHERE nom = 'Jeux vidéo' AND id_categorie <> 0;

-- Ajouter, renommer, supprimer une catégorie
-- (la suppression échoue si la catégorie contient encore des annonces : ON DELETE RESTRICT)
INSERT INTO categorie (nom) VALUES ('Jeux vidéo');
UPDATE categorie SET nom = 'Jeux et consoles' WHERE nom = 'Jeux vidéo';
DELETE FROM categorie WHERE nom = 'Jeux et consoles';

-- Tableau de bord : chiffres généraux
SELECT (SELECT COUNT(*) FROM utilisateur) AS nb_utilisateurs,
       (SELECT COUNT(*) FROM annonce) AS nb_annonces,
       (SELECT COUNT(*) FROM annonce WHERE statut = 'en_ligne') AS nb_en_ligne,
       (SELECT COUNT(*) FROM message) AS nb_messages;

-- Modération : un administrateur retire n'importe quelle annonce   Paramètre : :id
UPDATE annonce SET statut = 'retiree' WHERE id_annonce = 5;

-- ---------------------------------------------------------------------
-- Photos envoyées par l'auteur d'une annonce (sujet 6.3, 5 photos au plus)
-- ---------------------------------------------------------------------
-- Nombre de photos d'une annonce   Paramètre : :id
SELECT COUNT(*) FROM photo WHERE id_annonce = 12;

-- Ajouter une photo à la fin de la liste (ordre = dernier + 1)   Paramètres : :chemin, :id_annonce
INSERT INTO photo (chemin, ordre, id_annonce)
SELECT 'uploads/annonces/12_a1b2c3d4e5f6.jpg', COALESCE(MAX(ordre), 0) + 1, 12
FROM photo WHERE id_annonce = 12;

-- Changer l'ordre de deux photos : on échange leurs chemins
-- (l'ordre est unique par annonce et compris entre 1 et 5)   Paramètres : :chemin, :id
UPDATE photo SET chemin = 'uploads/annonces/12_a1b2c3d4e5f6.jpg' WHERE id_photo = 1;

-- Supprimer une photo puis remonter d'un rang chacune des suivantes, une par une   Paramètre : :id
DELETE FROM photo WHERE id_annonce = 12 AND chemin = 'uploads/annonces/12_a1b2c3d4e5f6.jpg';
UPDATE photo SET ordre = ordre - 1 WHERE id_annonce = 12 AND ordre = 2;

-- Chemins des photos d'un utilisateur (fichiers à effacer après la suppression de son compte)   Paramètre : :u
SELECT p.chemin FROM photo p JOIN annonce a ON p.id_annonce = a.id_annonce WHERE a.id_utilisateur = 3;

-- Annule toutes les modifications faites par les exemples ci-dessus
ROLLBACK;
