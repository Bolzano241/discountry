<?php
/** Un message du formulaire de contact. Reçoit : $messageContact (ContactController::adminVoir). */
$menuActif = 'messages';
require __DIR__ . '/../admin/menu.php';

// Lien « Répondre » : ouvre le logiciel de messagerie de l'admin, adresse et objet déjà remplis
$lienReponse = 'mailto:' . rawurlencode($messageContact['email']) . '?subject=' . rawurlencode('Re : ' . $messageContact['sujet']);
?>
<div class="admin-contenu">
    <p><a href="?route=admin/messages">← Tous les messages</a></p>

    <h1><?= e($messageContact['sujet']) ?></h1>

    <dl class="infos-message">
        <div><dt>De</dt><dd><?= e($messageContact['nom']) ?></dd></div>
        <div><dt>E-mail</dt><dd><a href="<?= e($lienReponse) ?>"><?= e($messageContact['email']) ?></a></dd></div>
        <div><dt>Reçu le</dt><dd><?= e(FormatTexte::dateFrancaise($messageContact['date_envoi'])) ?></dd></div>
        <div><dt>Compte</dt><dd><?= $messageContact['id_utilisateur'] !== null ? 'Membre connecté lors de l\'envoi' : 'Visiteur sans compte' ?></dd></div>
    </dl>

    <!-- nl2br(e(...)) : le texte est échappé d'abord, puis les retours à la ligne deviennent des <br> -->
    <div class="texte-message"><?= nl2br(e($messageContact['message'])) ?></div>

    <div class="actions-admin actions-message">
        <a href="<?= e($lienReponse) ?>" class="bouton">Répondre par e-mail</a>

        <form method="post" action="?route=admin/messages/lu">
            <?= champCsrf() ?>
            <input type="hidden" name="id" value="<?= e($messageContact['id_message']) ?>">
            <input type="hidden" name="lu" value="0">
            <button type="submit" class="bouton bouton-secondaire">Marquer comme non lu</button>
        </form>

        <form method="post" action="?route=admin/messages/supprimer">
            <?= champCsrf() ?>
            <input type="hidden" name="id" value="<?= e($messageContact['id_message']) ?>">
            <button type="submit" class="bouton-danger">Supprimer</button>
        </form>
    </div>
</div>
