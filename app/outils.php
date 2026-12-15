<?php
/**
 * OUTILS — petites fonctions utilisables partout dans le projet.
 *
 * Ce fichier est chargé une seule fois, par public/index.php. Il est rangé en 5 parties :
 *   1. Affichage sécurisé        : e()
 *   2. Base de données           : db()
 *   3. Session et connexion      : demarrerSession(), connecter(), deconnecter(), utilisateurConnecte()
 *   4. Protection des formulaires : jetonCsrf(), champCsrf(), verifierCsrf()
 *   5. Messages et pages         : ajouterMessage(), lireMessages(), rendreVue(), afficherErreur()
 */


// ===========================================================================
//  1. AFFICHAGE SÉCURISÉ
// ===========================================================================

/**
 * Rend une valeur inoffensive avant de l'afficher dans du HTML (protection XSS).
 *
 * htmlspecialchars transforme les caractères qui ont un sens en HTML en simple texte :
 *   <  devient &lt;     >  devient &gt;     &  devient &amp;
 *   "  devient &quot;   '  devient &#039;   (grâce à ENT_QUOTES)
 * Ainsi, si un membre écrit "<script>…</script>" dans un avis, le navigateur
 * l'AFFICHE au lieu de l'EXÉCUTER.
 *
 * RÉFLEXE N°1 : toute donnée affichée dans une vue passe par e().
 *   <p><?= e($avis['commentaire']) ?></p>
 */
function e(string|int|float|null $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}


// ===========================================================================
//  2. BASE DE DONNÉES
// ===========================================================================

/**
 * Renvoie LA connexion à la base de données (un objet PDO).
 *
 * La connexion est créée au premier appel, puis réutilisée pour tous les suivants
 * (variable "static" : elle garde sa valeur d'un appel à l'autre). Une seule connexion
 * par page, partagée par tous les modèles : c'est aussi ce qui permettra, plus tard,
 * de faire une transaction qui touche plusieurs tables.
 *
 * À utiliser UNIQUEMENT dans les modèles (app/models/).
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . BDD_HOTE . ';port=' . (defined('BDD_PORT') ? BDD_PORT : 3306) . ';dbname=' . BDD_NOM . ';charset=utf8mb4',
            BDD_UTILISATEUR,
            BDD_MOT_DE_PASSE,
            [
                // Une erreur SQL déclenche une exception (visible), au lieu d'échouer en silence.
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                // Chaque ligne lue est un tableau associatif : $ligne['question'].
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    return $pdo;
}


// ===========================================================================
//  3. SESSION ET CONNEXION
// ===========================================================================

/**
 * Démarre la session avec des réglages sûrs, écrits ICI dans le code : le site est
 * donc aussi protégé sur le XAMPP de chaque membre que sur le serveur de démo, sans
 * dépendre du php.ini de chacun.
 */
function demarrerSession(): void
{
    session_set_cookie_params([
        'httponly' => true,                     // le JavaScript ne peut pas lire le cookie de session
        'samesite' => 'Lax',                    // le cookie n'accompagne pas les formulaires POST venus d'autres sites
        'secure'   => !empty($_SERVER['HTTPS']), // cookie envoyé uniquement en HTTPS quand le site est en HTTPS
    ]);

    // Refuse un identifiant de session inventé par un attaquant (fixation de session).
    ini_set('session.use_strict_mode', '1');
    // Durée de vie des données de session sur le SERVEUR (différent du cookie envoyé au
    // navigateur) : 7200 secondes = 2h. Écrit ici pour ne pas dépendre du php.ini de
    // chaque membre. Si tu changes cette valeur pour un test, change aussi celle un peu
    // plus bas (la comparaison avec "derniere_activite").
    ini_set('session.gc_maxlifetime', '7200');

    session_start();

    // Déconnexion automatique après 7200 secondes (2h) sans la moindre page visitée,
    // même si l'onglet est resté ouvert (le cookie, lui, resterait valable plus longtemps).
    if (
        isset($_SESSION['id_utilisateur'], $_SESSION['derniere_activite'])
        && (time() - $_SESSION['derniere_activite']) > 7200
    ) {
        deconnecter();
        ajouterMessage('erreur', ConnexionRequest::SESSION_EXPIREE);
    }

    $_SESSION['derniere_activite'] = time();
}

/**
 * Connecte un utilisateur dont le mot de passe a DÉJÀ été vérifié par l'appelant
 * (avec password_verify).
 *
 * On ne garde en session QUE son identifiant : son rôle et son statut (actif, suspendu)
 * sont relus en base à chaque page par utilisateurConnecte().
 */
function connecter(int $idUtilisateur): void
{
    // Nouvel identifiant de session : une session volée AVANT la connexion devient inutile.
    session_regenerate_id(true);
    $_SESSION['id_utilisateur'] = $idUtilisateur;
}

function deconnecter(): void
{
    unset($_SESSION['id_utilisateur']);
    // On efface aussi le jeton CSRF : sinon il resterait valable pour le prochain
    // visiteur anonyme de cette même session.
    unset($_SESSION['jeton_csrf']);
    session_regenerate_id(true);
}

/**
 * Renvoie l'utilisateur connecté (id_utilisateur, pseudo, nom, prenom, email, code_role),
 * ou null pour un visiteur.
 *
 * Il est relu EN BASE à chaque page (une seule requête, mise en cache pour le reste de
 * la page) : si un modérateur suspend un membre ou si un admin change son rôle, le
 * changement s'applique dès le clic suivant, pas à sa prochaine connexion.
 */
function utilisateurConnecte(): ?array
{
    static $utilisateur = false; // false = "pas encore cherché" ; null = "personne"

    if ($utilisateur !== false) {
        return $utilisateur;
    }

    if (empty($_SESSION['id_utilisateur'])) {
        $utilisateur = null;
        return null;
    }

    $utilisateur = (new UtilisateurModel())->trouverActif((int) $_SESSION['id_utilisateur']);

    if ($utilisateur === null) {
        // Compte supprimé, désactivé ou suspendu entre-temps : on le déconnecte.
        unset($_SESSION['id_utilisateur']);
    }

    return $utilisateur;
}


// ===========================================================================
//  4. PROTECTION DES FORMULAIRES (CSRF)
// ===========================================================================
//  Le danger : un admin connecté visite un site piégé, qui envoie en cachette un
//  formulaire vers "supprimer une question" sur Discountry. Son navigateur joint
//  automatiquement son cookie de session : sans protection, la suppression passe.
//  La parade : un code secret, propre à sa session, que le site piégé ne connaît pas.

/** Renvoie le jeton secret de la session, en le créant au premier appel. */
function jetonCsrf(): string
{
    if (empty($_SESSION['jeton_csrf'])) {
        // 32 octets aléatoires cryptographiques -> 64 caractères impossibles à deviner.
        $_SESSION['jeton_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['jeton_csrf'];
}

/**
 * Le champ caché à placer dans CHAQUE formulaire.
 * RÉFLEXE N°3 :   <form method="post"> <?= champCsrf() ?> … </form>
 */
function champCsrf(): string
{
    return '<input type="hidden" name="jeton_csrf" value="' . e(jetonCsrf()) . '">';
}

/**
 * Le jeton reçu avec le formulaire est-il le bon ?
 *
 * is_string() refuse un jeton envoyé sous forme de tableau (jeton_csrf[]=x) : sans ce
 * test, hash_equals() recevrait un tableau et PHP déclencherait une erreur fatale au
 * lieu d'un simple "faux".
 *
 * hash_equals compare en "temps constant" : un == classique s'arrête au premier
 * caractère différent, et un attaquant pourrait chronométrer les réponses pour deviner
 * le jeton caractère par caractère.
 */
function jetonCsrfValide(): bool
{
    $jetonRecu = $_POST['jeton_csrf'] ?? '';

    return is_string($jetonRecu) && hash_equals(jetonCsrf(), $jetonRecu);
}

/**
 * Vérifie le jeton reçu avec le formulaire. S'il est absent ou faux : page 403 et arrêt.
 * Appelée par Controller::exigerPost() (actions sans formulaire à valider, ex. supprimer).
 * Les formulaires (classe Request) utilisent désormais jetonCsrfValide() directement :
 * voir app/Request.php, qui réaffiche le formulaire au lieu d'une page 403 brute.
 */
function verifierCsrf(): void
{
    if (!jetonCsrfValide()) {
        afficherErreur(403, 'Formulaire expiré ou invalide. Rechargez la page et recommencez.');
    }
}

/** La route existe-t-elle dans app/routes.php ? Lit le fichier une seule fois. */
function routeExiste(string $route): bool
{
    static $routes = null;

    if ($routes === null) {
        $routes = require __DIR__ . '/routes.php';
    }

    return isset($routes[$route]);
}


// ===========================================================================
//  5. MESSAGES ET PAGES
// ===========================================================================

/**
 * Message affiché UNE seule fois, sur la page suivante (ex. "Question ajoutée.").
 * Il est rangé en session pour survivre à la redirection.
 *
 * @param string $type 'succes' ou 'erreur' (donne la couleur du message)
 */
function ajouterMessage(string $type, string $texte): void
{
    $_SESSION['messages'][] = ['type' => $type, 'texte' => $texte];
}

/** Renvoie les messages en attente, puis les efface (pour ne les afficher qu'une fois). */
function lireMessages(): array
{
    $messages = $_SESSION['messages'] ?? [];
    unset($_SESSION['messages']);

    return $messages;
}

/**
 * Affiche une vue à l'intérieur du gabarit commun : header.php + la vue + footer.php.
 *
 * @param string      $vue     Chemin dans app/views/, sans ".php" (ex. "faq/index")
 * @param array       $donnees Variables données à la vue : ['questions' => …] crée $questions
 * @param string|null $titre   Texte de l'onglet du navigateur ("Discountry - FAQ")
 * @param string|null $css     Nom d'un fichier de public/css/pages/, sans ".css" (ex. "faq")
 * @param string|null $theme   'sombre' pour le thème sombre (classe body.theme-sombre), ou null
 * @param string|null $polices URL Google Fonts supplémentaire pour cette page, ou null
 */
function rendreVue(string $vue, array $donnees = [], ?string $titre = null, ?string $css = null, ?string $theme = null, ?string $polices = null): void
{
    // extract() transforme chaque clé du tableau en variable : ['questions' => …] -> $questions.
    // EXTR_SKIP : une donnée ne peut pas écraser une variable déjà présente ($vue, $titre…).
    extract($donnees, EXTR_SKIP);

    // Variables utilisées par le gabarit (header.php).
    $messages = lireMessages();
    $utilisateur = utilisateurConnecte();

    require __DIR__ . '/views/layout/header.php';
    require __DIR__ . '/views/' . $vue . '.php';
    require __DIR__ . '/views/layout/footer.php';
}

/**
 * Affiche une page d'erreur avec le bon code HTTP, puis ARRÊTE le script.
 * Codes prévus : 403 (accès refusé), 404 (introuvable), 500 (erreur du serveur).
 *
 * Le type de retour "never" signifie : cette fonction ne rend jamais la main.
 */
function afficherErreur(int $code, ?string $precision = null): never
{
    http_response_code($code);
    rendreVue('erreurs/' . $code, ['precision' => $precision], 'Erreur ' . $code);
    exit;
}
