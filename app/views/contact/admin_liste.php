<?php
/** Liste des messages reçus par le formulaire de contact. Reçoit : $messagesRecus, $nonLus (ContactController::adminListe). */
$menuActif = 'messages';
require __DIR__ . '/../admin/menu.php';
?>
<div class="admin-contenu">
    <h1>Messages reçus</h1>
    <p class="admin-chapo">
        <?= $nonLus === 0 ? 'Aucun message non lu.' : ($nonLus === 1 ? '1 message non lu.' : $nonLus . ' messages non lus.') ?>
        Les messages viennent du formulaire de la page <a href="?route=contact">Contact</a>.
    </p>

<?php if (empty($messagesRecus)): ?>
    <p>Aucun message pour l'instant.</p>
<?php else: ?>
    <table class="table-admin">
        <thead>
        <tr>
            <th>Reçu le</th>
            <th>De</th>
            <th>Motif</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($messagesRecus as $courrier): ?>
            <tr<?= $courrier['lu'] ? '' : ' class="message-non-lu"' ?>>
                <td><?= e(FormatTexte::dateFrancaise($courrier['date_envoi'])) ?></td>
                <td>
                    <?= e($courrier['nom']) ?><br>
                    <span class="petit"><?= e($courrier['email']) ?></span>
                </td>
                <td>
                    <?php if (!$courrier['lu']): ?><span class="badge-non-lu">Non lu</span><?php endif; ?>
                    <?= e($courrier['sujet']) ?>
                </td>
                <td>
                    <div class="actions-admin">
                    <a href="?route=admin/messages/voir&amp;id=<?= e($courrier['id_message']) ?>">Lire</a>

                    <!-- Marquer lu / non lu et supprimer = formulaires POST avec jeton (voir Controller::exigerPost) -->
                    <form method="post" action="?route=admin/messages/lu">
                        <?= champCsrf() ?>
                        <input type="hidden" name="id" value="<?= e($courrier['id_message']) ?>">
                        <input type="hidden" name="lu" value="<?= $courrier['lu'] ? '0' : '1' ?>">
                        <button type="submit" class="bouton-secondaire"><?= $courrier['lu'] ? 'Marquer non lu' : 'Marquer lu' ?></button>
                    </form>

                    <form method="post" action="?route=admin/messages/supprimer">
                        <?= champCsrf() ?>
                        <input type="hidden" name="id" value="<?= e($courrier['id_message']) ?>">
                        <button type="submit" class="bouton-danger">Supprimer</button>
                    </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
