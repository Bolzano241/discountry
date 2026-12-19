<?php
/**
 * Menu commun des pages du backoffice. Chaque vue pose $menuActif ('faq', 'messages' ou
 * 'pages') avant de l'inclure : require __DIR__ . '/../admin/menu.php';
 */
$menuActif = $menuActif ?? '';
?>
<nav class="menu-admin" aria-label="Backoffice">
    <a href="?route=admin/faq"<?= $menuActif === 'faq' ? ' aria-current="page"' : '' ?>>FAQ</a>
    <a href="?route=admin/messages"<?= $menuActif === 'messages' ? ' aria-current="page"' : '' ?>>Messages</a>
    <a href="?route=admin/pages"<?= $menuActif === 'pages' ? ' aria-current="page"' : '' ?>>CGU et mentions légales</a>
</nav>
