-- =====================================================================
-- Campus Troc : modifications apportées à la base après campus_troc.sql
-- À exécuter APRÈS campus_troc.sql (phpMyAdmin > base campus_troc > SQL).
-- Le fichier peut être relancé sans erreur (INSERT IGNORE).
-- =====================================================================

USE campus_troc;

-- Photos ajoutées pendant le développement (fichiers dans uploads/annonces/)
-- Annonce 39 « Raquette de badminton » : elle n'avait aucune photo
INSERT IGNORE INTO photo (chemin, ordre, id_annonce) VALUES
('uploads/annonces/39_1.jpg', 1, 39);

-- Annonces 37 « Lot de 5 romans », 38 « Imprimante jet d'encre » et 40 « Bureau en bois 120 cm » :
-- une seule photo (la vraie photo fournie), on supprime la 2e photo de test
DELETE FROM photo WHERE id_annonce IN (37, 38, 40) AND ordre = 2;

-- Annonce 15 « Disque dur externe 1 To » : vraie photo fournie (15_1.jpg remplacée),
-- on supprime la 2e photo de test
DELETE FROM photo WHERE id_annonce = 15 AND ordre = 2;

-- Annonce 26 « Clavier mécanique » : vraie photo fournie (26_1.jpg remplacée),
-- on supprime la 2e photo de test
DELETE FROM photo WHERE id_annonce = 26 AND ordre = 2;

-- Annonce 31 « Chambre en colocation près du campus » : vraie photo fournie (31_1.jpg remplacée),
-- on supprime les photos de test 2 et 3
DELETE FROM photo WHERE id_annonce = 31 AND ordre IN (2, 3);

-- Annonce 28 « Lampe de bureau LED » : vraie photo fournie (28_1.jpg),
-- une seule photo, on supprime la ligne de la 2e photo
DELETE FROM photo WHERE id_annonce = 28 AND ordre = 2;

-- Annonce 2 « Sweat de l'école taille L » : vraie photo fournie (2_1.jpg remplacée),
-- on supprime les photos de test 2 et 3
DELETE FROM photo WHERE id_annonce = 2 AND ordre IN (2, 3);

-- Annonce 21 « Cours de mathématiques L1 imprimés » : vraie photo fournie (21_1.jpg remplacée),
-- on supprime les photos de test 2 et 3
DELETE FROM photo WHERE id_annonce = 21 AND ordre IN (2, 3);

-- Annonce 5 « Coque et verre trempé » : elle n'avait aucune photo
INSERT IGNORE INTO photo (chemin, ordre, id_annonce) VALUES
('uploads/annonces/5_1.jpg', 1, 5);

-- Annonce 22 « Casque audio Bluetooth » : vraie photo fournie (22_1.jpg remplacée),
-- on supprime les photos de test 2 et 3
DELETE FROM photo WHERE id_annonce = 22 AND ordre IN (2, 3);

-- Annonce 1 « Étagère 5 niveaux » : vraie photo fournie (1_1.jpg remplacée),
-- on supprime les photos de test 2 et 3
DELETE FROM photo WHERE id_annonce = 1 AND ordre IN (2, 3);

-- Annonce 14 « Dictionnaire anglais-français » : vraie photo fournie (14_1.jpg remplacée),
-- on supprime les photos de test 2 et 3
DELETE FROM photo WHERE id_annonce = 14 AND ordre IN (2, 3);

-- Annonce 17 « Chargeur rapide USB-C » : vraie photo fournie (17_1.jpg remplacée),
-- on supprime la 2e photo de test
DELETE FROM photo WHERE id_annonce = 17 AND ordre = 2;

-- Annonce 23 « Chaise de bureau ergonomique » : elle n'avait aucune photo
INSERT IGNORE INTO photo (chemin, ordre, id_annonce) VALUES
('uploads/annonces/23_1.jpg', 1, 23);

-- Annonce 18 « Manuel de SQL pour débutants » : vraie photo fournie (18_1.jpg remplacée),
-- on supprime les photos de test 2 et 3
DELETE FROM photo WHERE id_annonce = 18 AND ordre IN (2, 3);

-- Annonce 35 « Ballon de football » : vraie photo fournie (35_1.jpg remplacée),
-- on supprime la 2e photo de test
DELETE FROM photo WHERE id_annonce = 35 AND ordre = 2;

-- Annonce 33 « Livre Apprendre JavaScript » : vraie photo fournie (33_1.jpg remplacée),
-- on supprime la 2e photo de test
DELETE FROM photo WHERE id_annonce = 33 AND ordre = 2;

-- Annonce 9 « Smartphone reconditionné 128 Go » : elle n'avait aucune photo
INSERT IGNORE INTO photo (chemin, ordre, id_annonce) VALUES
('uploads/annonces/9_1.jpg', 1, 9);

-- Annonce 7 « Tapis de yoga » : vraie photo fournie (7_1.jpg remplacée),
-- on supprime la 2e photo de test
DELETE FROM photo WHERE id_annonce = 7 AND ordre = 2;

-- Annonce 20 « Guitare acoustique » : vraie photo fournie (20_1.jpg, le fichier manquait),
-- une seule photo, on supprime la ligne de la 2e photo
DELETE FROM photo WHERE id_annonce = 20 AND ordre = 2;

-- Annonce 4 « Relecture de rapports de stage » : elle n'avait aucune photo
INSERT IGNORE INTO photo (chemin, ordre, id_annonce) VALUES
('uploads/annonces/4_1.jpg', 1, 4);

-- Annonce 11 « Jeu de société Catan » : vraie photo fournie (11_1.jpg remplacée),
-- on supprime les photos de test 2 et 3
DELETE FROM photo WHERE id_annonce = 11 AND ordre IN (2, 3);

-- Annonce 3 « Cours de soutien en mathématiques » : elle n'avait aucune photo
INSERT IGNORE INTO photo (chemin, ordre, id_annonce) VALUES
('uploads/annonces/3_1.jpg', 1, 3);

-- 10/12 : photos de test générées retirées du dossier uploads/annonces/ par Anicet
-- (toutes les photos n° 2 et 3, et les photos 25_1 et 34_1) : on supprime leurs lignes.
-- Les annonces 25 et 34 n'ont plus de photo : l'image par défaut s'affiche.
DELETE FROM photo WHERE chemin IN (
    'uploads/annonces/11_2.jpg',
    'uploads/annonces/11_3.jpg',
    'uploads/annonces/14_2.jpg',
    'uploads/annonces/14_3.jpg',
    'uploads/annonces/15_2.jpg',
    'uploads/annonces/17_2.jpg',
    'uploads/annonces/18_2.jpg',
    'uploads/annonces/18_3.jpg',
    'uploads/annonces/1_2.jpg',
    'uploads/annonces/1_3.jpg',
    'uploads/annonces/21_2.jpg',
    'uploads/annonces/21_3.jpg',
    'uploads/annonces/22_2.jpg',
    'uploads/annonces/22_3.jpg',
    'uploads/annonces/25_1.jpg',
    'uploads/annonces/25_2.jpg',
    'uploads/annonces/25_3.jpg',
    'uploads/annonces/26_2.jpg',
    'uploads/annonces/2_2.jpg',
    'uploads/annonces/2_3.jpg',
    'uploads/annonces/31_2.jpg',
    'uploads/annonces/31_3.jpg',
    'uploads/annonces/33_2.jpg',
    'uploads/annonces/34_1.jpg',
    'uploads/annonces/35_2.jpg',
    'uploads/annonces/37_2.jpg',
    'uploads/annonces/38_2.jpg',
    'uploads/annonces/7_2.jpg'
);
