<?php
/**
 * Mentions légales de Discountry.
 *
 * Le texte vient de la base (table `page`, modifiable par l'admin dans le backoffice) :
 * PageController::mentionsLegales() envoie ici
 *   $sections       les groupes (titre, id, blocs), découpés par FormatTexte::analyser()
 *   $dateMiseAJour  la date de dernière modification (null tant que c'est le texte de départ)
 *   $titrePage      le titre de la page
 * Chaque rubrique du texte devient une carte de verre.
 */
?>
<div class="page-mentions">

    <header class="entete-page">
        <p class="surtitre">Discountry · informations légales</p>
        <h1><?= e($titrePage) ?></h1>
<?php if ($dateMiseAJour !== null): ?>
        <p class="date-maj">Dernière mise à jour : <?= e($dateMiseAJour) ?></p>
<?php endif; ?>
    </header>

<?php foreach ($sections as $section): ?>
    <section class="groupe-mentions" id="<?= e($section['id']) ?>">
        <h2><?= e($section['titre']) ?></h2>
        <?= FormatTexte::blocs($section['blocs']) ?>
    </section>
<?php endforeach; ?>

</div>
