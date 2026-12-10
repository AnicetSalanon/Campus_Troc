-- =====================================================================
-- TP de groupe : Campus Troc
-- Correction : création de la base et jeu de données
-- Mot de passe de tous les utilisateurs de test : Campus2026!
-- =====================================================================

DROP DATABASE IF EXISTS campus_troc;
CREATE DATABASE campus_troc CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE campus_troc;

-- ---------------------------------------------------------------------
-- Structure
-- ---------------------------------------------------------------------

CREATE TABLE utilisateur (
    id_utilisateur INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,            -- hash produit par password_hash() en PHP
    telephone VARCHAR(20),
    role ENUM('membre', 'admin') NOT NULL DEFAULT 'membre',
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_utilisateur_email UNIQUE (email)
) ENGINE=InnoDB;

CREATE TABLE categorie (
    id_categorie INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    CONSTRAINT uq_categorie_nom UNIQUE (nom)
) ENGINE=InnoDB;

CREATE TABLE annonce (
    id_annonce INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    prix DECIMAL(8,2) NOT NULL DEFAULT 0,          -- 0 : don
    etat ENUM('comme_neuf', 'tres_bon', 'bon', 'correct'),   -- NULL pour un service ou un logement
    ville VARCHAR(50) NOT NULL,
    statut ENUM('en_ligne', 'reservee', 'vendue', 'retiree') NOT NULL DEFAULT 'en_ligne',
    date_publication DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_utilisateur INT UNSIGNED NOT NULL,
    id_categorie INT UNSIGNED NOT NULL,
    CONSTRAINT chk_annonce_prix CHECK (prix >= 0),
    -- Le compte supprimé emporte ses annonces
    CONSTRAINT fk_annonce_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    -- On ne supprime pas une catégorie qui contient encore des annonces
    CONSTRAINT fk_annonce_categorie FOREIGN KEY (id_categorie)
        REFERENCES categorie(id_categorie) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE photo (
    id_photo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    chemin VARCHAR(255) NOT NULL,
    ordre TINYINT UNSIGNED NOT NULL,
    id_annonce INT UNSIGNED NOT NULL,
    CONSTRAINT chk_photo_ordre CHECK (ordre BETWEEN 1 AND 5),
    CONSTRAINT uq_photo_annonce_ordre UNIQUE (id_annonce, ordre),
    CONSTRAINT fk_photo_annonce FOREIGN KEY (id_annonce)
        REFERENCES annonce(id_annonce) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE favori (
    id_utilisateur INT UNSIGNED,
    id_annonce INT UNSIGNED,
    date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_favori PRIMARY KEY (id_utilisateur, id_annonce),
    CONSTRAINT fk_favori_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_favori_annonce FOREIGN KEY (id_annonce)
        REFERENCES annonce(id_annonce) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE message (
    id_message INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contenu TEXT NOT NULL,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    lu BOOLEAN NOT NULL DEFAULT FALSE,
    id_expediteur INT UNSIGNED NOT NULL,
    id_destinataire INT UNSIGNED NOT NULL,
    id_annonce INT UNSIGNED NOT NULL,
    -- « On ne s'envoie pas de message à soi-même » n'est pas imposé par un CHECK :
    -- MySQL refuse un CHECK sur une colonne utilisée par une clé étrangère
    -- en ON DELETE CASCADE (erreur #3823). La règle est contrôlée par le code PHP.
    CONSTRAINT fk_message_expediteur FOREIGN KEY (id_expediteur)
        REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_message_destinataire FOREIGN KEY (id_destinataire)
        REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_message_annonce FOREIGN KEY (id_annonce)
        REFERENCES annonce(id_annonce) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Données de test
-- ---------------------------------------------------------------------

INSERT INTO utilisateur (id_utilisateur, nom, prenom, email, mot_de_passe, telephone, role, date_inscription) VALUES
(1, 'Martin', 'Lucas', 'lucas.martin@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0625988000', 'admin', '2026-05-07 11:37:00'),
(2, 'Bernard', 'Emma', 'emma.bernard@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0677446522', 'admin', '2026-10-03 21:04:00'),
(3, 'Dubois', 'Hugo', 'hugo.dubois@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0696865468', 'membre', '2025-11-20 01:17:00'),
(4, 'Thomas', 'Léa', 'lea.thomas@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL, 'membre', '2026-02-21 18:19:00'),
(5, 'Robert', 'Nathan', 'nathan.robert@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0690668968', 'membre', '2026-07-25 00:49:00'),
(6, 'Richard', 'Chloé', 'chloe.richard@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0686848884', 'membre', '2026-09-17 15:07:00'),
(7, 'Petit', 'Enzo', 'enzo.petit@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0688721495', 'membre', '2026-08-09 22:36:00'),
(8, 'Durand', 'Manon', 'manon.durand@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL, 'membre', '2026-03-06 16:41:00'),
(9, 'Leroy', 'Louis', 'louis.leroy@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0610340220', 'membre', '2025-11-03 00:47:00'),
(10, 'Moreau', 'Camille', 'camille.moreau@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0624862807', 'membre', '2026-04-12 10:32:00'),
(11, 'Simon', 'Jules', 'jules.simon@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0623160265', 'membre', '2026-08-16 14:10:00'),
(12, 'Laurent', 'Sarah', 'sarah.laurent@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL, 'membre', '2025-09-10 06:10:00'),
(13, 'Lefebvre', 'Adam', 'adam.lefebvre@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0675805171', 'membre', '2026-05-03 09:43:00'),
(14, 'Michel', 'Inès', 'ines.michel@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0638215876', 'membre', '2026-07-06 20:40:00'),
(15, 'Garcia', 'Théo', 'theo.garcia@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0643757517', 'membre', '2026-05-29 08:48:00'),
(16, 'David', 'Jade', 'jade.david@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL, 'membre', '2026-06-05 08:10:00'),
(17, 'Bertrand', 'Noah', 'noah.bertrand@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0660512102', 'membre', '2026-10-05 05:57:00'),
(18, 'Roux', 'Zoé', 'zoe.roux@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0695592988', 'membre', '2025-10-30 14:42:00'),
(19, 'Vincent', 'Tom', 'tom.vincent@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0655686986', 'membre', '2025-11-09 23:28:00'),
(20, 'Fournier', 'Lina', 'lina.fournier@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL, 'membre', '2026-04-16 05:32:00'),
(21, 'Morel', 'Yanis', 'yanis.morel@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0648601278', 'membre', '2026-08-22 15:26:00'),
(22, 'Girard', 'Clara', 'clara.girard@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0628909714', 'membre', '2026-04-29 08:09:00'),
(23, 'Andre', 'Mathis', 'mathis.andre@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0613320452', 'membre', '2026-06-14 19:45:00'),
(24, 'Mercier', 'Lou', 'lou.mercier@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL, 'membre', '2026-06-10 16:55:00'),
(25, 'Dupont', 'Rayan', 'rayan.dupont@campus.fr', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0671884106', 'membre', '2026-07-26 06:42:00');

INSERT INTO categorie (id_categorie, nom) VALUES
(1, 'Livres et cours'),
(2, 'Informatique'),
(3, 'Téléphonie'),
(4, 'Mobilier'),
(5, 'Électroménager'),
(6, 'Vêtements'),
(7, 'Sport et loisirs'),
(8, 'Logement'),
(9, 'Cours particuliers');

INSERT INTO annonce (id_annonce, titre, description, prix, etat, ville, statut, date_publication, id_utilisateur, id_categorie) VALUES
(1, 'Étagère 5 niveaux', 'Blanche, montée, à récupérer avant fin du mois.', 20.00, 'bon', 'Rennes', 'en_ligne', '2026-09-01 08:29:00', 5, 4),
(2, 'Sweat de l''école taille L', 'Édition 2025, introuvable aujourd''hui.', 15.00, 'bon', 'Toulouse', 'en_ligne', '2026-09-01 19:57:00', 7, 6),
(3, 'Cours de soutien en mathématiques', 'Étudiante en master, 1 h par semaine, niveau lycée ou L1.', 20.00, NULL, 'Paris', 'en_ligne', '2026-09-02 16:55:00', 15, 9),
(4, 'Relecture de rapports de stage', 'Orthographe, mise en page, structure.', 15.00, NULL, 'Rennes', 'en_ligne', '2026-09-03 19:36:00', 3, 9),
(5, 'Coque et verre trempé', 'Jamais utilisés, mauvais modèle commandé.', 5.00, 'comme_neuf', 'Toulouse', 'en_ligne', '2026-09-07 13:49:00', 18, 3),
(6, 'Aide en programmation PHP et SQL', 'Explications et aide aux projets, en présentiel ou en visio.', 25.00, NULL, 'Paris', 'vendue', '2026-09-08 11:06:00', 15, 9),
(7, 'Tapis de yoga', 'Épais, antidérapant.', 10.00, 'tres_bon', 'Toulouse', 'en_ligne', '2026-09-14 01:45:00', 21, 7),
(8, 'Calculatrice graphique', 'Mode examen, piles neuves fournies.', 45.00, 'tres_bon', 'Rennes', 'reservee', '2026-09-15 21:09:00', 4, 1),
(9, 'Smartphone reconditionné 128 Go', 'Écran sans rayure, chargeur fourni.', 180.00, 'tres_bon', 'Rennes', 'en_ligne', '2026-09-19 02:32:00', 17, 3),
(10, 'Canapé convertible', 'Déménagement, à récupérer au 3e étage sans ascenseur.', 90.00, 'correct', 'Lyon', 'en_ligne', '2026-09-20 15:13:00', 22, 4),
(11, 'Jeu de société Catan', 'Complet, boîte un peu abîmée.', 20.00, 'bon', 'Rennes', 'en_ligne', '2026-09-22 23:27:00', 20, 7),
(12, 'Écran 24 pouces Full HD', 'Câble HDMI fourni. Aucun pixel mort.', 70.00, 'bon', 'Rennes', 'retiree', '2026-09-26 14:06:00', 9, 2),
(13, 'Baskets pointure 42', 'Portées deux fois, trop petites.', 35.00, 'comme_neuf', 'Toulouse', 'retiree', '2026-09-27 09:44:00', 20, 6),
(14, 'Dictionnaire anglais-français', 'Édition récente, couverture légèrement abîmée.', 8.00, 'correct', 'Paris', 'en_ligne', '2026-09-27 10:53:00', 12, 1),
(15, 'Disque dur externe 1 To', 'USB 3.0, idéal pour les sauvegardes.', 35.00, 'tres_bon', 'Rennes', 'en_ligne', '2026-10-02 01:51:00', 12, 2),
(16, 'Tablette 10 pouces', 'Idéale pour prendre des notes, stylet inclus.', 150.00, 'tres_bon', 'Paris', 'reservee', '2026-10-02 23:44:00', 17, 2),
(17, 'Chargeur rapide USB-C', 'Compatible avec la plupart des téléphones.', 8.00, 'comme_neuf', 'Paris', 'en_ligne', '2026-10-07 06:27:00', 18, 3),
(18, 'Manuel de SQL pour débutants', 'Très peu annoté, idéal pour réviser les jointures.', 12.00, 'tres_bon', 'Toulouse', 'en_ligne', '2026-10-10 08:54:00', 20, 1),
(19, 'Studio meublé 18 m²', 'À 10 minutes à pied de l''école, libre en janvier.', 520.00, NULL, 'Rennes', 'en_ligne', '2026-10-11 08:07:00', 19, 8),
(20, 'Guitare acoustique', 'Cordes changées récemment, housse fournie.', 85.00, 'bon', 'Lyon', 'en_ligne', '2026-10-11 21:29:00', 5, 7),
(21, 'Cours de mathématiques L1 imprimés', 'Classeur complet avec exercices corrigés.', 0.00, 'bon', 'Lyon', 'en_ligne', '2026-10-13 09:07:00', 15, 1),
(22, 'Casque audio Bluetooth', 'Réduction de bruit active, étui fourni.', 60.00, 'bon', 'Toulouse', 'en_ligne', '2026-10-13 21:39:00', 6, 2),
(23, 'Chaise de bureau ergonomique', 'Hauteur réglable, accoudoirs.', 55.00, 'bon', 'Paris', 'en_ligne', '2026-10-14 23:09:00', 7, 4),
(24, 'Pack de 20 classeurs', 'Neufs, couleurs variées.', 0.00, 'comme_neuf', 'Lyon', 'vendue', '2026-10-16 15:13:00', 18, 1),
(25, 'Ordinateur portable 15 pouces', '16 Go de RAM, SSD 512 Go, batterie à 85 %.', 420.00, 'tres_bon', 'Toulouse', 'reservee', '2026-10-18 20:39:00', 19, 2),
(26, 'Clavier mécanique', 'Switchs rouges, rétroéclairage RGB.', 40.00, 'comme_neuf', 'Rennes', 'en_ligne', '2026-10-20 23:20:00', 17, 2),
(27, 'Sous-location pour le second semestre', 'Studio disponible de février à juin.', 480.00, NULL, 'Lyon', 'en_ligne', '2026-10-21 19:45:00', 7, 8),
(28, 'Lampe de bureau LED', 'Trois intensités, bras articulé.', 12.00, 'tres_bon', 'Paris', 'en_ligne', '2026-10-24 09:38:00', 21, 4),
(29, 'Souris sans fil', 'Utilisée quelques mois, fonctionne parfaitement.', 10.00, 'bon', 'Paris', 'en_ligne', '2026-10-25 11:51:00', 16, 2),
(30, 'Vélo de ville', 'Révisé en septembre, antivol fourni.', 120.00, 'bon', 'Rennes', 'en_ligne', '2026-10-27 22:38:00', 24, 7),
(31, 'Chambre en colocation près du campus', 'Chambre de 12 m², appartement de 3 personnes, charges comprises.', 450.00, NULL, 'Toulouse', 'en_ligne', '2026-10-28 05:32:00', 7, 8),
(32, 'Micro-ondes', 'Fonctionne parfaitement, à récupérer sur place.', 25.00, 'bon', 'Lyon', 'vendue', '2026-10-28 17:44:00', 7, 4),
(33, 'Livre « Apprendre JavaScript »', 'Édition 2024, quelques surlignages.', 18.00, 'bon', 'Lyon', 'en_ligne', '2026-10-29 09:57:00', 17, 1),
(34, 'Veste d''hiver taille M', 'Portée un hiver, très chaude.', 30.00, 'tres_bon', 'Paris', 'vendue', '2026-10-31 15:12:00', 6, 6),
(35, 'Ballon de football', 'Taille 5, presque neuf.', 8.00, 'comme_neuf', 'Toulouse', 'en_ligne', '2026-10-31 20:29:00', 16, 7),
(36, 'Cours d''anglais conversation', 'Bilingue, séances d''une heure.', 18.00, NULL, 'Toulouse', 'reservee', '2026-11-03 01:55:00', 14, 9),
(37, 'Lot de 5 romans de science-fiction', 'Asimov, Herbert, Le Guin… Livres de poche.', 15.00, 'bon', 'Rennes', 'en_ligne', '2026-11-03 03:18:00', 20, 1),
(38, 'Imprimante jet d''encre', 'Cartouches presque pleines.', 25.00, 'bon', 'Toulouse', 'en_ligne', '2026-11-06 15:01:00', 13, 2),
(39, 'Raquette de badminton', 'Avec housse et 3 volants.', 18.00, 'tres_bon', 'Lyon', 'en_ligne', '2026-11-10 06:49:00', 25, 7),
(40, 'Bureau en bois 120 cm', 'À démonter sur place. Quelques traces d''usure.', 40.00, 'correct', 'Rennes', 'en_ligne', '2026-11-12 21:55:00', 9, 4);

INSERT INTO photo (id_photo, chemin, ordre, id_annonce) VALUES
(1, 'uploads/annonces/1_1.jpg', 1, 1),
(2, 'uploads/annonces/1_2.jpg', 2, 1),
(3, 'uploads/annonces/1_3.jpg', 3, 1),
(4, 'uploads/annonces/2_1.jpg', 1, 2),
(5, 'uploads/annonces/2_2.jpg', 2, 2),
(6, 'uploads/annonces/2_3.jpg', 3, 2),
(7, 'uploads/annonces/7_1.jpg', 1, 7),
(8, 'uploads/annonces/7_2.jpg', 2, 7),
(9, 'uploads/annonces/8_1.jpg', 1, 8),
(10, 'uploads/annonces/8_2.jpg', 2, 8),
(11, 'uploads/annonces/10_1.jpg', 1, 10),
(12, 'uploads/annonces/11_1.jpg', 1, 11),
(13, 'uploads/annonces/11_2.jpg', 2, 11),
(14, 'uploads/annonces/11_3.jpg', 3, 11),
(15, 'uploads/annonces/12_1.jpg', 1, 12),
(16, 'uploads/annonces/14_1.jpg', 1, 14),
(17, 'uploads/annonces/14_2.jpg', 2, 14),
(18, 'uploads/annonces/14_3.jpg', 3, 14),
(19, 'uploads/annonces/15_1.jpg', 1, 15),
(20, 'uploads/annonces/15_2.jpg', 2, 15),
(21, 'uploads/annonces/17_1.jpg', 1, 17),
(22, 'uploads/annonces/17_2.jpg', 2, 17),
(23, 'uploads/annonces/18_1.jpg', 1, 18),
(24, 'uploads/annonces/18_2.jpg', 2, 18),
(25, 'uploads/annonces/18_3.jpg', 3, 18),
(26, 'uploads/annonces/19_1.jpg', 1, 19),
(27, 'uploads/annonces/20_1.jpg', 1, 20),
(28, 'uploads/annonces/20_2.jpg', 2, 20),
(29, 'uploads/annonces/21_1.jpg', 1, 21),
(30, 'uploads/annonces/21_2.jpg', 2, 21),
(31, 'uploads/annonces/21_3.jpg', 3, 21),
(32, 'uploads/annonces/22_1.jpg', 1, 22),
(33, 'uploads/annonces/22_2.jpg', 2, 22),
(34, 'uploads/annonces/22_3.jpg', 3, 22),
(35, 'uploads/annonces/24_1.jpg', 1, 24),
(36, 'uploads/annonces/25_1.jpg', 1, 25),
(37, 'uploads/annonces/25_2.jpg', 2, 25),
(38, 'uploads/annonces/25_3.jpg', 3, 25),
(39, 'uploads/annonces/26_1.jpg', 1, 26),
(40, 'uploads/annonces/26_2.jpg', 2, 26),
(41, 'uploads/annonces/27_1.jpg', 1, 27),
(42, 'uploads/annonces/28_1.jpg', 1, 28),
(43, 'uploads/annonces/28_2.jpg', 2, 28),
(44, 'uploads/annonces/29_1.jpg', 1, 29),
(45, 'uploads/annonces/30_1.jpg', 1, 30),
(46, 'uploads/annonces/31_1.jpg', 1, 31),
(47, 'uploads/annonces/31_2.jpg', 2, 31),
(48, 'uploads/annonces/31_3.jpg', 3, 31),
(49, 'uploads/annonces/32_1.jpg', 1, 32),
(50, 'uploads/annonces/33_1.jpg', 1, 33),
(51, 'uploads/annonces/33_2.jpg', 2, 33),
(52, 'uploads/annonces/34_1.jpg', 1, 34),
(53, 'uploads/annonces/35_1.jpg', 1, 35),
(54, 'uploads/annonces/35_2.jpg', 2, 35),
(55, 'uploads/annonces/37_1.jpg', 1, 37),
(56, 'uploads/annonces/37_2.jpg', 2, 37),
(57, 'uploads/annonces/38_1.jpg', 1, 38),
(58, 'uploads/annonces/38_2.jpg', 2, 38),
(59, 'uploads/annonces/40_1.jpg', 1, 40),
(60, 'uploads/annonces/40_2.jpg', 2, 40);

INSERT INTO favori (id_utilisateur, id_annonce, date_ajout) VALUES
(12, 12, '2026-09-30 07:06:00'),
(8, 17, '2026-10-12 05:27:00'),
(18, 27, '2026-10-24 21:45:00'),
(17, 12, '2026-09-30 02:06:00'),
(19, 31, '2026-11-01 23:32:00'),
(19, 18, '2026-10-11 09:54:00'),
(9, 15, '2026-10-02 03:51:00'),
(5, 30, '2026-11-03 20:38:00'),
(13, 27, '2026-10-27 15:45:00'),
(24, 12, '2026-09-26 21:06:00'),
(14, 11, '2026-09-26 18:27:00'),
(20, 14, '2026-09-28 15:53:00'),
(22, 18, '2026-10-16 07:54:00'),
(21, 14, '2026-10-03 12:53:00'),
(12, 37, '2026-11-06 00:18:00'),
(24, 36, '2026-11-04 11:55:00'),
(6, 17, '2026-10-08 07:27:00'),
(16, 11, '2026-09-24 03:27:00'),
(24, 4, '2026-09-11 22:36:00'),
(14, 12, '2026-10-03 12:06:00'),
(23, 7, '2026-09-19 11:45:00'),
(13, 18, '2026-10-16 15:54:00'),
(5, 19, '2026-10-14 17:07:00'),
(11, 5, '2026-09-07 17:49:00'),
(16, 17, '2026-10-11 17:27:00'),
(6, 16, '2026-10-03 05:44:00'),
(12, 8, '2026-09-16 22:09:00'),
(21, 23, '2026-10-18 08:09:00'),
(17, 39, '2026-11-13 20:00:00'),
(23, 40, '2026-11-13 07:55:00'),
(22, 14, '2026-10-03 19:53:00'),
(17, 28, '2026-10-31 15:38:00'),
(6, 24, '2026-10-22 00:13:00'),
(24, 17, '2026-10-11 10:27:00'),
(12, 23, '2026-10-15 14:09:00'),
(25, 28, '2026-10-24 16:38:00'),
(12, 22, '2026-10-17 00:39:00'),
(6, 20, '2026-10-20 02:29:00'),
(16, 21, '2026-10-19 15:07:00'),
(3, 35, '2026-11-04 12:29:00'),
(9, 36, '2026-11-03 16:55:00'),
(6, 11, '2026-09-29 14:27:00'),
(6, 8, '2026-09-16 07:09:00'),
(7, 34, '2026-11-04 10:12:00'),
(22, 20, '2026-10-12 05:29:00'),
(16, 38, '2026-11-08 00:01:00'),
(14, 27, '2026-10-25 22:45:00'),
(15, 16, '2026-10-11 06:44:00'),
(16, 15, '2026-10-10 08:51:00'),
(7, 12, '2026-10-02 09:06:00');

INSERT INTO message (id_message, contenu, date_envoi, lu, id_expediteur, id_destinataire, id_annonce) VALUES
(1, 'Bonjour, je suis intéressé(e). Le prix est-il négociable ?', '2026-09-02 15:33:00', FALSE, 14, 7, 2),
(2, 'Bonjour, je suis intéressé(e). Le prix est-il négociable ?', '2026-09-20 02:28:00', TRUE, 11, 17, 9),
(3, 'Bonjour, l''annonce est-elle toujours disponible ?', '2026-09-22 14:29:00', TRUE, 4, 22, 10),
(4, 'Oui, je suis disponible mercredi après-midi.', '2026-09-22 23:58:00', TRUE, 22, 4, 10),
(5, 'Bonjour, serait-il possible de voir l''objet cette semaine ?', '2026-09-27 21:08:00', FALSE, 3, 12, 14),
(6, 'Bonjour, l''annonce est-elle toujours disponible ?', '2026-10-04 10:07:00', FALSE, 7, 12, 15),
(7, 'Bonjour, l''annonce est-elle toujours disponible ?', '2026-10-04 14:57:00', TRUE, 14, 17, 16),
(8, 'Oui, je suis disponible mercredi après-midi.', '2026-10-05 00:19:00', FALSE, 17, 14, 16),
(9, 'Bonjour, je peux passer demain après les cours ?', '2026-10-08 10:42:00', TRUE, 24, 18, 17),
(10, 'Oui, je suis disponible mercredi après-midi.', '2026-10-08 19:47:00', TRUE, 18, 24, 17),
(11, 'Bonjour, serait-il possible de voir l''objet cette semaine ?', '2026-10-11 23:21:00', TRUE, 12, 20, 18),
(12, 'Pas de souci, envoyez-moi un message en arrivant.', '2026-10-12 02:44:00', TRUE, 20, 12, 18),
(13, 'Parfait, à bientôt !', '2026-10-12 11:05:00', TRUE, 12, 20, 18),
(14, 'Bonjour, serait-il possible de voir l''objet cette semaine ?', '2026-10-21 21:20:00', TRUE, 13, 17, 26),
(15, 'Pas de souci, envoyez-moi un message en arrivant.', '2026-10-22 06:51:00', TRUE, 17, 13, 26),
(16, 'Parfait, à bientôt !', '2026-10-22 12:20:00', FALSE, 13, 17, 26),
(17, 'Bonjour, je suis intéressé(e). Le prix est-il négociable ?', '2026-10-29 19:51:00', TRUE, 10, 7, 31),
(18, 'Bonjour, oui, toujours disponible !', '2026-10-30 01:35:00', FALSE, 7, 10, 31),
(19, 'Bonjour, l''annonce est-elle toujours disponible ?', '2026-10-31 06:34:00', TRUE, 20, 17, 33),
(20, 'Je peux faire un petit geste sur le prix.', '2026-10-31 13:22:00', FALSE, 17, 20, 33),
(21, 'Bonjour, serait-il possible de voir l''objet cette semaine ?', '2026-11-01 15:36:00', TRUE, 20, 16, 35),
(22, 'Bonjour, oui, toujours disponible !', '2026-11-01 19:54:00', TRUE, 16, 20, 35),
(23, 'Parfait, à bientôt !', '2026-11-01 21:03:00', TRUE, 20, 16, 35),
(24, 'Bonjour, je peux passer demain après les cours ?', '2026-11-04 18:13:00', TRUE, 25, 14, 36),
(25, 'Je peux faire un petit geste sur le prix.', '2026-11-05 03:58:00', TRUE, 14, 25, 36),
(26, 'Bonjour, je peux passer demain après les cours ?', '2026-11-13 21:00:00', FALSE, 22, 9, 40);
