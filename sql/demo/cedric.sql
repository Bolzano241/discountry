-- =====================================================================
-- DONNÉES DE DÉMO : PARIS ET LYON (Cédric)
-- =====================================================================
-- À importer après sql/discountry.sql puis sql/demo/00_base.sql.
-- 8 lieux par ville : 2 par type (Manger, Voir, Faire, Sortir),
-- 4 célèbres (ajoutés par l'équipe) et 4 pépites (proposées par un membre).
-- Adresses, prix et horaires vérifiés sur les sites officiels ou les offices
-- de tourisme en décembre 2026. Les horaires peuvent changer : quand les
-- sources n'étaient pas d'accord, on a mis une info plus générale.
-- Les photos sont des illustrations faites pour le projet (public/img/demo).
-- =====================================================================

USE discountry;

-- On range les id dont on a besoin dans des variables (@...) pour ne pas
-- écrire de numéros en dur : le fichier marche quel que soit l'ordre d'import.
SET @admin      = (SELECT id_utilisateur FROM utilisateur WHERE pseudo = 'admin_demo');
SET @moderateur = (SELECT id_utilisateur FROM utilisateur WHERE pseudo = 'moderateur_demo');
SET @membre     = (SELECT id_utilisateur FROM utilisateur WHERE pseudo = 'membre_demo');

SET @manger = (SELECT id_type FROM type_lieu WHERE libelle = 'Manger');
SET @voir   = (SELECT id_type FROM type_lieu WHERE libelle = 'Voir');
SET @faire  = (SELECT id_type FROM type_lieu WHERE libelle = 'Faire');
SET @sortir = (SELECT id_type FROM type_lieu WHERE libelle = 'Sortir');


-- =====================================================================
-- PARIS
-- =====================================================================

INSERT INTO ville (nom, code_insee, description, publiee, latitude, longitude, id_region) VALUES
  ('Paris', '75056',
   'La capitale, ses grands monuments et ses quartiers qui ont chacun leur ambiance. Entre deux incontournables, il reste plein d''adresses que les Parisiens gardent pour eux.',
   TRUE, 48.856600, 2.352200,
   (SELECT id_region FROM region WHERE nom = 'Île-de-France'));
SET @paris = LAST_INSERT_ID(); -- l'id de la ville qu'on vient de créer

INSERT INTO photo_ville (chemin, legende, id_ville) VALUES
  ('img/demo/ville-paris.png', 'Paris', @paris);

INSERT INTO quartier (nom, id_ville) VALUES ('Champ-de-Mars', @paris);
SET @q_champ_de_mars = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Nouvelle Athènes', @paris);
SET @q_nouvelle_athenes = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Grands Boulevards', @paris);
SET @q_grands_boulevards = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Butte-aux-Cailles', @paris);
SET @q_butte_aux_cailles = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Quartier latin', @paris);
SET @q_quartier_latin = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Bastille', @paris);
SET @q_bastille = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Pigalle', @paris);
SET @q_pigalle = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Buttes-Chaumont', @paris);
SET @q_buttes_chaumont = LAST_INSERT_ID();

-- Voir (célèbre) : Tour Eiffel
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Tour Eiffel', 'celebre', 'Champ-de-Mars, 75007 Paris',
   'Le monument le plus visité de Paris. On monte à pied ou en ascenseur jusqu''au 2e étage, puis en ascenseur jusqu''au sommet.',
   'Réserver son créneau en ligne. Depuis fin septembre 2026, il faut aussi réserver pour monter par l''escalier.',
   'De 14,80 € (escalier) à 36,70 € (sommet)',
   'Tous les jours, de 9h15 à 23h45 (00h45 en été)',
   'https://www.toureiffel.paris',
   'valide', NOW(), @paris, @q_champ_de_mars, NULL, @admin);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @voir);
INSERT INTO photo_lieu (chemin, id_lieu) VALUES ('img/demo/paris-tour-eiffel.png', @lieu);

-- Voir (pépite) : Musée de la Vie romantique
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Musée de la Vie romantique', 'pepite', '16 rue Chaptal, 75009 Paris',
   'La maison du peintre Ary Scheffer, au pied de Pigalle, avec une cour pavée et un petit jardin. Elle a rouvert en février 2026 après travaux.',
   'Finir la visite au salon de thé installé dans la serre du jardin.',
   'Gratuit (expositions temporaires payantes)',
   'Du mardi au dimanche, de 10h à 18h',
   'https://www.museevieromantique.paris.fr',
   'valide', NOW(), @paris, @q_nouvelle_athenes, @membre, @moderateur);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @voir);
INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES ('img/demo/paris-musee-vie-romantique.png', @lieu, @membre);

-- Manger (célèbre) : Bouillon Chartier
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Bouillon Chartier', 'celebre', '7 rue du Faubourg Montmartre, 75009 Paris',
   'Un bouillon ouvert en 1896, avec sa grande salle classée monument historique. Cuisine française simple et pas chère.',
   'On ne peut pas réserver : venir un peu avant l''heure du repas pour éviter la file.',
   'Moins de 20 € à la carte',
   'Tous les jours, de 11h30 à minuit',
   'https://www.bouillon-chartier.com',
   'valide', NOW(), @paris, @q_grands_boulevards, NULL, @admin);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @manger);
INSERT INTO photo_lieu (chemin, id_lieu) VALUES ('img/demo/paris-bouillon-chartier.png', @lieu);

-- Manger (pépite) : Chez Gladines
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Chez Gladines', 'pepite', '30 rue des Cinq Diamants, 75013 Paris',
   'Une cantine basque dans le petit village de la Butte-aux-Cailles. Les assiettes sont énormes et l''ambiance très animée.',
   'Pas de réservation. Le plat que tout le monde prend : l''escalope montagnarde.',
   'Environ 15 à 50 €',
   'Tous les jours, midi et soir',
   NULL,
   'valide', NOW(), @paris, @q_butte_aux_cailles, @membre, @moderateur);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @manger);
INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES ('img/demo/paris-chez-gladines.png', @lieu, @membre);

-- Faire (célèbre) : Jardin du Luxembourg
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Jardin du Luxembourg', 'celebre', 'Rue de Médicis - rue de Vaugirard, 75006 Paris',
   'Le jardin du Sénat, en plein Quartier latin : pelouses, fontaine Médicis, chaises vertes et grand bassin.',
   'Louer un petit voilier à pousser sur le grand bassin, comme les enfants parisiens.',
   'Gratuit',
   'Tous les jours, ouverture entre 7h30 et 8h15, fermeture entre 16h30 et 21h30 selon la saison',
   'https://www.senat.fr/visite/jardin',
   'valide', NOW(), @paris, @q_quartier_latin, NULL, @admin);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @faire), (@lieu, @voir);
INSERT INTO photo_lieu (chemin, id_lieu) VALUES ('img/demo/paris-jardin-luxembourg.png', @lieu);

-- Faire (pépite) : Coulée verte René-Dumont
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Coulée verte René-Dumont', 'pepite', 'Avenue Daumesnil, 75012 Paris',
   'Une promenade plantée construite sur une ancienne voie ferrée, en hauteur, de Bastille jusqu''au bois de Vincennes.',
   'On monte par l''escalier à côté du Viaduc des Arts. Compter 4,5 km pour aller jusqu''au bout.',
   'Gratuit',
   'Tous les jours, dès 8h (9h le week-end), fermeture entre 17h et 21h30 selon la saison',
   'https://www.paris.fr/lieux/coulee-verte-rene-dumont-1772',
   'valide', NOW(), @paris, @q_bastille, @membre, @moderateur);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @faire);
INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES ('img/demo/paris-coulee-verte.png', @lieu, @membre);

-- Sortir (célèbre) : Moulin Rouge
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Moulin Rouge', 'celebre', '82 boulevard de Clichy, 75018 Paris',
   'Le cabaret le plus connu du monde, au pied de Montmartre. La revue « Féerie » mélange French Cancan, plumes et acrobates.',
   'Tenue correcte exigée : pas de short, de tongs ni de chaussures de sport.',
   'Revue : environ 90 à 150 € selon la séance',
   'Deux revues par soir, à 21h et à 23h',
   'https://www.moulinrouge.fr',
   'valide', NOW(), @paris, @q_pigalle, NULL, @admin);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @sortir);
INSERT INTO photo_lieu (chemin, id_lieu) VALUES ('img/demo/paris-moulin-rouge.png', @lieu);

-- Sortir (pépite) : Rosa Bonheur
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Rosa Bonheur', 'pepite', '2 allée de la Cascade, Parc des Buttes-Chaumont, 75019 Paris',
   'Une guinguette cachée dans le parc des Buttes-Chaumont : terrasse dans les arbres, tapas et piste de danse le soir.',
   'Arriver tôt en soirée, la file d''attente devient vite longue.',
   NULL,
   'Du jeudi au dimanche, de 12h à minuit',
   'https://www.rosabonheur.fr',
   'valide', NOW(), @paris, @q_buttes_chaumont, @membre, @moderateur);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @sortir), (@lieu, @manger);
INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES ('img/demo/paris-rosa-bonheur.png', @lieu, @membre);


-- =====================================================================
-- LYON
-- =====================================================================

INSERT INTO ville (nom, code_insee, description, publiee, latitude, longitude, id_region) VALUES
  ('Lyon', '69123',
   'La ville des bouchons et des traboules, entre Rhône et Saône. On la découvre à pied, des pentes de la Croix-Rousse jusqu''à la colline de Fourvière.',
   TRUE, 45.764000, 4.835700,
   (SELECT id_region FROM region WHERE nom = 'Auvergne-Rhône-Alpes'));
SET @lyon = LAST_INSERT_ID();

INSERT INTO photo_ville (chemin, legende, id_ville) VALUES
  ('img/demo/ville-lyon.png', 'Lyon', @lyon);

INSERT INTO quartier (nom, id_ville) VALUES ('Fourvière', @lyon);
SET @q_fourviere = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Pentes de la Croix-Rousse', @lyon);
SET @q_pentes = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Part-Dieu', @lyon);
SET @q_part_dieu = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Presqu''île', @lyon);
SET @q_presquile = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Brotteaux', @lyon);
SET @q_brotteaux = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Saint-Just', @lyon);
SET @q_saint_just = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Confluence', @lyon);
SET @q_confluence = LAST_INSERT_ID();
INSERT INTO quartier (nom, id_ville) VALUES ('Vieux Lyon', @lyon);
SET @q_vieux_lyon = LAST_INSERT_ID();

-- Voir (célèbre) : Basilique Notre-Dame de Fourvière
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Basilique Notre-Dame de Fourvière', 'celebre', '8 place de Fourvière, 69005 Lyon',
   'La basilique blanche qui domine Lyon, avec ses mosaïques à l''intérieur et une vue sur toute la ville depuis l''esplanade.',
   'Monter en funiculaire depuis la station Vieux Lyon, puis redescendre à pied par les jardins.',
   'Gratuit',
   'Tous les jours, de 7h à 20h (21h le dimanche)',
   'https://www.fourviere.org',
   'valide', NOW(), @lyon, @q_fourviere, NULL, @admin);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @voir);
INSERT INTO photo_lieu (chemin, id_lieu) VALUES ('img/demo/lyon-fourviere.png', @lieu);

-- Voir (pépite) : Cour des Voraces
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Cour des Voraces', 'pepite', '9 place Colbert, 69001 Lyon',
   'La traboule la plus connue des pentes de la Croix-Rousse, avec son grand escalier sur six étages. Les canuts s''y réunissaient pendant leurs révoltes.',
   'Continuer la traboule jusqu''à la montée Saint-Sébastien, et rester discret : des gens habitent l''immeuble.',
   'Gratuit',
   'Tous les jours, de 7h à 19h (20h l''été)',
   NULL,
   'valide', NOW(), @lyon, @q_pentes, @membre, @moderateur);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @voir);
INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES ('img/demo/lyon-cour-des-voraces.png', @lieu, @membre);

-- Manger (célèbre) : Halles de Lyon Paul Bocuse
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Halles de Lyon Paul Bocuse', 'celebre', '102 cours Lafayette, 69003 Lyon',
   'Le grand marché couvert de Lyon, avec une soixantaine de commerçants : fromages, charcuterie, huîtres, pâtisseries.',
   'Goûter une quenelle et une brioche à la praline, deux spécialités lyonnaises.',
   NULL,
   'Du mardi au dimanche (le dimanche, le matin seulement)',
   'https://www.halles-de-lyon-paulbocuse.com',
   'valide', NOW(), @lyon, @q_part_dieu, NULL, @admin);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @manger);
INSERT INTO photo_lieu (chemin, id_lieu) VALUES ('img/demo/lyon-halles-bocuse.png', @lieu);

-- Manger (pépite) : Café Comptoir Abel
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Café Comptoir Abel', 'pepite', '25 rue Guynemer, 69002 Lyon',
   'Un des plus vieux bouchons de Lyon, ouvert en 1928. Parquet, boiseries et vieux miroirs : le décor n''a presque pas changé.',
   'Prendre la quenelle de brochet de la maison.',
   'Menus de 32 à 49 €, carte de 13 à 35 €',
   'Midi et soir',
   'https://www.cafecomptoirabel.com',
   'valide', NOW(), @lyon, @q_presquile, @membre, @moderateur);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @manger);
INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES ('img/demo/lyon-comptoir-abel.png', @lieu, @membre);

-- Faire (célèbre) : Parc de la Tête d'Or
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Parc de la Tête d''Or', 'celebre', 'Place du Général Leclerc, 69006 Lyon',
   'Un des plus grands parcs urbains de France, au bord du Rhône : un lac, des roseraies, un jardin botanique et un zoo.',
   'Le zoo est gratuit lui aussi, il est à l''intérieur du parc.',
   'Gratuit',
   'Tous les jours, de 6h30 à 20h30 (22h30 du 15 avril au 14 octobre)',
   'https://www.lyon.fr/lieu/parcs/parc-de-la-tete-dor',
   'valide', NOW(), @lyon, @q_brotteaux, NULL, @admin);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @faire);
INSERT INTO photo_lieu (chemin, id_lieu) VALUES ('img/demo/lyon-tete-d-or.png', @lieu);

-- Faire (pépite) : Jardin des Curiosités
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Jardin des Curiosités', 'pepite', 'Place de l''Abbé Larue, 69005 Lyon',
   'Un petit jardin perché à Saint-Just, offert par la ville de Montréal. Beaucoup moins de monde qu''à Fourvière pour une vue aussi belle sur les toits.',
   'Y aller en fin de journée et s''asseoir sur les drôles de chaises qui regardent la ville.',
   'Gratuit',
   NULL,
   NULL,
   'valide', NOW(), @lyon, @q_saint_just, @membre, @moderateur);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @faire), (@lieu, @voir);
INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES ('img/demo/lyon-jardin-curiosites.png', @lieu, @membre);

-- Sortir (célèbre) : Le Sucre
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Le Sucre', 'celebre', '50 quai Rambaud, 69002 Lyon',
   'Un club et une salle de concerts sur le toit de la Sucrière, un ancien entrepôt du port, avec une grande terrasse au-dessus de la Saône.',
   'On entre depuis les quais, par l''escalier en fer.',
   NULL,
   'Selon la programmation',
   'https://le-sucre.eu',
   'valide', NOW(), @lyon, @q_confluence, NULL, @admin);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @sortir);
INSERT INTO photo_lieu (chemin, id_lieu) VALUES ('img/demo/lyon-le-sucre.png', @lieu);

-- Sortir (pépite) : Le Sonic
INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, lien_officiel,
                  decision, date_decision, id_ville, id_quartier, id_proposeur, id_moderateur) VALUES
  ('Le Sonic', 'pepite', '4 quai des Étroits, 69005 Lyon',
   'Une péniche amarrée sur la Saône qui accueille des concerts et des soirées de musiques underground.',
   'Regarder le programme avant de venir : ce n''est pas ouvert tous les soirs.',
   NULL,
   'Selon la programmation',
   'https://sonic-lyon.fr',
   'valide', NOW(), @lyon, @q_vieux_lyon, @membre, @moderateur);
SET @lieu = LAST_INSERT_ID();
INSERT INTO lieu_type (id_lieu, id_type) VALUES (@lieu, @sortir);
INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES ('img/demo/lyon-le-sonic.png', @lieu, @membre);
