<?php
/**
 * LE SOMMAIRE DU SITE : toutes les pages qui existent, et qui s'en occupe.
 *
 *   'adresse'  =>  ['NomDuController', 'nomDeLaMethode'],
 *
 * L'adresse se tape après "?route=" :
 *   http://localhost/discountry/public/?route=faq   ->   FaqController, méthode index()
 *
 * Une page qui n'est pas dans cette liste N'EXISTE PAS (erreur 404) : personne ne peut
 * appeler une méthode qu'on n'a pas volontairement listée ici.
 *
 * Pour ajouter une page : une ligne ici, une méthode dans le contrôleur, une vue.
 */

$routes = [
    // --- Pages publiques -----------------------------------------------------
    'accueil'           => ['AccueilController', 'index'],   // Maëlle
    'villes'            => ['VilleController', 'index'],     // Timothy
    'ville'             => ['VilleController', 'voir'],      // Timothy - page d'une ville
    'lieux'             => ['LieuController', 'index'],      // Olivier
    'lieu'              => ['LieuController', 'voir'],       // Olivier - fiche individuelle
    'lieu/signaler' => ['SignalementController', 'signaler'],
    'faq'               => ['FaqController', 'index'],
    'contact'           => ['ContactController', 'index'],   // Patricia
    'cgu'               => ['PageController', 'cgu'],        // Patricia
    'mentions-legales'  => ['PageController', 'mentionsLegales'], // Patricia
    'connexion'         => ['CompteController', 'connexion'], // Mouhammed
    'inscription'       => ['CompteController', 'inscription'], // Mouhammed
    'deconnexion'       => ['CompteController', 'deconnexion'], // Mouhammed
    'profil'                 => ['ProfilController', 'index'],            // Mouhammed
    'profil/infos'            => ['ProfilController', 'modifierInfos'],    // formulaire POST
    'profil/mot-de-passe'     => ['ProfilController', 'modifierMotDePasse'], // formulaire POST
    'profil/favori/retirer'   => ['ProfilController', 'retirerFavori'],    // formulaire POST

    // --- Backoffice (chaque méthode commence par $this->exigerRole(...)) ------
    'admin/faq'           => ['FaqController', 'adminListe'],
    'admin/faq/ajouter'   => ['FaqController', 'adminAjouter'],
    'admin/faq/modifier'  => ['FaqController', 'adminModifier'],   // + &id=…
    'admin/faq/supprimer' => ['FaqController', 'adminSupprimer'],  // formulaire POST uniquement

    // --- Backoffice : messages de contact, CGU et mentions légales (Patricia) --
    'admin/messages'            => ['ContactController', 'adminListe'],
    'admin/messages/voir'       => ['ContactController', 'adminVoir'],       // + &id=…
    'admin/messages/lu'         => ['ContactController', 'adminLu'],         // formulaire POST uniquement
    'admin/messages/supprimer'  => ['ContactController', 'adminSupprimer'],  // formulaire POST uniquement
    'admin/pages'               => ['PageController', 'adminListe'],
    'admin/pages/modifier'      => ['PageController', 'adminModifier'],      // + &code=cgu ou mentions_legales

    // --- Cédric ---------------------------------------------------------------
    'proposer'          => ['PropositionController', 'ajouter'],
    'moderation/propositions' => ['PropositionController', 'moderationListe'],
    'moderation/propositions/valider' => ['PropositionController', 'valider'], // formulaire POST
    'moderation/propositions/refuser' => ['PropositionController', 'refuser'], // formulaire POST
];

// --- Route de test, en local UNIQUEMENT ------------------------------------------
// Connecte le premier compte admin de la base, sans page de connexion.
// Elle n'existe que si MODE_DEV vaut true ET que la requête vient de l'ordinateur
// lui-même (127.0.0.1) : un autre ordinateur du réseau ne peut pas s'en servir.
$depuisCetOrdinateur = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);

if (MODE_DEV && $depuisCetOrdinateur) {
    $routes['dev/connexion-admin'] = ['DevController', 'connexionAdmin'];
    $routes['dev/deconnexion']     = ['DevController', 'deconnexion'];
}

return $routes;