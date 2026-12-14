-- =====================================================================
--  SoundReview - Plateforme de critiques d'albums de musique
--  Script de création de la base MySQL + données de test
--  Compatible MySQL 8 / MariaDB (XAMPP, WAMP, MAMP)
--  Import : phpMyAdmin > Importer, ou  mysql -u root -p < soundreview.sql
-- =====================================================================

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS soundreview;
CREATE DATABASE soundreview CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE soundreview;

-- ---------------------------------------------------------------------
--  Table user
--  role : 1 = utilisateur, 2 = critique, 3 = administrateur
-- ---------------------------------------------------------------------
CREATE TABLE user (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    pseudo    VARCHAR(50)  NOT NULL UNIQUE,
    email     VARCHAR(150) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,          -- hash password_hash(), jamais en clair
    role      INT          NOT NULL DEFAULT 1,
    CONSTRAINT chk_user_role CHECK (role IN (1, 2, 3))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  Table critique
--  epingle : AJOUT (bonus "épingler une critique"), hors schéma imposé
-- ---------------------------------------------------------------------
CREATE TABLE critique (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    titre          VARCHAR(150) NOT NULL,
    contenu        TEXT         NOT NULL,
    note           INT          NOT NULL,
    date_creation  DATE         NOT NULL DEFAULT (CURRENT_DATE),
    id_user        INT          NOT NULL,
    epingle        TINYINT(1)   NOT NULL DEFAULT 0,
    CONSTRAINT chk_critique_note CHECK (note BETWEEN 0 AND 10),
    CONSTRAINT fk_critique_user FOREIGN KEY (id_user)
        REFERENCES user(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  Table categorie (genres musicaux)
-- ---------------------------------------------------------------------
CREATE TABLE categorie (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nom  VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  Table likes (= "Like" du sujet)
--  LIKE est un mot réservé SQL : on nomme la table "likes" pour éviter
--  d'avoir à l'écrire entre `backticks` dans chaque requête.
-- ---------------------------------------------------------------------
CREATE TABLE likes (
    id_user      INT NOT NULL,
    id_critique  INT NOT NULL,
    PRIMARY KEY (id_user, id_critique),       -- un seul like par personne et par critique
    CONSTRAINT fk_likes_user FOREIGN KEY (id_user)
        REFERENCES user(id) ON DELETE CASCADE,
    CONSTRAINT fk_likes_critique FOREIGN KEY (id_critique)
        REFERENCES critique(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  Table critique_categorie (association plusieurs-à-plusieurs)
-- ---------------------------------------------------------------------
CREATE TABLE critique_categorie (
    id_critique   INT NOT NULL,
    id_categorie  INT NOT NULL,
    PRIMARY KEY (id_critique, id_categorie),
    CONSTRAINT fk_cc_critique FOREIGN KEY (id_critique)
        REFERENCES critique(id) ON DELETE CASCADE,
    CONSTRAINT fk_cc_categorie FOREIGN KEY (id_categorie)
        REFERENCES categorie(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================================
--  DONNÉES DE TEST
--  Mot de passe de TOUS les comptes de test : password123
-- =====================================================================

INSERT INTO user (id, pseudo, email, password, role) VALUES
(1, 'admin',      'admin@soundreview.test',  '$2y$10$JNrsIP1cJsb.S7MGqpC/ve16wZWgnFwSuXGppoammyLyXwXfLhg3y', 3),
(2, 'vinylvibes', 'vinyl@soundreview.test',  '$2y$10$JNrsIP1cJsb.S7MGqpC/ve16wZWgnFwSuXGppoammyLyXwXfLhg3y', 2),
(3, 'beatcritic', 'beat@soundreview.test',   '$2y$10$JNrsIP1cJsb.S7MGqpC/ve16wZWgnFwSuXGppoammyLyXwXfLhg3y', 2),
(4, 'jazzlover',  'jazz@soundreview.test',   '$2y$10$JNrsIP1cJsb.S7MGqpC/ve16wZWgnFwSuXGppoammyLyXwXfLhg3y', 2),
(5, 'lecteur1',   'lecteur1@soundreview.test','$2y$10$JNrsIP1cJsb.S7MGqpC/ve16wZWgnFwSuXGppoammyLyXwXfLhg3y', 1),
(6, 'lecteur2',   'lecteur2@soundreview.test','$2y$10$JNrsIP1cJsb.S7MGqpC/ve16wZWgnFwSuXGppoammyLyXwXfLhg3y', 1);

INSERT INTO categorie (id, nom) VALUES
(1, 'Rap'), (2, 'Rock'), (3, 'Jazz'), (4, 'Pop'), (5, 'Électro'),
(6, 'R&B / Soul'), (7, 'Metal'), (8, 'Classique'), (9, 'Reggae'), (10, 'Variété française');

INSERT INTO critique (id, titre, contenu, note, date_creation, id_user, epingle) VALUES
(1, 'Daft Punk - Random Access Memories',
 'Un retour aux instruments live et au disco des années 70. Get Lucky a tout écrasé, mais c''est Touch et Giorgio by Moroder qui montrent l''ambition de l''album.',
 9, '2026-11-02', 2, 1),
(2, 'Kendrick Lamar - To Pimp a Butterfly',
 'Jazz, funk et spoken word au service d''un propos politique très fort. Dense, exigeant, mais chaque écoute révèle quelque chose de nouveau.',
 10, '2026-11-05', 3, 0),
(3, 'Miles Davis - Kind of Blue',
 'La porte d''entrée idéale vers le jazz modal. So What et Blue in Green restent d''une modernité étonnante.',
 10, '2026-11-08', 4, 0),
(4, 'Radiohead - OK Computer',
 'Guitares, angoisse technologique et mélodies imparables. Paranoid Android est un sommet du rock des années 90.',
 9, '2026-11-10', 2, 0),
(5, 'Stromae - Multitude',
 'Plus de sonorités du monde, des textes toujours aussi justes. Un peu moins de tubes que Racine carrée, mais plus cohérent.',
 7, '2026-11-15', 3, 0),
(6, 'Metallica - Master of Puppets',
 'Riffs monumentaux et morceaux longs sans temps mort. Un classique du thrash metal.',
 8, '2026-11-20', 4, 0),
(7, 'Frank Ocean - Blonde',
 'Minimaliste, intime, parfois déroutant. Nights coupe l''album en deux de façon géniale.',
 9, '2026-12-01', 2, 0),
(8, 'Bob Marley & The Wailers - Exodus',
 'Une face politique, une face amoureuse : l''album qui résume le mieux Marley.',
 8, '2026-12-03', 3, 0);

INSERT INTO critique_categorie (id_critique, id_categorie) VALUES
(1, 5), (1, 4),
(2, 1), (2, 3),
(3, 3),
(4, 2),
(5, 4), (5, 10), (5, 5),
(6, 7), (6, 2),
(7, 6), (7, 4),
(8, 9);

INSERT INTO likes (id_user, id_critique) VALUES
(5, 1), (5, 2), (5, 3),
(6, 1), (6, 4), (6, 7),
(2, 2), (3, 1), (4, 2);

-- =====================================================================
--  REQUÊTES UTILES (exemples pour le back)
-- =====================================================================
-- Listing des critiques avec auteur, nombre de likes et catégories
-- (critiques épinglées en premier) :
--
-- SELECT c.id, c.titre, c.note, c.date_creation, c.epingle, u.pseudo,
--        COUNT(DISTINCT l.id_user) AS nb_likes,
--        GROUP_CONCAT(DISTINCT cat.nom ORDER BY cat.nom SEPARATOR ', ') AS categories
-- FROM critique c
-- JOIN user u                     ON u.id = c.id_user
-- LEFT JOIN likes l               ON l.id_critique = c.id
-- LEFT JOIN critique_categorie cc ON cc.id_critique = c.id
-- LEFT JOIN categorie cat         ON cat.id = cc.id_categorie
-- GROUP BY c.id
-- ORDER BY c.epingle DESC, c.date_creation DESC;
