
<?php
/**
 * VUE — Formulaire de signalement d'un lieu ou d'une photo.
 *
 * Variables fournies par SignalementController :
 *   $request : SignalementRequest
 *   $lieu    : informations du lieu
 *   $photo   : informations de la photo ou null
 */
?>

<section class="formulaire-signalement">
    <h1>Signaler <?= $photo !== null ? 'une photo' : 'un lieu' ?></h1>

    <p>
        Tu souhaites signaler le lieu :
        <strong><?= htmlspecialchars($lieu['nom']) ?></strong>
    </p>

    <?php if ($photo !== null): ?>
        <p>
            Photo signalée :
            <strong><?= htmlspecialchars($photo['chemin']) ?></strong>
        </p>
    <?php endif; ?>

    <form method="POST">
        <?= champCsrf() ?>

        <label for="motif">Motif du signalement</label>

        <textarea
            id="motif"
            name="motif"
            required
            maxlength="255"
        ><?= htmlspecialchars($request->ancien('motif') ?? '') ?></textarea>

        <?php if ($request->erreur('motif')): ?>
            <p class="erreur">
                <?= htmlspecialchars($request->erreur('motif')) ?>
            </p>
        <?php endif; ?>

        <button type="submit">Envoyer le signalement</button>
    </form>
</section>
