<?php
/**
 * VUE — Formulaire de signalement d'un lieu.
 *
 * Variables fournies par SignalementController :
 *   $request : SignalementRequest
 *   $lieu    : informations du lieu
 */
?>

<section class="formulaire-signalement">
    <h1>Signaler un lieu</h1>

    <p>
        Tu souhaites signaler le lieu :
        <strong><?= htmlspecialchars($lieu['nom']) ?></strong>
    </p>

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