<?php
/**
 * POINT D'ENTRÉE UNIQUE DU SITE.
 *
 * Toutes les pages passent par ce fichier : ?route=faq, ?route=admin/faq, etc.
 * Il fait 4 choses, toujours dans le même ordre :
 *   1. charger la configuration et les outils ;
 *   2. se préparer aux erreurs ;
 *   3. démarrer la session ;
 *   4. trouver la page demandée dans app/routes.php et la lancer.
 *
 * Pourquoi un seul fichier ? Parce que la sécurité (session, erreurs) est réglée UNE
 * fois, ici, pour tout le site. Et le code (dossier app/) reste hors de portée du
 * navigateur : seul public/ est visible depuis Internet.
 *
 * Les membres de l'équipe n'ont pas à modifier ce fichier.
 */

// ---------------------------------------------------------------------------
//  1. Configuration et outils
// ---------------------------------------------------------------------------
require __DIR__ . '/../app/config.php';
require __DIR__ . '/../app/outils.php';

// Interdit à N'IMPORTE QUEL site d'afficher nos pages dans une <iframe> cachée, pour
// piéger un clic du visiteur (ex. un bouton invisible posé sur "Déconnexion").
// Les deux en-têtes font la même chose : CSP est la version moderne, X-Frame-Options
// est gardé pour les très vieux navigateurs qui ne connaissent pas encore CSP.
header('X-Frame-Options: DENY');
header("Content-Security-Policy: frame-ancestors 'none'");

/**
 * Chargement automatique des classes : la première fois que PHP rencontre une classe
 * qu'il ne connaît pas (ex. "FaqModel"), il appelle cette fonction, qui cherche le
 * fichier du même nom dans les dossiers ci-dessous.
 * Règle qui en découle : le fichier porte EXACTEMENT le nom de la classe, majuscules
 * comprises (FaqModel -> FaqModel.php), sinon ça marche sous Windows mais casse sous Linux.
 */
spl_autoload_register(function (string $classe): void {
    $dossiers = ['', 'controllers/', 'requests/', 'models/'];

    foreach ($dossiers as $dossier) {
        $fichier = __DIR__ . '/../app/' . $dossier . $classe . '.php';
        if (is_file($fichier)) {
            require $fichier;
            return;
        }
    }
});

// ---------------------------------------------------------------------------
//  2. Gestion des erreurs
// ---------------------------------------------------------------------------
// En local, on veut voir les erreurs pour les corriger. Devant un visiteur, jamais :
// une erreur détaillée peut révéler des chemins de fichiers ou des requêtes SQL.
ini_set('display_errors', MODE_DEV ? '1' : '0');
error_reporting(E_ALL);

// Si une erreur n'est rattrapée nulle part (base éteinte, requête SQL fausse…),
// cette fonction prend le relais.
set_exception_handler(function (Throwable $erreur): void {
    error_log((string) $erreur); // gardée dans C:\xampp\apache\logs\error.log

    if (!headers_sent()) {
        http_response_code(500);
    }

    if (MODE_DEV) {
        // En local : le détail complet, pour corriger.
        echo '<pre style="white-space:pre-wrap">' . e((string) $erreur) . '</pre>';
        return;
    }

    // Devant un visiteur : une page propre. Si même la page d'erreur échoue (base
    // éteinte, par exemple), on se contente d'une phrase.
    try {
        rendreVue('erreurs/500', [], 'Erreur');
    } catch (Throwable) {
        echo 'Le site rencontre un problème. Réessayez dans quelques minutes.';
    }
});

// ---------------------------------------------------------------------------
//  3. Session
// ---------------------------------------------------------------------------
demarrerSession();

// ---------------------------------------------------------------------------
//  4. Trouver la page demandée et la lancer
// ---------------------------------------------------------------------------
$routes = require __DIR__ . '/../app/routes.php';
$route = $_GET['route'] ?? 'accueil';

if (!is_string($route) || !isset($routes[$route])) {
    afficherErreur(404);
}

[$classe, $methode] = $routes[$route];

(new $classe())->$methode();
