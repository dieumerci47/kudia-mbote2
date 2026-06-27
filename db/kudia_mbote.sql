-- ============================================================
--  KUDIA MBOTÉ  —  Base de données du restaurant
--  Le goût du Congo à votre table
-- ------------------------------------------------------------
--  Fichier prêt à importer dans MySQL / MariaDB (phpMyAdmin).
--  Import :  phpMyAdmin > Importer > choisir ce fichier
--  ou en ligne de commande :  mysql -u root -p < kudia_mbote.sql
--  Encodage : UTF-8 (utf8mb4) · Moteur : InnoDB (clés étrangères)
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
--  Base de données
-- ------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS kudia_mbote1
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE kudia_mbote1;

-- ============================================================
--  TABLE : categories
--  Familles de plats (Plats, Poissons, Grillades, Végé…)
-- ============================================================
DROP TABLE IF EXISTS categories;
CREATE TABLE categories (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  nom       VARCHAR(50)  NOT NULL,
  slug      VARCHAR(60)  NOT NULL,
  UNIQUE KEY uq_categorie_nom (nom),
  UNIQUE KEY uq_categorie_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE : utilisateurs
--  Clients du site + comptes administrateurs
--  ⚠️ mot_de_passe = hash produit par password_hash() en PHP
-- ============================================================
DROP TABLE IF EXISTS utilisateurs;
CREATE TABLE utilisateurs (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  nom              VARCHAR(80)  NOT NULL,
  prenom           VARCHAR(80)  NOT NULL,
  email            VARCHAR(150) NOT NULL,
  mot_de_passe     VARCHAR(255) NOT NULL,
  telephone        VARCHAR(30)  DEFAULT NULL,
  role             ENUM('client','admin') NOT NULL DEFAULT 'client',
  date_inscription DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_utilisateur_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE : plats
--  Catalogue de la carte (lié à une catégorie)
-- ============================================================
DROP TABLE IF EXISTS plats;
CREATE TABLE plats (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  categorie_id INT          NOT NULL,
  nom          VARCHAR(150) NOT NULL,
  description  TEXT         DEFAULT NULL,
  prix         INT          NOT NULL,                 -- en FCFA (entier)
  image        VARCHAR(255) DEFAULT NULL,
  note         DECIMAL(2,1) NOT NULL DEFAULT 0.0,     -- note moyenne 0.0 – 5.0
  nb_avis      INT          NOT NULL DEFAULT 0,
  populaire    TINYINT(1)   NOT NULL DEFAULT 0,
  disponible   TINYINT(1)   NOT NULL DEFAULT 1,
  cree_le      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_plat_categorie (categorie_id),
  CONSTRAINT fk_plat_categorie
    FOREIGN KEY (categorie_id) REFERENCES categories (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE : commandes
--  Une commande = un ticket. Le détail est dans details_commande.
--  utilisateur_id NULL autorisé = commande en tant qu'invité.
-- ============================================================
DROP TABLE IF EXISTS commandes;
CREATE TABLE commandes (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  numero           VARCHAR(20)  NOT NULL,             -- ex : KM-481200
  utilisateur_id   INT          DEFAULT NULL,
  nom_client       VARCHAR(120) NOT NULL,
  telephone        VARCHAR(30)  NOT NULL,
  type_commande    ENUM('livraison','surplace') NOT NULL DEFAULT 'livraison',
  adresse_livraison VARCHAR(255) DEFAULT NULL,
  sous_total       INT          NOT NULL DEFAULT 0,
  frais_livraison  INT          NOT NULL DEFAULT 0,
  total            INT          NOT NULL DEFAULT 0,
  statut           ENUM('nouvelle','en_preparation','livree','annulee') NOT NULL DEFAULT 'nouvelle',
  date_commande    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_commande_numero (numero),
  KEY idx_commande_utilisateur (utilisateur_id),
  CONSTRAINT fk_commande_utilisateur
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs (id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE : details_commande
--  Lignes d'une commande (plat + quantité + prix au moment T)
-- ============================================================
DROP TABLE IF EXISTS details_commande;
CREATE TABLE details_commande (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  commande_id    INT NOT NULL,
  plat_id        INT NOT NULL,
  quantite       INT NOT NULL DEFAULT 1,
  prix_unitaire  INT NOT NULL,                        -- prix figé à la commande
  KEY idx_detail_commande (commande_id),
  KEY idx_detail_plat (plat_id),
  CONSTRAINT fk_detail_commande
    FOREIGN KEY (commande_id) REFERENCES commandes (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detail_plat
    FOREIGN KEY (plat_id) REFERENCES plats (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE : reservations
--  Réservations de table (clients connectés ou invités)
-- ============================================================
DROP TABLE IF EXISTS reservations;
CREATE TABLE reservations (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  utilisateur_id   INT          DEFAULT NULL,
  nom              VARCHAR(120) NOT NULL,
  telephone        VARCHAR(30)  NOT NULL,
  date_reservation DATE         NOT NULL,
  heure            TIME         NOT NULL,
  nb_personnes     INT          NOT NULL DEFAULT 2,
  note             TEXT         DEFAULT NULL,          -- demande particulière
  statut           ENUM('en_attente','confirmee','refusee','annulee') NOT NULL DEFAULT 'en_attente',
  date_creation    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_resa_utilisateur (utilisateur_id),
  CONSTRAINT fk_resa_utilisateur
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs (id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE : avis
--  Avis et notes des clients sur les plats (modérés en admin)
-- ============================================================
DROP TABLE IF EXISTS avis;
CREATE TABLE avis (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  plat_id        INT NOT NULL,
  utilisateur_id INT DEFAULT NULL,
  nom_client     VARCHAR(120) DEFAULT NULL,
  note           TINYINT NOT NULL,                     -- 1 à 5
  commentaire    TEXT DEFAULT NULL,
  statut         ENUM('en_attente','approuve','rejete') NOT NULL DEFAULT 'en_attente',
  date_avis      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_avis_plat (plat_id),
  KEY idx_avis_utilisateur (utilisateur_id),
  CONSTRAINT fk_avis_plat
    FOREIGN KEY (plat_id) REFERENCES plats (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_avis_utilisateur
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs (id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT chk_avis_note CHECK (note BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE : messages
--  Messages reçus via le formulaire de contact
-- ============================================================
DROP TABLE IF EXISTS messages;
CREATE TABLE messages (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nom         VARCHAR(80)  NOT NULL,
  prenom      VARCHAR(80)  DEFAULT NULL,
  email       VARCHAR(150) NOT NULL,
  telephone   VARCHAR(30)  DEFAULT NULL,
  sujet       VARCHAR(120) DEFAULT NULL,
  message     TEXT         NOT NULL,
  lu          TINYINT(1)   NOT NULL DEFAULT 0,
  date_envoi  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  ============   DONNÉES DE DÉMARRAGE (SEED)   ============
-- ============================================================

-- ---- Catégories ----
INSERT INTO categories (id, nom, slug) VALUES
  (1, 'Plats',            'plats'),
  (2, 'Poissons',         'poissons'),
  (3, 'Grillades',        'grillades'),
  (4, 'Végé',             'vege'),
  (5, 'Accompagnements',  'accompagnements');

-- ---- Utilisateurs ----
-- Le hash ci-dessous correspond au mot de passe « password » (bcrypt).
-- Remplace-le en production par un hash généré via password_hash().
INSERT INTO utilisateurs (id, nom, prenom, email, mot_de_passe, telephone, role, date_inscription) VALUES
  (1, 'Admin',   'Kudia',  'admin@kudia-mbote.cg',      '$2y$10$e0NRSiQy7kZ4nQ8oQ8E0/.GQbY7jvJ8b1mZ4lF2kqQ0qX9zRl1bGm', '+242 06 000 0000', 'admin',  '2026-01-05 09:00:00'),
  (2, 'Moulaka', 'Prince', 'prince.moulaka@email.com',  '$2y$10$e0NRSiQy7kZ4nQ8oQ8E0/.GQbY7jvJ8b1mZ4lF2kqQ0qX9zRl1bGm', '+242 06 111 0000', 'client', '2026-06-01 14:20:00'),
  (3, 'Kibou',   'Sandra', 'sandra.k@email.com',        '$2y$10$e0NRSiQy7kZ4nQ8oQ8E0/.GQbY7jvJ8b1mZ4lF2kqQ0qX9zRl1bGm', '+242 05 222 0000', 'client', '2026-06-03 18:45:00'),
  (4, 'Tati',    'Michel', 'michel.t@email.com',        '$2y$10$e0NRSiQy7kZ4nQ8oQ8E0/.GQbY7jvJ8b1mZ4lF2kqQ0qX9zRl1bGm', '+242 06 333 0000', 'client', '2026-06-07 11:30:00');

-- ---- Plats (la carte) ----
INSERT INTO plats (id, categorie_id, nom, description, prix, image, note, nb_avis, populaire, disponible) VALUES
  (1, 1, 'Poulet rôti & riz aux épices',        'Poulet entier rôti aux épices du pays, servi sur riz parfumé et légumes croquants.', 4500, 'images/riz_compose.jpg',      4.8, 42, 1, 1),
  (2, 2, 'Poisson braisé & riz rouge',          'Tilapia braisé à la flamme, oignons marinés, riz rouge maison et citron vert.',     5000, 'images/poisson_riz.jpg',      4.9, 67, 1, 1),
  (3, 1, 'Saka-Saka, riz & banane',             'Feuilles de manioc pilées mijotées, riz blanc et banane plantain mûre.',            3000, 'images/riz_saka.jpg',         4.7, 38, 1, 1),
  (4, 4, 'Madesu (haricots à l''huile rouge)',  'Haricots blancs mijotés à l''huile de palme, tomate et épices douces.',             2000, 'images/haricot.jpg',          4.5, 21, 0, 1),
  (5, 3, 'Brochettes de bœuf grillées',         'Brochettes de bœuf marinées, poivrons grillés et sauce pili-pili maison.',          3500, 'images/brochette.jpg',        4.8, 55, 1, 1),
  (6, 1, 'Mfumbwa sauce arachide',              'Feuilles de mfumbwa à la pâte d''arachide, poisson fumé et piment frais.',          3500, 'images/trois_pieces.jpg',     4.6, 29, 0, 1),
  (7, 1, 'Poulet & banane plantain',            'Poulet sauté, banane plantain dorée et légumes de saison.',                         4000, 'images/banane_poulet.jpg',    4.7, 33, 0, 1),
  (8, 1, 'Poulet sauce & riz',                  'Poulet en sauce tomate épicée, riz blanc et oignons fondants.',                     4000, 'images/poulet_sauce_riz.jpg', 4.6, 26, 0, 1),
  (9, 1, 'Riz composé du chef',                 'Riz sauté à la viande, petits pois et légumes — la recette de la maison.',          3500, 'images/riz_viande.jpg',       4.5, 19, 0, 1),
  (10, 5, 'Banane braisée (Aloko)',             'Bananes plantain braisées, légèrement caramélisées. Parfait en accompagnement.',    1500, 'images/banane_braise.jpg',    4.4, 17, 0, 1),
  (11, 4, 'Riz & salade fraîche',               'Riz parfumé, salade de crudités et vinaigrette maison.',                            2500, 'images/riz_salade.jpg',       4.3, 14, 0, 1),
  (12, 2, 'Bouillon de poisson',                'Bouillon de poisson relevé, légumes du marché et épices traditionnelles.',          3000, 'images/boullon.jpg',          4.6, 22, 0, 1);

-- ---- Commandes ----
INSERT INTO commandes (id, numero, utilisateur_id, nom_client, telephone, type_commande, adresse_livraison, sous_total, frais_livraison, total, statut, date_commande) VALUES
  (1, 'KM-481200', 2, 'Prince M.', '+242 06 111 0000', 'livraison', 'Quartier Bacongo, Brazzaville', 12000, 1000, 13000, 'livree',         '2026-06-12 19:15:00'),
  (2, 'KM-479018', 3, 'Sandra K.', '+242 05 222 0000', 'surplace',  NULL,                            4500,     0,  4500, 'en_preparation', '2026-06-05 12:40:00'),
  (3, 'KM-476552', 4, 'Michel T.', '+242 06 333 0000', 'livraison', 'Quartier Poto-Poto, Brazzaville', 20000, 1000, 21000, 'nouvelle',     '2026-06-15 20:05:00');

-- ---- Détails des commandes ----
INSERT INTO details_commande (commande_id, plat_id, quantite, prix_unitaire) VALUES
  (1, 2, 1, 5000),   -- Poisson braisé
  (1, 5, 2, 3500),   -- Brochettes x2
  (2, 3, 1, 3000),   -- Saka-Saka
  (2, 10, 1, 1500),  -- Aloko
  (3, 1, 2, 4500),   -- Poulet rôti x2
  (3, 6, 1, 3500),   -- Mfumbwa
  (3, 7, 1, 4000),   -- Poulet & banane
  (3, 11, 1, 2500);  -- Riz & salade

-- ---- Réservations ----
INSERT INTO reservations (utilisateur_id, nom, telephone, date_reservation, heure, nb_personnes, note, statut) VALUES
  (2, 'Prince Moulaka', '+242 06 111 0000', '2026-06-20', '20:00:00', 4, 'Table en terrasse si possible.', 'confirmee'),
  (NULL, 'Léa Ngoma',   '+242 05 222 0000', '2026-06-28', '13:00:00', 2, NULL,                              'en_attente'),
  (NULL, 'David Kibou', '+242 06 333 0000', '2026-06-30', '21:00:00', 6, 'Anniversaire.',                   'en_attente');

-- ---- Avis ----
INSERT INTO avis (plat_id, utilisateur_id, nom_client, note, commentaire, statut) VALUES
  (2, 3, 'Sandra M.', 5, 'Une explosion de saveurs, je recommande !',           'approuve'),
  (5, 4, 'Michel T.', 5, 'Équilibre parfait entre tradition et modernité.',     'approuve'),
  (3, NULL, 'Léa N.', 4, 'Très bon et copieux, service accueillant.',           'en_attente');

-- ---- Messages de contact ----
INSERT INTO messages (nom, prenom, email, telephone, sujet, message, lu) VALUES
  ('Mabiala', 'Sandra', 'sandra@email.com', '+242 06 123 0000', 'Réservation de groupe', 'Bonjour, je souhaite réserver pour 15 personnes le 30 juin. Avez-vous une salle privée ?', 0),
  ('Okemba',  'Jean',   'jean.o@email.com',  NULL,              'Question générale',     'Proposez-vous des plats végétariens ? Merci d''avance.', 0),
  ('N.',      'Carine', 'carine@email.com',  NULL,              'Réclamation',           'Ma commande d''hier est arrivée en retard, sinon les plats étaient excellents !', 1);

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
--  Fin du script — base « kudia_mbote » prête à l'emploi.
-- ============================================================
