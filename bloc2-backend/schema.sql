-- base wakdo_compteur - jules (bloc 2)
-- a importer : mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS wakdo_compteur
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE wakdo_compteur;

-- comptes du personnel (3 roles : admin / cuisine / comptoir)
CREATE TABLE IF NOT EXISTS operateur (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    pseudonyme  VARCHAR(60) NOT NULL UNIQUE,
    mdp_hash    VARCHAR(255) NOT NULL,
    role        ENUM('admin','cuisine','comptoir') NOT NULL,
    cree_le     DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- carte (les plats)
CREATE TABLE IF NOT EXISTS plat (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(120) NOT NULL,
    rubrique    VARCHAR(40) NOT NULL,
    prix        DECIMAL(6,2) NOT NULL,
    image       VARCHAR(255) DEFAULT NULL,
    sortable    TINYINT(1) NOT NULL DEFAULT 1,
    INDEX idx_plat_rubrique (rubrique)
) ENGINE=InnoDB;

-- commandes passees par les clients
-- cycle : arrivee -> lancement -> pret -> cloturee
CREATE TABLE IF NOT EXISTS commande (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    numero      INT NOT NULL,
    formule     ENUM('sur_place','emporter') NOT NULL DEFAULT 'sur_place',
    total       DECIMAL(7,2) NOT NULL,
    etat        ENUM('arrivee','lancement','pret','cloturee') NOT NULL DEFAULT 'arrivee',
    ouverte_le  DATETIME DEFAULT CURRENT_TIMESTAMP,
    soldee_le   DATETIME DEFAULT NULL,
    INDEX idx_commande_etat (etat)
) ENGINE=InnoDB;

-- lignes de detail
CREATE TABLE IF NOT EXISTS commande_ligne (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    commande_id  INT NOT NULL,
    nom          VARCHAR(255) NOT NULL,
    prix         DECIMAL(6,2) NOT NULL,
    quantite     INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_ligne_commande FOREIGN KEY (commande_id) REFERENCES commande(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3 comptes de demo (mdp wakdo123)
INSERT INTO operateur (pseudonyme, mdp_hash, role) VALUES
    ('admin',    '$2y$10$riCKrW30UUj8uucLzEgA1efr2wrZnZGfmkQbZnzD28vzS9NOWftg6', 'admin'),
    ('cuisine',  '$2y$10$riCKrW30UUj8uucLzEgA1efr2wrZnZGfmkQbZnzD28vzS9NOWftg6', 'cuisine'),
    ('comptoir', '$2y$10$riCKrW30UUj8uucLzEgA1efr2wrZnZGfmkQbZnzD28vzS9NOWftg6', 'comptoir');

-- echantillon de carte
INSERT INTO plat (nom, rubrique, prix, image) VALUES
    ('Menu Le 280',       'menus',    8.80,  '/burgers/280.png'),
    ('Menu Big Tasty',    'menus',    10.60, '/burgers/BIG_TASTY_1_VIANDE.png'),
    ('Menu Big Mac',      'menus',    8.00,  '/burgers/BIGMAC.png'),
    ('Moyenne Frite',     'frites',   2.75,  '/frites/MOYENNE_FRITE.png'),
    ('Grande Frite',      'frites',   3.50,  '/frites/GRANDE_FRITE.png'),
    ('Coca Cola',         'boissons', 1.90,  '/boissons/coca-cola.png'),
    ('Eau',               'boissons', 1.00,  '/boissons/eau.png'),
    ('Classic Barbecue',  'sauces',   0.70,  '/sauces/classic-barbecue.png'),
    ('Ketchup',           'sauces',   0.70,  '/sauces/ketchup.png');
