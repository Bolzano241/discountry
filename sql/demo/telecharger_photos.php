<?php
/**
 * Télécharge les photos de démo (Wikimedia Commons) dans public/img/villes/.
 * À lancer UNE fois, depuis le dossier du projet :
 *
 *     php sql/demo/telecharger_photos.php
 *
 * Puis importer sql/demo/timothy_photos.sql dans phpMyAdmin.
 * Une photo déjà présente n'est pas retéléchargée : on peut relancer sans risque.
 *
 * Les photos sont en 1280 px de large : assez net pour le site, pas trop lourd.
 */

$photos = [
    ['villes/paris/paris-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Eiffel_Tower_and_Seine_River%2C_Paris_September_2015.jpg?width=1280'],
    ['villes/paris/paris-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Seine_-_Pont_Neuf%2C_Tour_Eiffel%2C_Vedettes_de_Paris_et_Institut_de_France.jpg?width=1280'],
    ['villes/paris/paris-3.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Paris_skyline.jpg?width=1280'],
    ['villes/lyon/lyon-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Lyon-buildings-panorama.jpg?width=1280'],
    ['villes/lyon/lyon-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Vue_Pentes_Croix_Rousse_Lyon_1.jpg?width=1280'],
    ['villes/lyon/lyon-3.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Lyon_vue_depuis_fourviere.jpg?width=1280'],
    ['villes/paris/tour-eiffel-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Eiffel_tower-Paris.jpg?width=1280'],
    ['villes/paris/tour-eiffel-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Tour_Eiffel_1er_%C3%A9tage_vu_du_Champ_de_Mars.jpg?width=1280'],
    ['villes/paris/vie-romantique-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Main_Building_in_the_Mus%C3%A9e_de_la_Vie_romantique.jpg?width=1280'],
    ['villes/paris/vie-romantique-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Escalier_du_mus%C3%A9e_de_la_vie_romantique.jpg?width=1280'],
    ['villes/paris/chartier-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Paris_Chartier_1304.jpg?width=1280'],
    ['villes/paris/chartier-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Une_vue_int%C3%A9rieure_de_Bouillon_Chartier_Grands_Boulevards_%28ao%C3%BBt_2023%29.jpg?width=1280'],
    ['villes/paris/chartier-3.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Bouillon_Chartier.JPG?width=1280'],
    ['villes/paris/luxembourg-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/2017_-_Le_palais_du_Luxembourg%2C_dans_le_jardin_du_Luxembourg%2C_Paris_-_1.jpg?width=1280'],
    ['villes/paris/luxembourg-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Paris_75006_Jardin_du_Luxembourg_Bassin_za_autumn.jpg?width=1280'],
    ['villes/paris/coulee-verte-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Coul%C3%A9e_verte_Ren%C3%A9-Dumont_-_Paris.jpg?width=1280'],
    ['villes/paris/coulee-verte-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Coul%C3%A9e_verte_Ren%C3%A9-Dumont_2023_1.jpg?width=1280'],
    ['villes/paris/moulin-rouge-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Paris%2C_Moulin_Rouge_--_2014_--_1220.jpg?width=1280'],
    ['villes/paris/moulin-rouge-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Le_Moulin_Rouge_Paris_18%C3%A8me.jpg?width=1280'],
    ['villes/paris/rosa-bonheur-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/F5489_Paris_19e_Rosa_Bonheur_rwk.jpg?width=1280'],
    ['villes/paris/rosa-bonheur-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Guinguette_Rosa_Bonheur_-_Parc_des_Buttes-Chaumont.jpg?width=1280'],
    ['villes/lyon/fourviere-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Basilica_of_Notre-Dame_de_Fourviere%2C_Lyon%2C_France%2C_2016-09-02.jpg?width=1280'],
    ['villes/lyon/fourviere-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Lyon_basilique_de_fourvi%C3%A8re.jpg?width=1280'],
    ['villes/lyon/fourviere-3.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Basilique_Notre-Dame_Fourvi%C3%A8re_fa%C3%A7ade_est_Lyon_1.jpg?width=1280'],
    ['villes/lyon/voraces-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/69_Cour_des_Voraces.jpg?width=1280'],
    ['villes/lyon/voraces-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Lyon_-_Cour_des_Voraces_%2849529785678%29.jpg?width=1280'],
    ['villes/lyon/halles-bocuse-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Les_Halles_de_Lyon_Paul_Bocuse_20250927.jpg?width=1280'],
    ['villes/lyon/halles-bocuse-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Halles_de_Lyon-Paul_Bocuse_-_%C3%A9tal_fromages.JPG?width=1280'],
    ['villes/lyon/halles-bocuse-3.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Tartes_%C3%A0_la_praline%2C_aux_halles_Paul_Bocuse_%C3%A0_Lyon.jpg?width=1280'],
    ['villes/lyon/tete-d-or-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Lac_du_Parc_de_la_t%C3%AAte_d%27or%2C_Lyon.jpg?width=1280'],
    ['villes/lyon/tete-d-or-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/General_view_-_Parc_de_la_T%C3%AAte_d%27Or_-_DSC05248.jpg?width=1280'],
    ['villes/lyon/curiosites-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Jardin_des_curiosit%C3%A9s_%C3%A0_Lyon.jpg?width=1280'],
    ['villes/lyon/curiosites-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Jardin_des_Curiosit%C3%A9s_3.JPG?width=1280'],
    ['villes/lyon/le-sucre-1.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Lyon_2e_-_Le_Sucre_-_Vue_sur_Confluence_depuis_la_terrasse%2C_de_jour.jpg?width=1280'],
    ['villes/lyon/le-sucre-2.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/Lyon_2e_-_Le_Sucre_-_Vue_sur_Confluence_depuis_la_terrasse%2C_de_nuit.jpg?width=1280'],
    ['villes/lyon/le-sucre-3.jpg', 'https://commons.wikimedia.org/wiki/Special:FilePath/La_Sucri%C3%A8re_%28Lyon_Confluence%29_%2810749376854%29.jpg?width=1280'],
];

$dossierImages = __DIR__ . '/../../public/img/';

// Wikimedia refuse les téléchargements sans "User-Agent" (nom du programme).
$contexte = stream_context_create(['http' => [
    'user_agent' => 'DiscountryProjetISEP/1.0 (projet etudiant)',
    'follow_location' => 1,
    'timeout' => 60,
]]);

$erreurs = 0;

foreach ($photos as [$chemin, $url]) {
    $fichier = $dossierImages . $chemin;

    if (is_file($fichier)) {
        echo "deja la  $chemin\n";
        continue;
    }

    if (!is_dir(dirname($fichier))) {
        mkdir(dirname($fichier), 0777, true);
    }

    $contenu = @file_get_contents($url, false, $contexte);

    if ($contenu === false || strlen($contenu) < 1000) {
        echo "ERREUR   $chemin\n";
        $erreurs++;
        continue;
    }

    file_put_contents($fichier, $contenu);
    echo "ok       $chemin (" . round(strlen($contenu) / 1024) . " Ko)\n";

    sleep(1); // on ne bombarde pas Wikimedia : une photo par seconde
}

echo $erreurs === 0
    ? "\nToutes les photos sont la. Importe maintenant sql/demo/timothy_photos.sql\n"
    : "\n$erreurs photo(s) en erreur : relance le script, ou signale-les.\n";
