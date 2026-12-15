-- =====================================================================
--  DISCOUNTRY - Script de création de la base (v3, 30/11/2026)
--  Groupe G4E - APP Informatique ISEP
--
--  Compatible XAMPP (MariaDB 10.4+) et PhpMyAdmin.
--  22 tables : 16 entités du MCD + 6 tables nées des associations.
--
--  Le script peut être relancé : il supprime d'abord les anciennes tables.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS discountry
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE discountry;

-- On coupe la vérification des clés étrangères le temps de tout supprimer,
-- sinon MariaDB refuse de supprimer une table dont une autre dépend.
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS signalement, journal_moderation, message_contact, page, faq,
  revendique, favori, evalue, qualifie, lieu_type, photo_lieu, lieu, etiquette,
  type_lieu, accorde, permission, utilisateur, role, quartier, photo_ville,
  ville, region;
SET FOREIGN_KEY_CHECKS = 1;


-- =====================================================================
--  1. GÉOGRAPHIE
-- =====================================================================

CREATE TABLE region (
  id_region  INT AUTO_INCREMENT PRIMARY KEY,
  nom        VARCHAR(100) NOT NULL UNIQUE
) ENGINE = InnoDB;

CREATE TABLE ville (
  id_ville     INT AUTO_INCREMENT PRIMARY KEY,
  nom          VARCHAR(100) NOT NULL,
  code_insee   CHAR(5) NOT NULL UNIQUE,      -- identifiant officiel : distingue deux villes de même nom
  description  TEXT NULL,
  publiee      BOOLEAN NOT NULL DEFAULT FALSE, -- invisible tant que l'admin ne l'a pas complétée (spec §2.4)
  latitude     DECIMAL(9,6) NULL,            -- centre de la ville : où se place la carte à l'ouverture
  longitude    DECIMAL(9,6) NULL,
  id_region    INT NOT NULL,
  -- RESTRICT : on ne peut pas supprimer une région qui contient encore des villes.
  FOREIGN KEY (id_region) REFERENCES region(id_region) ON DELETE RESTRICT,
  -- Même règle que pour lieu : les deux coordonnées ou aucune (voir le piège du NULL plus bas).
  CONSTRAINT chk_ville_coordonnees CHECK (
    (latitude IS NULL AND longitude IS NULL)
    OR (latitude IS NOT NULL AND longitude IS NOT NULL
        AND latitude BETWEEN -90 AND 90 AND longitude BETWEEN -180 AND 180)
  )
) ENGINE = InnoDB;

CREATE TABLE photo_ville (
  id_photo  INT AUTO_INCREMENT PRIMARY KEY,
  chemin    VARCHAR(255) NOT NULL UNIQUE,  -- chemin du fichier, jamais l'image elle-même
  ordre     SMALLINT NOT NULL DEFAULT 0,   -- ordre dans le carrousel
  legende   VARCHAR(255) NULL,
  id_ville  INT NOT NULL,
  -- CASCADE : si la ville disparaît, ses photos n'ont plus de sens.
  FOREIGN KEY (id_ville) REFERENCES ville(id_ville) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE quartier (
  id_quartier  INT AUTO_INCREMENT PRIMARY KEY,
  nom          VARCHAR(100) NOT NULL,
  id_ville     INT NOT NULL,
  UNIQUE (id_ville, nom),                    -- pas deux « Vieux-Lyon » dans la même ville
  FOREIGN KEY (id_ville) REFERENCES ville(id_ville) ON DELETE CASCADE
) ENGINE = InnoDB;


-- =====================================================================
--  2. UTILISATEURS ET DROITS
-- =====================================================================

CREATE TABLE role (
  id_role  INT AUTO_INCREMENT PRIMARY KEY,
  code     VARCHAR(30) NOT NULL UNIQUE,      -- utilisé par le PHP : if ($role === 'moderateur')
  libelle  VARCHAR(50) NOT NULL              -- affiché à l'écran : « Modérateur »
) ENGINE = InnoDB;

CREATE TABLE permission (
  id_permission  INT AUTO_INCREMENT PRIMARY KEY,
  code           VARCHAR(50) NOT NULL UNIQUE,
  libelle        VARCHAR(100) NOT NULL
) ENGINE = InnoDB;

-- Association plusieurs-à-plusieurs : un rôle a plusieurs permissions,
-- une permission est donnée à plusieurs rôles.
CREATE TABLE accorde (
  id_role        INT NOT NULL,
  id_permission  INT NOT NULL,
  PRIMARY KEY (id_role, id_permission),      -- la même paire ne peut pas exister deux fois
  FOREIGN KEY (id_role)       REFERENCES role(id_role)             ON DELETE CASCADE,
  FOREIGN KEY (id_permission) REFERENCES permission(id_permission) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE utilisateur (
  id_utilisateur     INT AUTO_INCREMENT PRIMARY KEY,
  nom                VARCHAR(100) NOT NULL,
  prenom             VARCHAR(100) NOT NULL,
  pseudo             VARCHAR(50)  NOT NULL UNIQUE,
  email              VARCHAR(255) NOT NULL UNIQUE,
  mot_de_passe       VARCHAR(255) NOT NULL,  -- résultat de password_hash(), jamais le mot de passe en clair
  avatar             VARCHAR(255) NULL,      -- chemin du fichier
  date_inscription   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  email_verifie_le   DATETIME NULL,          -- NULL tant que l'e-mail n'est pas confirmé
  actif              BOOLEAN NOT NULL DEFAULT TRUE,  -- FALSE = compte fermé définitivement (ses avis restent, anonymisés)
  fin_suspension     DATETIME NULL,          -- NULL = pas suspendu ; date future = suspendu jusque-là
  nb_echecs_connexion     SMALLINT UNSIGNED NOT NULL DEFAULT 0, -- mots de passe faux a la suite, remis a 0 des qu'une connexion reussit
  dernier_echec_connexion DATETIME NULL,     -- heure du dernier mot de passe faux, pour calculer l'attente
  derniere_connexion      DATETIME NULL,     -- derniere connexion reussie (remplie aussi a l'inscription) ; reperage des comptes inactifs depuis 3 ans (CGU)
  -- Mot de passe oublié : on stocke l'EMPREINTE du jeton (hash('sha256', ...)), pas le jeton.
  -- Même logique que le mot de passe : si la base fuit, les jetons volés sont inutilisables.
  jeton_reinit_hash  CHAR(64) NULL,
  jeton_reinit_expire_le DATETIME NULL,
  id_role            INT NOT NULL,
  FOREIGN KEY (id_role) REFERENCES role(id_role) ON DELETE RESTRICT,
  -- Un jeton sans date d'expiration (ou l'inverse) n'a pas de sens.
  CONSTRAINT chk_jeton_complet CHECK (
    (jeton_reinit_hash IS NULL AND jeton_reinit_expire_le IS NULL)
    OR (jeton_reinit_hash IS NOT NULL AND jeton_reinit_expire_le IS NOT NULL)
  )
) ENGINE = InnoDB;


-- =====================================================================
--  3. LIEUX
-- =====================================================================

CREATE TABLE type_lieu (
  id_type  INT AUTO_INCREMENT PRIMARY KEY,
  libelle  VARCHAR(30) NOT NULL UNIQUE       -- Manger, Voir, Faire, Sortir
) ENGINE = InnoDB;

CREATE TABLE etiquette (
  id_etiquette  INT AUTO_INCREMENT PRIMARY KEY,
  libelle       VARCHAR(50) NOT NULL UNIQUE  -- terrasse, pas cher, vue... (chargées par l'équipe)
) ENGINE = InnoDB;

CREATE TABLE lieu (
  id_lieu        INT AUTO_INCREMENT PRIMARY KEY,
  nom            VARCHAR(150) NOT NULL,
  -- VARCHAR + CHECK plutôt qu'ENUM : si XAMPP n'est pas en mode strict, un ENUM
  -- remplace une valeur interdite par '' sans erreur ; le CHECK, lui, la refuse toujours.
  statut         VARCHAR(10) NOT NULL,
  -- FALSE = masqué par un modérateur (ex. une pépite devenue mauvaise, UC-04).
  -- Le lieu reste en base avec ses avis ; on peut le réafficher plus tard.
  -- Le site n'affiche que les lieux « decision = 'valide' ET actif = TRUE ».
  actif          BOOLEAN NOT NULL DEFAULT TRUE,
  adresse        VARCHAR(255) NOT NULL,
  description    TEXT NULL,
  conseil        TEXT NULL,                  -- facultatif ; écrit par le proposeur, retouchable par le modérateur
  prix           VARCHAR(50)  NULL,          -- texte libre : « Gratuit », « 12-20 € »
  horaires       VARCHAR(255) NULL,          -- texte libre en v1 : « Mar-Dim 10h-18h »
  lien_officiel  VARCHAR(255) NULL,          -- site officiel ou page de réservation
  -- DECIMAL et pas FLOAT : DECIMAL garde la valeur exacte. 6 décimales = environ 10 cm.
  latitude       DECIMAL(9,6) NULL,
  longitude      DECIMAL(9,6) NULL,
  -- Modération : l'ÉTAT ACTUEL. L'historique complet est dans journal_moderation.
  decision       VARCHAR(10) NOT NULL DEFAULT 'en_attente',
  date_decision  DATETIME NULL,
  motif          VARCHAR(255) NULL,
  id_ville       INT NOT NULL,
  id_quartier    INT NULL,                   -- un lieu peut n'être dans aucun quartier
  id_proposeur   INT NULL,                   -- NULL pour les lieux ajoutés par l'équipe (« propose »)
  id_moderateur  INT NULL,                   -- qui a tranché (« décide »)
  FOREIGN KEY (id_ville)      REFERENCES ville(id_ville)             ON DELETE RESTRICT,
  FOREIGN KEY (id_quartier)   REFERENCES quartier(id_quartier)       ON DELETE SET NULL,
  -- SET NULL : si le compte de Sarah est supprimé, son lieu reste en ligne.
  FOREIGN KEY (id_proposeur)  REFERENCES utilisateur(id_utilisateur) ON DELETE SET NULL,
  -- RESTRICT : un modérateur qui a décidé ne peut pas être supprimé (on le désactive).
  FOREIGN KEY (id_moderateur) REFERENCES utilisateur(id_utilisateur) ON DELETE RESTRICT,
  -- Les deux coordonnées vont ensemble. Attention au piège du NULL : sans les
  -- « IS NOT NULL », « longitude BETWEEN ... » vaut INCONNU quand la longitude
  -- est vide, et un CHECK laisse passer l'inconnu.
  CONSTRAINT chk_lieu_coordonnees CHECK (
    (latitude IS NULL AND longitude IS NULL)
    OR (latitude IS NOT NULL AND longitude IS NOT NULL
        AND latitude BETWEEN -90 AND 90 AND longitude BETWEEN -180 AND 180)
  ),
  -- Le cœur de la modération, vérifié par la base elle-même :
  --  en attente -> personne n'a décidé ;
  --  validé     -> on sait qui et quand ;
  --  refusé     -> on sait qui, quand, ET pourquoi (règle de gestion n°6).
  CONSTRAINT chk_lieu_statut CHECK (statut IN ('celebre', 'pepite')),
  CONSTRAINT chk_lieu_decision CHECK (
    (decision = 'en_attente' AND id_moderateur IS NULL AND date_decision IS NULL)
    OR (decision = 'valide' AND id_moderateur IS NOT NULL AND date_decision IS NOT NULL)
    OR (decision = 'refuse' AND id_moderateur IS NOT NULL AND date_decision IS NOT NULL
        AND motif IS NOT NULL)
  )
) ENGINE = InnoDB;

-- Un lieu a au moins un type, et peut en avoir plusieurs (un marché = Manger + Voir).
-- Le « au moins 1 » se vérifie en PHP : une clé étrangère ne sait pas compter.
CREATE TABLE lieu_type (
  id_lieu  INT NOT NULL,
  id_type  INT NOT NULL,
  PRIMARY KEY (id_lieu, id_type),
  FOREIGN KEY (id_lieu) REFERENCES lieu(id_lieu)      ON DELETE CASCADE,
  FOREIGN KEY (id_type) REFERENCES type_lieu(id_type) ON DELETE RESTRICT
) ENGINE = InnoDB;

CREATE TABLE qualifie (
  id_lieu       INT NOT NULL,
  id_etiquette  INT NOT NULL,
  PRIMARY KEY (id_lieu, id_etiquette),
  FOREIGN KEY (id_lieu)      REFERENCES lieu(id_lieu)           ON DELETE CASCADE,
  FOREIGN KEY (id_etiquette) REFERENCES etiquette(id_etiquette) ON DELETE CASCADE
) ENGINE = InnoDB;

-- Le fichier est rangé dans uploads/lieux/{id_lieu}/ ; la table dit lequel,
-- dans quel ordre, qui l'a posté, et s'il est masqué.
CREATE TABLE photo_lieu (
  id_photo        INT AUTO_INCREMENT PRIMARY KEY,
  chemin          VARCHAR(255) NOT NULL UNIQUE,
  ordre           SMALLINT NOT NULL DEFAULT 0,
  visible         BOOLEAN NOT NULL DEFAULT TRUE, -- FALSE = masquée par un modérateur après signalement
  id_lieu         INT NOT NULL,
  id_utilisateur  INT NULL,                       -- qui l'a postée (NULL = l'équipe)
  FOREIGN KEY (id_lieu)        REFERENCES lieu(id_lieu)               ON DELETE CASCADE,
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE SET NULL
) ENGINE = InnoDB;


-- =====================================================================
--  4. COMMUNAUTÉ (associations utilisateur <-> lieu)
-- =====================================================================

-- Classe-association « Évalue ».
-- La clé (id_utilisateur, id_lieu) impose UN SEUL AVIS par membre et par lieu
-- (règle de gestion n°3) : un deuxième INSERT est refusé par la base.
CREATE TABLE evalue (
  id_utilisateur  INT NOT NULL,
  id_lieu         INT NOT NULL,
  note            TINYINT NOT NULL,
  commentaire     TEXT NULL,
  date_visite     DATE NULL,
  date_avis       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  reponse         TEXT NULL,                  -- réponse du commerçant
  visible         BOOLEAN NOT NULL DEFAULT TRUE,
  PRIMARY KEY (id_utilisateur, id_lieu),
  -- RESTRICT : les comptes ne sont pas supprimés mais désactivés,
  -- pour que les avis restent (anonymisés), règle de gestion n°7.
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE RESTRICT,
  FOREIGN KEY (id_lieu)        REFERENCES lieu(id_lieu)               ON DELETE CASCADE,
  CONSTRAINT chk_note CHECK (note BETWEEN 1 AND 5)
) ENGINE = InnoDB;

CREATE TABLE favori (
  id_utilisateur  INT NOT NULL,
  id_lieu         INT NOT NULL,
  PRIMARY KEY (id_utilisateur, id_lieu),
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
  FOREIGN KEY (id_lieu)        REFERENCES lieu(id_lieu)               ON DELETE CASCADE
) ENGINE = InnoDB;

-- Classe-association « Revendique » : « ce lieu est le mien ».
-- Même logique de décision que pour lieu.
CREATE TABLE revendique (
  id_utilisateur  INT NOT NULL,               -- le commerçant qui demande
  id_lieu         INT NOT NULL,
  statut          VARCHAR(10) NOT NULL DEFAULT 'en_attente',
  preuve          VARCHAR(255) NOT NULL,      -- chemin du justificatif
  date_demande    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_decision   DATETIME NULL,
  motif           VARCHAR(255) NULL,
  id_moderateur   INT NULL,                   -- qui a tranché (« tranche »)
  PRIMARY KEY (id_utilisateur, id_lieu),
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
  FOREIGN KEY (id_lieu)        REFERENCES lieu(id_lieu)               ON DELETE CASCADE,
  FOREIGN KEY (id_moderateur)  REFERENCES utilisateur(id_utilisateur) ON DELETE RESTRICT,
  CONSTRAINT chk_revendique_decision CHECK (
    (statut = 'en_attente' AND id_moderateur IS NULL AND date_decision IS NULL)
    OR (statut = 'acceptee' AND id_moderateur IS NOT NULL AND date_decision IS NOT NULL)
    OR (statut = 'refusee' AND id_moderateur IS NOT NULL AND date_decision IS NOT NULL
        AND motif IS NOT NULL)
  )
) ENGINE = InnoDB;


-- =====================================================================
--  5. MODÉRATION
-- =====================================================================

-- L'HISTORIQUE de toutes les décisions (règle de gestion n°5).
-- Règle d'usage : on n'y fait que des INSERT, jamais d'UPDATE ni de DELETE.
CREATE TABLE journal_moderation (
  id_journal            INT AUTO_INCREMENT PRIMARY KEY,
  action                VARCHAR(30) NOT NULL,
  motif                 VARCHAR(255) NULL,
  date_action           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  id_moderateur         INT NOT NULL,         -- qui
  id_lieu               INT NULL,             -- sur quel lieu, si l'action en concerne un
  id_utilisateur_cible  INT NULL,             -- sur quel membre, si l'action en concerne un
  FOREIGN KEY (id_moderateur)        REFERENCES utilisateur(id_utilisateur) ON DELETE RESTRICT,
  FOREIGN KEY (id_lieu)              REFERENCES lieu(id_lieu)               ON DELETE SET NULL,
  FOREIGN KEY (id_utilisateur_cible) REFERENCES utilisateur(id_utilisateur) ON DELETE SET NULL,
  CONSTRAINT chk_journal_action CHECK (action IN (
    'valider_lieu', 'refuser_lieu', 'desactiver_lieu', 'reactiver_lieu', 'garder_statut',
    'modifier_lieu', 'masquer_avis', 'masquer_photo', 'laisser_contenu',
    'suspendre_membre', 'accepter_revendication', 'refuser_revendication'
  )),
  INDEX idx_journal_date (date_action)       -- l'admin filtre et trie par date
) ENGINE = InnoDB;

-- Un membre signale un lieu, un avis ou une photo.
--  - id_lieu seul               -> c'est le lieu qui est signalé ;
--  - id_lieu + id_photo         -> c'est cette photo ;
--  - id_lieu + id_auteur_avis   -> c'est l'avis de cet auteur sur ce lieu.
CREATE TABLE signalement (
  id_signalement    INT AUTO_INCREMENT PRIMARY KEY,
  motif             VARCHAR(255) NOT NULL,
  date_signalement  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  traite            BOOLEAN NOT NULL DEFAULT FALSE,
  id_signaleur      INT NOT NULL,
  id_lieu           INT NOT NULL,
  id_photo          INT NULL,
  id_auteur_avis    INT NULL,
  FOREIGN KEY (id_signaleur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
  FOREIGN KEY (id_lieu)      REFERENCES lieu(id_lieu)               ON DELETE CASCADE,
  FOREIGN KEY (id_photo)     REFERENCES photo_lieu(id_photo)        ON DELETE CASCADE,
  -- Clé étrangère composée : un avis est identifié par (auteur, lieu).
  -- Si id_auteur_avis est NULL, la base ne vérifie rien : c'est voulu.
  FOREIGN KEY (id_auteur_avis, id_lieu) REFERENCES evalue(id_utilisateur, id_lieu) ON DELETE CASCADE,
  -- On signale UNE chose à la fois : jamais une photo ET un avis.
  CONSTRAINT chk_signalement_cible CHECK (NOT (id_photo IS NOT NULL AND id_auteur_avis IS NOT NULL))
) ENGINE = InnoDB;


-- =====================================================================
--  6. CONTENUS DU SITE (gérés depuis le backoffice, sans toucher au code)
-- =====================================================================

CREATE TABLE faq (
  id_faq    INT AUTO_INCREMENT PRIMARY KEY,
  question  VARCHAR(255) NOT NULL,
  reponse   TEXT NOT NULL,
  ordre     SMALLINT NOT NULL DEFAULT 0
) ENGINE = InnoDB;

-- CGU et mentions légales ont la même structure : une seule table suffit.
CREATE TABLE page (
  id_page   INT AUTO_INCREMENT PRIMARY KEY,
  code      VARCHAR(30) NOT NULL UNIQUE,     -- 'cgu' ou 'mentions_legales'
  titre     VARCHAR(150) NOT NULL,
  contenu   TEXT NOT NULL,
  date_maj  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB;

-- nom et email sont toujours remplis (pré-remplis si la personne est connectée),
-- pour que l'admin lise tous les messages de la même façon.
CREATE TABLE message_contact (
  id_message      INT AUTO_INCREMENT PRIMARY KEY,
  nom             VARCHAR(100) NOT NULL,
  email           VARCHAR(255) NOT NULL,
  sujet           VARCHAR(150) NOT NULL,
  message         TEXT NOT NULL,
  date_envoi      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  lu              BOOLEAN NOT NULL DEFAULT FALSE,
  id_utilisateur  INT NULL,                  -- NULL si c'est un visiteur sans compte
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE SET NULL
) ENGINE = InnoDB;


-- =====================================================================
--  7. DONNÉES DE DÉPART (indispensables au fonctionnement du site)
-- =====================================================================

-- Pas de rôle « visiteur » : un visiteur n'a pas de compte, donc pas de ligne ici.
INSERT INTO role (code, libelle) VALUES
  ('membre',     'Membre'),
  ('commercant', 'Commerçant'),
  ('moderateur', 'Modérateur'),
  ('admin',      'Administrateur');

INSERT INTO type_lieu (libelle) VALUES ('Manger'), ('Voir'), ('Faire'), ('Sortir');

INSERT INTO page (code, titre, contenu) VALUES
  ('cgu',              'Conditions générales d''utilisation', 'À rédiger.'),
  ('mentions_legales', 'Mentions légales',                    'À rédiger.');
