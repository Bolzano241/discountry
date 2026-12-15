-- =====================================================================
-- DONNÉES DE DÉMO : BASE COMMUNE (à importer une seule fois, en premier)
-- =====================================================================
-- Ordre d'import dans phpMyAdmin :
--   1. sql/discountry.sql      (crée les tables)
--   2. sql/demo/00_base.sql    (ce fichier : régions + comptes de démo)
--   3. sql/demo/<prenom>.sql   (les villes de chacun, dans n'importe quel ordre)
--
-- Pourquoi un fichier commun : chaque ville a besoin d'une région, et chaque
-- lieu a besoin d'un compte (qui l'a proposé, qui l'a validé). Si chacun
-- créait ses régions et ses comptes, les imports se gêneraient (doublons).
-- =====================================================================

USE discountry;

-- Les 13 régions de France métropolitaine
INSERT INTO region (nom) VALUES
  ('Auvergne-Rhône-Alpes'),
  ('Bourgogne-Franche-Comté'),
  ('Bretagne'),
  ('Centre-Val de Loire'),
  ('Corse'),
  ('Grand Est'),
  ('Hauts-de-France'),
  ('Île-de-France'),
  ('Normandie'),
  ('Nouvelle-Aquitaine'),
  ('Occitanie'),
  ('Pays de la Loire'),
  ('Provence-Alpes-Côte d''Azur');

-- Un compte de démo par rôle. Mot de passe de tous ces comptes : Demo2026!
-- (stocké avec password_hash(), comme le fera la vraie inscription)
-- Les adresses en example.com sont réservées aux exemples : aucun mail ne part.
-- On retrouve l'id du rôle par son code, pour ne pas écrire de numéro en dur.
INSERT INTO utilisateur (nom, prenom, pseudo, email, mot_de_passe, id_role) VALUES
  ('Demo', 'Admin',      'admin_demo',      'admin@example.com',
   '$2y$10$ZDjTZiRfiaVHPZDG2aZBou6vxtXmfa19flTu2311q2J4Hy/nqGknC', (SELECT id_role FROM role WHERE code = 'admin')),
  ('Demo', 'Modérateur', 'moderateur_demo', 'moderateur@example.com',
   '$2y$10$ZDjTZiRfiaVHPZDG2aZBou6vxtXmfa19flTu2311q2J4Hy/nqGknC', (SELECT id_role FROM role WHERE code = 'moderateur')),
  ('Demo', 'Membre',     'membre_demo',     'membre@example.com',
   '$2y$10$ZDjTZiRfiaVHPZDG2aZBou6vxtXmfa19flTu2311q2J4Hy/nqGknC', (SELECT id_role FROM role WHERE code = 'membre')),
  ('Demo', 'Commerçant', 'commercant_demo', 'commercant@example.com',
   '$2y$10$ZDjTZiRfiaVHPZDG2aZBou6vxtXmfa19flTu2311q2J4Hy/nqGknC', (SELECT id_role FROM role WHERE code = 'commercant'));
