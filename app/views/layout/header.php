<?php
/**
 * GABARIT — haut de toutes les pages. Ne pas modifier pour une seule page.
 *
 * Variables fournies par rendreVue() (app/outils.php) :
 *   $titre       texte de l'onglet (ou null)
 *   $css         nom du fichier CSS propre à la page (ou null)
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
    <!-- Polices de la charte. Sans connexion Internet, les polices de secours de style.css prennent le relais. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/menu.css">
    <?php if ($css !== null): ?>
        <link rel="stylesheet" href="css/pages/<?= e($css) ?>.css">
    <?php endif; ?>
</head>
<body>

<header class="entete">
    <div class="conteneur entete-contenu">
        <a href="?route=accueil" class="logo">Discountry</a>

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
            <a href="?route=accueil">Accueil</a>
            <a href="?route=villes">Villes</a>
            <a href="?route=lieux">Lieux</a>

            <?php if ($utilisateur !== null && $utilisateur['code_role'] === 'admin'): ?>
                <a href="?route=admin/faq">Backoffice</a>
            <?php endif; ?>

            <?php if ($utilisateur !== null): ?>
                <span><?= e($utilisateur['pseudo']) ?></span>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="conteneur">
    <?php foreach ($messages as $message): ?>
        <p class="message-flash message-flash-<?= e($message['type']) ?>"><?= e($message['texte']) ?></p>
    <?php endforeach; ?>
