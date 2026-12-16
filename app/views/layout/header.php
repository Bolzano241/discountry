<?php
/**
 * GABARIT — haut de toutes les pages. Ne pas modifier pour une seule page.
 *
 * Variables fournies par rendreVue() (app/outils.php) :
 *   $titre       texte de l'onglet (ou null)
 *   $css         nom du fichier CSS propre à la page (ou null)
 *   $theme       'verre' pour le thème verre (classe body.theme-verre), ou null
 *   $polices     URL Google Fonts supplémentaire pour cette page, ou null
 *   $messages    messages à afficher une fois ("Question ajoutée.")
 *   $utilisateur l'utilisateur connecté, ou null pour un visiteur
 *
 * Les chemins "css/…", "img/…", "js/…" sont relatifs à public/ : comme TOUTES les pages
 * passent par public/index.php, ils fonctionnent partout, quel que soit le nom du
 * dossier d'installation.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Discountry<?= $titre !== null ? ' - ' . e($titre) : '' ?></title>
    <link rel="icon" href="img/logos/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" href="img/logos/favicon-32.png">
    <link rel="apple-touch-icon" href="img/logos/apple-touch-icon.png">
    <!-- Polices de la charte. Sans connexion Internet, les polices de secours de style.css prennent le relais. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <?php if ($polices !== null): ?>
        <link rel="stylesheet" href="<?= e($polices) ?>">
    <?php endif; ?>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/menu.css">
    <?php if ($css !== null): ?>
        <link rel="stylesheet" href="css/pages/<?= e($css) ?>.css">
    <?php endif; ?>
</head>
<body<?php if ($theme === 'verre'): ?> class="theme-verre"<?php endif; ?>>

<?php $routeActuelle = $_GET['route'] ?? ''; ?>
<header class="entete">
    <div class="entete-contenu">
        <a href="?route=accueil" class="logo" aria-label="Discountry, accueil">
            <img src="img/logos/discountry-logo-nav.png" alt="Discountry">
        </a>

        <!-- Bouton burger de Maëlle : visible seulement sur téléphone (voir css/menu.css et js/app.js) -->
        <button
            class="bouton-menu"
            type="button"
            aria-label="Ouvrir le menu"
            aria-expanded="false"
            aria-controls="menu-principal"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="menu-principal" id="menu-principal">
            <a href="?route=accueil"<?php if ($routeActuelle === 'accueil'): ?> aria-current="page"<?php endif; ?>>Accueil</a>
            <a href="?route=villes"<?php if ($routeActuelle === 'villes'): ?> aria-current="page"<?php endif; ?>>Villes</a>
            <a href="?route=lieux"<?php if ($routeActuelle === 'lieux'): ?> aria-current="page"<?php endif; ?>>Lieux</a>
            <?php if ($utilisateur !== null && $utilisateur['code_role'] === 'admin'): ?>
                <a href="?route=admin/faq">Backoffice</a>
            <?php endif; ?>

            <?php if ($utilisateur !== null): ?>
                <a href="?route=profil"<?php if ($routeActuelle === 'profil'): ?> aria-current="page"<?php endif; ?>><?= e($utilisateur['pseudo']) ?></a>
                <!-- Un simple <a> suffirait pour naviguer, mais pas pour SE DÉCONNECTER :
                     un lien GET pourrait être déclenché à l'insu de l'utilisateur par un
                     autre site (<img src="?route=deconnexion">). Un formulaire POST avec
                     jeton CSRF ne peut être envoyé que depuis ce site, volontairement. -->
                <form method="post" action="?route=deconnexion">
                    <?= champCsrf() ?>
                    <button type="submit" class="bouton-deconnexion">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="?route=connexion"<?php if ($routeActuelle === 'connexion'): ?> aria-current="page"<?php endif; ?>>Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="conteneur">
    <?php if ($messages !== []): ?>
        <div class="messages-flash" role="status" aria-live="polite">
            <?php foreach ($messages as $message): ?>
                <p class="message-flash message-flash-<?= e($message['type']) ?>"><?= e($message['texte']) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
