<?php
/**
 * Formulaire de modification d'une page (CGU ou mentions légales). Reçoit de PageController :
 *   $code     'cgu' ou 'mentions_legales'
 *   $request  la PageRequest : ancien() pour les valeurs, erreur() pour les messages
 *   $page     les valeurs de départ (titre, contenu)
 */
$menuActif = 'pages';
require __DIR__ . '/../admin/menu.php';
?>
<div class="admin-contenu">
    <h1>Modifier : <?= e($page['titre']) ?></h1>

    <form method="post" action="?route=admin/pages/modifier&amp;code=<?= e($code) ?>" class="formulaire">
        <?= champCsrf() ?>

        <div class="champ">
            <label for="titre">Titre de la page</label>
            <input type="text" id="titre" name="titre" maxlength="150" required
                   value="<?= e($request->ancien('titre', $page['titre'])) ?>">
            <?php if ($request->erreur('titre')): ?>
                <p class="erreur-champ"><?= e($request->erreur('titre')) ?></p>
            <?php endif; ?>
        </div>

        <div class="champ">
            <label for="contenu">Texte de la page</label>
            <textarea id="contenu" name="contenu" class="zone-texte" rows="28" maxlength="20000" required
                      aria-describedby="aide-format"><?= e($request->ancien('contenu', $page['contenu'])) ?></textarea>
            <?php if ($request->erreur('contenu')): ?>
                <p class="erreur-champ"><?= e($request->erreur('contenu')) ?></p>
            <?php endif; ?>
        </div>

        <details class="aide-format" id="aide-format">
            <summary>Comment écrire le texte ?</summary>
            <p>Pas de HTML : un texte simple, avec quelques signes.</p>
            <ul>
                <li><code>## Titre de la rubrique</code> commence une rubrique (obligatoire pour que la page s'affiche).</li>
                <li><code>## Titre {#identifiant}</code> choisit l'adresse de la rubrique (ex. <code>?route=cgu#contenus</code>). Facultatif.</li>
                <li><code>### Sous-titre</code> ajoute un sous-titre dans la rubrique.</li>
                <li>Une ligne vide sépare deux paragraphes.</li>
                <li><code>- un point</code> crée une liste (un tiret par ligne).</li>
                <li><code>| Titre A | Titre B |</code> crée un tableau (la première ligne est l'en-tête).</li>
                <li><code>Libellé :: valeur</code> crée une ligne « libellé / valeur » (surtout pour les mentions légales).</li>
                <li><code>**gras**</code> met en gras. <code>[texte](?route=faq)</code> crée un lien vers une page du site, <code>[texte](https://…)</code> vers un autre site.</li>
            </ul>
            <p>La page « CGU » commence par une rubrique « En bref » ; les autres rubriques apparaissent dans le sommaire.</p>
        </details>

        <button type="submit" class="bouton">Enregistrer</button>
        <a href="?route=admin/pages" class="bouton bouton-secondaire">Annuler</a>
    </form>
</div>
