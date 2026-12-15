<?php
// Formulaire « Proposer une pépite ». Variables : $request, $villes, $types

// Les types cochés avant l'envoi, pour les recocher s'il y a une erreur
$typesCoches = (array) ($request->donnees()['types'] ?? []);
?>
<h1>Proposer une pépite</h1>
<p class="intro-proposition">
    Vous connaissez un lieu que les touristes ne connaissent pas ? Proposez-le, un modérateur
    le vérifie avant qu'il apparaisse sur le site.
</p>

<form method="post" action="?route=proposer" class="formulaire" enctype="multipart/form-data">
    <?= champCsrf() ?>

    <div class="champ">
        <label for="nom">Nom du lieu</label>
        <input type="text" id="nom" name="nom" maxlength="150" required
               value="<?= e($request->ancien('nom')) ?>">
        <?php if ($request->erreur('nom')): ?>
            <p class="erreur-champ"><?= e($request->erreur('nom')) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="adresse">Adresse</label>
        <input type="text" id="adresse" name="adresse" maxlength="255" required
               value="<?= e($request->ancien('adresse')) ?>">
        <?php if ($request->erreur('adresse')): ?>
            <p class="erreur-champ"><?= e($request->erreur('adresse')) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="id_ville">Ville</label>
        <select id="id_ville" name="id_ville" required>
            <option value="">Choisir une ville</option>
            <?php foreach ($villes as $ville): ?>
                <option value="<?= e($ville['id_ville']) ?>"
                    <?= $request->ancien('id_ville') == $ville['id_ville'] ? 'selected' : '' ?>>
                    <?= e($ville['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($request->erreur('id_ville')): ?>
            <p class="erreur-champ"><?= e($request->erreur('id_ville')) ?></p>
        <?php endif; ?>
    </div>

    <fieldset class="champ champ-types">
        <legend>Type de lieu (un ou plusieurs)</legend>
        <?php foreach ($types as $type): ?>
            <label class="case">
                <input type="checkbox" name="types[]" value="<?= e($type['id_type']) ?>"
                    <?= in_array($type['id_type'], $typesCoches) ? 'checked' : '' ?>>
                <?= e($type['libelle']) ?>
            </label>
        <?php endforeach; ?>
        <?php if ($request->erreur('types')): ?>
            <p class="erreur-champ"><?= e($request->erreur('types')) ?></p>
        <?php endif; ?>
    </fieldset>

    <div class="champ">
        <label for="description">Description <span class="facultatif">(facultatif)</span></label>
        <textarea id="description" name="description"><?= e($request->ancien('description')) ?></textarea>
    </div>

    <div class="champ">
        <label for="conseil">Votre conseil <span class="facultatif">(facultatif)</span></label>
        <textarea id="conseil" name="conseil"
                  placeholder="Quand venir, quoi prendre…"><?= e($request->ancien('conseil')) ?></textarea>
    </div>

    <div class="champ">
        <label for="prix">Prix <span class="facultatif">(facultatif)</span></label>
        <input type="text" id="prix" name="prix" maxlength="50" placeholder="Gratuit, 12-20 €…"
               value="<?= e($request->ancien('prix')) ?>">
        <?php if ($request->erreur('prix')): ?>
            <p class="erreur-champ"><?= e($request->erreur('prix')) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="horaires">Horaires <span class="facultatif">(facultatif)</span></label>
        <input type="text" id="horaires" name="horaires" maxlength="255" placeholder="Mar-Dim 10h-18h"
               value="<?= e($request->ancien('horaires')) ?>">
        <?php if ($request->erreur('horaires')): ?>
            <p class="erreur-champ"><?= e($request->erreur('horaires')) ?></p>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="photo">Photo <span class="facultatif">(facultatif, JPG, PNG ou WebP, 2 Mo max)</span></label>
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
        <?php if ($request->erreur('photo')): ?>
            <p class="erreur-champ"><?= e($request->erreur('photo')) ?></p>
        <?php endif; ?>
    </div>

    <button type="submit" class="bouton">Envoyer ma proposition</button>
</form>
