CREATE DATABASE IF NOT EXISTS bibliouniv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliouniv;

-- Comptes : étudiants et administrateur
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    matricule VARCHAR(30) NOT NULL UNIQUE,
    groupe VARCHAR(20),
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('etudiant','admin') NOT NULL DEFAULT 'etudiant',
    actif TINYINT(1) NOT NULL DEFAULT 1,
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    auteur VARCHAR(120) NOT NULL,
    editeur VARCHAR(120),
    annee SMALLINT,
    isbn VARCHAR(20) UNIQUE,
    resume TEXT,
    couverture VARCHAR(255),
    nb_exemplaires INT UNSIGNED NOT NULL DEFAULT 1,
    nb_disponibles INT UNSIGNED NOT NULL DEFAULT 1,
    categorie_id INT NOT NULL,
    date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    livre_id INT NOT NULL,
    date_reservation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('en_attente','validee','refusee','annulee') NOT NULL DEFAULT 'en_attente',
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (livre_id) REFERENCES livres(id)
) ENGINE=InnoDB;

CREATE TABLE emprunts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    livre_id INT NOT NULL,
    date_emprunt DATE NOT NULL,
    date_retour_prevue DATE NOT NULL,
    date_retour_effective DATE NULL,
    statut ENUM('en_cours','rendu','en_retard') NOT NULL DEFAULT 'en_cours',
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (livre_id) REFERENCES livres(id)
) ENGINE=InnoDB;

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    sujet VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    lu TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- ===== Donnees de test =====
-- Mot de passe admin : Admin123!   |   etudiants : Etudiant123!
INSERT INTO utilisateurs (id, nom, prenom, matricule, groupe, email, mot_de_passe, role) VALUES
(1,'Admin','Biblio','ADM001',NULL,'admin@bibliouniv.test','$2y$10$NBs3H0vNHD5jfNkDbcRMWu9ZyKGZ76PL3AQdZBjuonZJG/NpumNPe','admin'),
(2,'Amrani','Sara','ETU001','G2','etudiant1@bibliouniv.test','$2y$10$xe07It9qE/nyTx1qjOtbVuqf37KmSfO6rOSNfLdrfeDWZTT3q/uai','etudiant'),
(3,'Belkacem','Yacine','ETU002','G1','etudiant2@bibliouniv.test','$2y$10$DxA.Lqm6KC8UcbpYmCJcOOB8aKlZLm/goTC8.ruwTeVBmC3IDm4Mu','etudiant'),
(4,'Cherif','Lina','ETU003','G2','etudiant3@bibliouniv.test','$2y$10$xnqQCOs5BWf6BZDWQt/62ud/FGP21lNyvKHaVw7lZdtEFKsTyiZlG','etudiant'),
(5,'Djebbar','Anis','ETU004','G1','etudiant4@bibliouniv.test','$2y$10$BKGFlbaUGFLdwwYD.UI65u/SFhiq1DEWy31BGzmUUH5usq5re4B.i','etudiant'),
(6,'Hamdi','Nour','ETU005','G2','etudiant5@bibliouniv.test','$2y$10$EwIV/L2KlAnvQNlPMXRA4.jyF54vGhOEH8CoNLwIC39tui.nBxqfW','etudiant');

INSERT INTO categories (id, nom, description) VALUES
(1,'Informatique','Ouvrages de la catégorie Informatique'),
(2,'Mathématiques','Ouvrages de la catégorie Mathématiques'),
(3,'Physique','Ouvrages de la catégorie Physique'),
(4,'Économie','Ouvrages de la catégorie Économie'),
(5,'Langues','Ouvrages de la catégorie Langues');

INSERT INTO livres (id, titre, auteur, editeur, annee, isbn, resume, nb_exemplaires, nb_disponibles, categorie_id) VALUES
(1,'Algorithmique pas à pas','A. Benali','Editions Test',2019,'9780000000001','Résumé de test : Algorithmique pas à pas.',3,2,1),
(2,'Bases de données relationnelles','K. Mansouri','Editions Test',2020,'9780000000002','Résumé de test : Bases de données relationnelles.',3,3,1),
(3,'Programmation web avec PHP','S. Haddad','Editions Test',2021,'9780000000003','Résumé de test : Programmation web avec PHP.',3,2,1),
(4,'Réseaux informatiques','M. Ziani','Editions Test',2022,'9780000000004','Résumé de test : Réseaux informatiques.',3,3,1),
(5,'Analyse réelle','A. Benali','Editions Test',2023,'9780000000005','Résumé de test : Analyse réelle.',3,3,2),
(6,'Algèbre linéaire','K. Mansouri','Editions Test',2024,'9780000000006','Résumé de test : Algèbre linéaire.',3,2,2),
(7,'Probabilités appliquées','S. Haddad','Editions Test',2018,'9780000000007','Résumé de test : Probabilités appliquées.',3,3,2),
(8,'Statistiques descriptives','M. Ziani','Editions Test',2019,'9780000000008','Résumé de test : Statistiques descriptives.',3,3,2),
(9,'Mécanique du point','A. Benali','Editions Test',2020,'9780000000009','Résumé de test : Mécanique du point.',3,3,3),
(10,'Électricité générale','K. Mansouri','Editions Test',2021,'9780000000010','Résumé de test : Électricité générale.',3,3,3),
(11,'Optique géométrique','S. Haddad','Editions Test',2022,'9780000000011','Résumé de test : Optique géométrique.',3,3,3),
(12,'Thermodynamique','M. Ziani','Editions Test',2023,'9780000000012','Résumé de test : Thermodynamique.',3,3,3),
(13,'Introduction à l''économie','A. Benali','Editions Test',2024,'9780000000013','Résumé de test : Introduction à l''économie.',3,3,4),
(14,'Comptabilité générale','K. Mansouri','Editions Test',2018,'9780000000014','Résumé de test : Comptabilité générale.',3,2,4),
(15,'Gestion de projet','S. Haddad','Editions Test',2019,'9780000000015','Résumé de test : Gestion de projet.',3,3,4),
(16,'Marketing de base','M. Ziani','Editions Test',2020,'9780000000016','Résumé de test : Marketing de base.',3,3,4),
(17,'Grammaire française','A. Benali','Editions Test',2021,'9780000000017','Résumé de test : Grammaire française.',3,3,5),
(18,'Anglais technique','K. Mansouri','Editions Test',2022,'9780000000018','Résumé de test : Anglais technique.',3,3,5),
(19,'Rédaction académique','S. Haddad','Editions Test',2023,'9780000000019','Résumé de test : Rédaction académique.',3,3,5),
(20,'Vocabulaire scientifique','M. Ziani','Editions Test',2024,'9780000000020','Résumé de test : Vocabulaire scientifique.',3,3,5);

INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue, date_retour_effective, statut) VALUES
(2,1,CURDATE() - INTERVAL 24 DAY,CURDATE() - INTERVAL 10 DAY,NULL,'en_retard'),
(3,6,CURDATE() - INTERVAL 20 DAY,CURDATE() - INTERVAL 6 DAY,NULL,'en_retard'),
(4,3,CURDATE() - INTERVAL 5 DAY,CURDATE() + INTERVAL 9 DAY,NULL,'en_cours'),
(5,14,CURDATE() - INTERVAL 3 DAY,CURDATE() + INTERVAL 11 DAY,NULL,'en_cours'),
(2,9,CURDATE() - INTERVAL 40 DAY,CURDATE() - INTERVAL 26 DAY,CURDATE() - INTERVAL 30 DAY,'rendu'),
(6,18,CURDATE() - INTERVAL 30 DAY,CURDATE() - INTERVAL 16 DAY,CURDATE() - INTERVAL 18 DAY,'rendu');

INSERT INTO reservations (utilisateur_id, livre_id) VALUES
(4,2),
(6,3);

-- Associe les 20 images aux 20 livres de test
UPDATE livres SET couverture = CONCAT('couv_', LPAD(id, 2, '0'), '.jpg')
WHERE id <= 20 AND couverture IS NULL;

-- ===== Livres et couvertures réels =====
UPDATE livres SET titre='Data Structures and Algorithms in C++ (2e édition)', auteur='M. T. Goodrich, R. Tamassia, D. Mount', editeur='Wiley', annee=2011, resume='Structures de données et algorithmes expliqués en C++.', couverture='couv_01.jpg' WHERE id=1;
UPDATE livres SET titre='Concise Guide to Databases (2e édition)', auteur='K. Domdouzis, P. Lake, P. Crowther', editeur='Springer', annee=2021, resume='Introduction pratique aux bases de données.', couverture='couv_02.jpg' WHERE id=2;
UPDATE livres SET titre='Pro PHP Programming', auteur='P. MacIntyre, B. Danchilla, M. Gogala, A. MacDonald', editeur='Apress', annee=2011, resume='Programmation PHP avancée.', couverture='couv_03.jpg' WHERE id=3;
UPDATE livres SET titre='Basics of Computer Networks', auteur='V. A. Ujagare, P. K. Kadbe, V. M. Rohokale', editeur=NULL, annee=NULL, resume='Les notions de base des réseaux informatiques.', couverture='couv_04.jpg' WHERE id=4;
UPDATE livres SET titre='Business Mathematics: A Collegiate Approach (9e édition)', auteur='N. W. Roueche, V. H. Graves, M. D. Tuttle', editeur=NULL, annee=NULL, resume='Mathématiques appliquées à la gestion.', couverture='couv_05.jpg' WHERE id=5;
UPDATE livres SET titre='Physics (4e édition)', auteur='James S. Walker', editeur=NULL, annee=NULL, resume='Cours général de physique.', couverture='couv_09.jpg' WHERE id=9;
UPDATE livres SET titre='Introduction aux sciences économiques', auteur='O. Gossner, J.-B. Michau, V. Rollet', editeur='Economica', annee=NULL, resume='Les bases de la science économique.', couverture='couv_13.jpg' WHERE id=13;
UPDATE livres SET titre='La Comptabilité pour les Nuls', auteur='Laurence Thibault-Le Gallo', editeur=NULL, annee=NULL, resume='Les mécanismes comptables de base.', couverture='couv_14.jpg' WHERE id=14;
UPDATE livres SET titre='Project Management Practice Guide', auteur='David A. Cohen', editeur=NULL, annee=NULL, resume='Guide pratique de la gestion de projet.', couverture='couv_15.jpg' WHERE id=15;
UPDATE livres SET titre='Digital Marketing Strategy (2e édition)', auteur='Simon Kingsnorth', editeur='Kogan Page', annee=NULL, resume='Une approche intégrée du marketing en ligne.', couverture='couv_16.jpg' WHERE id=16;
UPDATE livres SET titre='Grammaire française expliquée', auteur='G. Galichet, L. Chatelain, R. Galichet', editeur='Charles-Lavauzelle', annee=NULL, resume='De la grammaire à l’art d’écrire.', couverture='couv_17.jpg' WHERE id=17;
UPDATE livres SET titre='Technical English: Vocabulary and Grammar', auteur='Nick Brieger, Alison Pohl', editeur='Summertown Publishing', annee=NULL, resume='Vocabulaire et grammaire de l’anglais technique.', couverture='couv_18.jpg' WHERE id=18;
UPDATE livres SET titre='Rédigeons par l’observation', auteur='J. Palmero, A. Félix', editeur='Hachette', annee=NULL, resume='Résumé de lecture, vocabulaire et paragraphe.', couverture='couv_19.jpg' WHERE id=19;
UPDATE livres SET titre='The Merriam-Webster Dictionary', auteur='Merriam-Webster', editeur='Merriam-Webster', annee=NULL, resume='Dictionnaire de la langue anglaise.', couverture='couv_20.jpg' WHERE id=20;

-- ===== Six autres livres =====
UPDATE livres SET titre='Dualité en algèbre linéaire', auteur='Dany-Jack Mercier', editeur=NULL, annee=NULL, resume='La dualité en algèbre linéaire.', couverture='couv_06.jpg' WHERE id=6;
UPDATE livres SET titre='Introduction to Probability (2e édition)', auteur='J. K. Blitzstein, J. Hwang', editeur='CRC Press', annee=NULL, resume='Introduction à la théorie des probabilités.', couverture='couv_07.jpg' WHERE id=7;
UPDATE livres SET titre='Statistics (2e édition)', auteur='E. Narayanan Nadar', editeur='PHI', annee=NULL, resume='Les méthodes de base de la statistique.', couverture='couv_08.jpg' WHERE id=8;
UPDATE livres SET titre='Principles of Electrical Machines (3e édition)', auteur='P. C. Sen', editeur='Wiley', annee=NULL, resume='Principes des machines électriques.', couverture='couv_10.jpg' WHERE id=10;
UPDATE livres SET titre='Geometrical and Trigonometric Optics', auteur='E. L. Dereniak, T. D. Dereniak', editeur=NULL, annee=NULL, resume='Optique géométrique et trigonométrique.', couverture='couv_11.jpg' WHERE id=11;
UPDATE livres SET titre='Thermodynamics: Fundamentals and Engineering Applications', auteur='W. C. Reynolds, P. Colonna', editeur=NULL, annee=NULL, resume='Fondements et applications de la thermodynamique.', couverture='couv_12.jpg' WHERE id=12;