<?php
/** Liste des pages modifiables. Reçoit : $pages (PageController::adminListe). */
$menuActif = 'pages';
require __DIR__ . '/../admin/menu.php';
?>
<div class="admin-contenu">
    <h1>CGU et mentions légales</h1>
    <p class="admin-chapo">Ces deux pages sont affichées sur le site à partir du texte écrit ici. Tant qu'aucune modification n'est enregistrée, c'est le texte de départ qui s'affiche.</p>

    <table class="table-admin">
        <thead>
        <tr>
            <th>Page</th>
            <th>Dernière modification</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($pages as $page): ?>
            <tr>
                <td><?= e($page['titre']) ?></td>
                <td><?= $page['personnalise'] ? e($page['date']) : 'Texte de départ (jamais modifié)' ?></td>
                <td>
                    <div class="actions-admin">
                    <a href="?route=admin/pages/modifier&amp;code=<?= e($page['code']) ?>">Modifier</a>
                    <a href="?route=<?= e($page['route_publique']) ?>">Voir la page</a>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
