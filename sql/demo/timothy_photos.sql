-- =====================================================================
-- DONNÉES DE DÉMO : VRAIES PHOTOS DES VILLES ET DES LIEUX (Timothy)
-- =====================================================================
-- À importer APRÈS sql/discountry.sql, sql/demo/00_base.sql et sql/demo/cedric.sql.
--
-- AVANT l'import, télécharger les photos une seule fois :
--     php sql/demo/telecharger_photos.php
-- (les fichiers arrivent dans public/img/villes/).
--
-- Toutes les photos viennent de Wikimedia Commons, sous licence libre
-- (CC BY / CC BY-SA ou domaine public) : on peut les réutiliser en citant
-- l'auteur. La page de chaque photo (auteur + licence) est notée en commentaire.
--
-- Les illustrations des LIEUX de Cédric (img/demo/...) restent en base : elles
-- passent simplement en DERNIER dans le diaporama (ordre = 9).
-- Les illustrations des VILLES (le nom écrit sur un fond de couleur) sont retirées :
-- le nom de la ville est maintenant écrit par la page, par-dessus la vraie photo.
-- Le Café Comptoir Abel, Le Sonic et Chez Gladines n'ont pas de photo libre sur Commons :
-- ils gardent leur illustration.
-- =====================================================================

USE discountry;

-- Illustrations des villes retirées, illustrations des lieux après les vraies photos.
DELETE FROM photo_ville WHERE chemin LIKE 'img/demo/%';
UPDATE photo_lieu  SET ordre = 9 WHERE chemin LIKE 'img/demo/%';

-- https://commons.wikimedia.org/wiki/File:Eiffel_Tower_and_Seine_River%2C_Paris_September_2015.jpg
INSERT INTO photo_ville (chemin, legende, ordre, id_ville)
  VALUES ('img/villes/paris/paris-1.jpg', 'La Seine et la tour Eiffel', 0, (SELECT id_ville FROM ville WHERE nom = 'Paris'));
-- https://commons.wikimedia.org/wiki/File:Seine_-_Pont_Neuf%2C_Tour_Eiffel%2C_Vedettes_de_Paris_et_Institut_de_France.jpg
INSERT INTO photo_ville (chemin, legende, ordre, id_ville)
  VALUES ('img/villes/paris/paris-2.jpg', 'Le Pont-Neuf et l''Institut de France', 1, (SELECT id_ville FROM ville WHERE nom = 'Paris'));
-- https://commons.wikimedia.org/wiki/File:Paris_skyline.jpg
INSERT INTO photo_ville (chemin, legende, ordre, id_ville)
  VALUES ('img/villes/paris/paris-3.jpg', 'Les toits de Paris', 2, (SELECT id_ville FROM ville WHERE nom = 'Paris'));
-- https://commons.wikimedia.org/wiki/File:Lyon-buildings-panorama.jpg
INSERT INTO photo_ville (chemin, legende, ordre, id_ville)
  VALUES ('img/villes/lyon/lyon-1.jpg', 'Lyon vue depuis Fourvière', 0, (SELECT id_ville FROM ville WHERE nom = 'Lyon'));
-- https://commons.wikimedia.org/wiki/File:Vue_Pentes_Croix_Rousse_Lyon_1.jpg
INSERT INTO photo_ville (chemin, legende, ordre, id_ville)
  VALUES ('img/villes/lyon/lyon-2.jpg', 'Les pentes de la Croix-Rousse', 1, (SELECT id_ville FROM ville WHERE nom = 'Lyon'));
-- https://commons.wikimedia.org/wiki/File:Lyon_vue_depuis_fourviere.jpg
INSERT INTO photo_ville (chemin, legende, ordre, id_ville)
  VALUES ('img/villes/lyon/lyon-3.jpg', 'La Presqu''île et le Rhône', 2, (SELECT id_ville FROM ville WHERE nom = 'Lyon'));
-- https://commons.wikimedia.org/wiki/File:Eiffel_tower-Paris.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/tour-eiffel-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Tour Eiffel'));
-- https://commons.wikimedia.org/wiki/File:Tour_Eiffel_1er_%C3%A9tage_vu_du_Champ_de_Mars.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/tour-eiffel-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Tour Eiffel'));
-- https://commons.wikimedia.org/wiki/File:Main_Building_in_the_Mus%C3%A9e_de_la_Vie_romantique.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/vie-romantique-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Musée de la Vie romantique'));
-- https://commons.wikimedia.org/wiki/File:Escalier_du_mus%C3%A9e_de_la_vie_romantique.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/vie-romantique-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Musée de la Vie romantique'));
-- https://commons.wikimedia.org/wiki/File:Paris_Chartier_1304.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/chartier-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Bouillon Chartier'));
-- https://commons.wikimedia.org/wiki/File:Une_vue_int%C3%A9rieure_de_Bouillon_Chartier_Grands_Boulevards_%28ao%C3%BBt_2023%29.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/chartier-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Bouillon Chartier'));
-- https://commons.wikimedia.org/wiki/File:Bouillon_Chartier.JPG
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/chartier-3.jpg', 2, (SELECT id_lieu FROM lieu WHERE nom = 'Bouillon Chartier'));
-- https://commons.wikimedia.org/wiki/File:2017_-_Le_palais_du_Luxembourg%2C_dans_le_jardin_du_Luxembourg%2C_Paris_-_1.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/luxembourg-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Jardin du Luxembourg'));
-- https://commons.wikimedia.org/wiki/File:Paris_75006_Jardin_du_Luxembourg_Bassin_za_autumn.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/luxembourg-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Jardin du Luxembourg'));
-- https://commons.wikimedia.org/wiki/File:Coul%C3%A9e_verte_Ren%C3%A9-Dumont_-_Paris.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/coulee-verte-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Coulée verte René-Dumont'));
-- https://commons.wikimedia.org/wiki/File:Coul%C3%A9e_verte_Ren%C3%A9-Dumont_2023_1.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/coulee-verte-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Coulée verte René-Dumont'));
-- https://commons.wikimedia.org/wiki/File:Paris%2C_Moulin_Rouge_--_2014_--_1220.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/moulin-rouge-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Moulin Rouge'));
-- https://commons.wikimedia.org/wiki/File:Le_Moulin_Rouge_Paris_18%C3%A8me.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/moulin-rouge-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Moulin Rouge'));
-- https://commons.wikimedia.org/wiki/File:F5489_Paris_19e_Rosa_Bonheur_rwk.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/rosa-bonheur-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Rosa Bonheur'));
-- https://commons.wikimedia.org/wiki/File:Guinguette_Rosa_Bonheur_-_Parc_des_Buttes-Chaumont.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/paris/rosa-bonheur-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Rosa Bonheur'));
-- https://commons.wikimedia.org/wiki/File:Basilica_of_Notre-Dame_de_Fourviere%2C_Lyon%2C_France%2C_2016-09-02.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/fourviere-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Basilique Notre-Dame de Fourvière'));
-- https://commons.wikimedia.org/wiki/File:Lyon_basilique_de_fourvi%C3%A8re.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/fourviere-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Basilique Notre-Dame de Fourvière'));
-- https://commons.wikimedia.org/wiki/File:Basilique_Notre-Dame_Fourvi%C3%A8re_fa%C3%A7ade_est_Lyon_1.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/fourviere-3.jpg', 2, (SELECT id_lieu FROM lieu WHERE nom = 'Basilique Notre-Dame de Fourvière'));
-- https://commons.wikimedia.org/wiki/File:69_Cour_des_Voraces.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/voraces-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Cour des Voraces'));
-- https://commons.wikimedia.org/wiki/File:Lyon_-_Cour_des_Voraces_%2849529785678%29.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/voraces-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Cour des Voraces'));
-- https://commons.wikimedia.org/wiki/File:Les_Halles_de_Lyon_Paul_Bocuse_20250927.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/halles-bocuse-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Halles de Lyon Paul Bocuse'));
-- https://commons.wikimedia.org/wiki/File:Halles_de_Lyon-Paul_Bocuse_-_%C3%A9tal_fromages.JPG
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/halles-bocuse-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Halles de Lyon Paul Bocuse'));
-- https://commons.wikimedia.org/wiki/File:Tartes_%C3%A0_la_praline%2C_aux_halles_Paul_Bocuse_%C3%A0_Lyon.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/halles-bocuse-3.jpg', 2, (SELECT id_lieu FROM lieu WHERE nom = 'Halles de Lyon Paul Bocuse'));
-- https://commons.wikimedia.org/wiki/File:Lac_du_Parc_de_la_t%C3%AAte_d%27or%2C_Lyon.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/tete-d-or-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Parc de la Tête d''Or'));
-- https://commons.wikimedia.org/wiki/File:General_view_-_Parc_de_la_T%C3%AAte_d%27Or_-_DSC05248.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/tete-d-or-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Parc de la Tête d''Or'));
-- https://commons.wikimedia.org/wiki/File:Jardin_des_curiosit%C3%A9s_%C3%A0_Lyon.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/curiosites-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Jardin des Curiosités'));
-- https://commons.wikimedia.org/wiki/File:Jardin_des_Curiosit%C3%A9s_3.JPG
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/curiosites-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Jardin des Curiosités'));
-- https://commons.wikimedia.org/wiki/File:Lyon_2e_-_Le_Sucre_-_Vue_sur_Confluence_depuis_la_terrasse%2C_de_jour.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/le-sucre-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Le Sucre'));
-- https://commons.wikimedia.org/wiki/File:Lyon_2e_-_Le_Sucre_-_Vue_sur_Confluence_depuis_la_terrasse%2C_de_nuit.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/le-sucre-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Le Sucre'));
-- https://commons.wikimedia.org/wiki/File:La_Sucri%C3%A8re_%28Lyon_Confluence%29_%2810749376854%29.jpg
INSERT INTO photo_lieu (chemin, ordre, id_lieu)
  VALUES ('img/villes/lyon/le-sucre-3.jpg', 2, (SELECT id_lieu FROM lieu WHERE nom = 'Le Sucre'));
-- Paris : 3 nouvelles photos pour le grand panneau (nouvelles photos 15/12/26)
INSERT INTO photo_ville (chemin, legende, ordre, id_ville) VALUES
  ('img/villes/paris/paris-4.jpg', 'Paris', 3, (SELECT id_ville FROM ville WHERE nom = 'Paris')),
  ('img/villes/paris/paris-5.jpg', 'Paris', 4, (SELECT id_ville FROM ville WHERE nom = 'Paris')),
  ('img/villes/paris/paris-6.jpg', 'Paris', 5, (SELECT id_ville FROM ville WHERE nom = 'Paris'));
-- Lyon : 3 nouvelles photos pour le grand panneau
INSERT INTO photo_ville (chemin, legende, ordre, id_ville) VALUES
  ('img/villes/lyon/lyon-4.jpg', 'Lyon', 3, (SELECT id_ville FROM ville WHERE nom = 'Lyon')),
  ('img/villes/lyon/lyon-5.jpg', 'Lyon', 4, (SELECT id_ville FROM ville WHERE nom = 'Lyon')),
  ('img/villes/lyon/lyon-6.jpg', 'Lyon', 5, (SELECT id_ville FROM ville WHERE nom = 'Lyon'));
-- Chez Gladines (Paris)
INSERT INTO photo_lieu (chemin, ordre, id_lieu) VALUES
  ('img/villes/paris/gladines-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Chez Gladines')),
  ('img/villes/paris/gladines-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Chez Gladines'));
-- Café Comptoir Abel (Lyon)
INSERT INTO photo_lieu (chemin, ordre, id_lieu) VALUES
  ('img/villes/lyon/comptoir-abel-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Café Comptoir Abel')),
  ('img/villes/lyon/comptoir-abel-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Café Comptoir Abel')),
  ('img/villes/lyon/comptoir-abel-3.jpg', 2, (SELECT id_lieu FROM lieu WHERE nom = 'Café Comptoir Abel'));
-- Le Sonic (Lyon)
INSERT INTO photo_lieu (chemin, ordre, id_lieu) VALUES
  ('img/villes/lyon/le-sonic-1.jpg', 0, (SELECT id_lieu FROM lieu WHERE nom = 'Le Sonic')),
  ('img/villes/lyon/le-sonic-2.jpg', 1, (SELECT id_lieu FROM lieu WHERE nom = 'Le Sonic'));
