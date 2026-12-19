<?php
/**
 * Conditions générales d'utilisation de Discountry.
 *
 * Le texte vient de la base (table `page`, modifiable par l'admin dans le backoffice) :
 * PageController::cgu() envoie ici
 *   $sections       les rubriques (titre, id, blocs), découpées par FormatTexte::analyser()
 *   $dateMiseAJour  la date de dernière modification (null tant que c'est le texte de départ)
 *   $titrePage      le titre de la page
 *
 * Un seul texte est affiché à la fois : « En bref » d'abord, puis la rubrique choisie dans le
 * sommaire (voir le script en bas). La rubrique dont l'identifiant est « en-bref » est l'encadré
 * d'ouverture ; toutes les autres sont numérotées.
 */

$enBref = null;
$rubriques = [];

foreach ($sections as $section) {
    if ($section['id'] === 'en-bref' && $enBref === null) {
        $enBref = $section;
    } else {
        $rubriques[] = $section;
    }
}
?>
<div class="page-cgu">

    <header class="entete-page">
        <p class="surtitre">Discountry · conditions d'utilisation</p>
        <h1><?= e($titrePage) ?></h1>
<?php if ($dateMiseAJour !== null): ?>
        <p class="date-maj">Dernière mise à jour : <?= e($dateMiseAJour) ?></p>
<?php endif; ?>
    </header>

    <nav class="sommaire-lateral" aria-label="Sommaire">
        <p class="sommaire-titre">Sommaire</p>
        <ol>
<?php if ($enBref !== null): ?>
            <li class="sans-numero"><a href="#en-bref"><?= e($enBref['titre']) ?></a></li>
<?php endif; ?>
<?php foreach ($rubriques as $rubrique): ?>
            <li><a href="#<?= e($rubrique['id']) ?>"><?= e($rubrique['titre']) ?></a></li>
<?php endforeach; ?>
        </ol>
    </nav>

    <div class="texte-cgu">

        <details class="sommaire-mobile" id="sommaire">
            <summary>Sommaire (<?= count($rubriques) ?> rubriques)</summary>
            <ol>
<?php if ($enBref !== null): ?>
                <li class="sans-numero"><a href="#en-bref"><?= e($enBref['titre']) ?></a></li>
<?php endif; ?>
<?php foreach ($rubriques as $rubrique): ?>
                <li><a href="#<?= e($rubrique['id']) ?>"><?= e($rubrique['titre']) ?></a></li>
<?php endforeach; ?>
            </ol>
        </details>

<?php if ($enBref !== null): ?>
        <aside id="en-bref" class="en-bref">
            <h2><?= e($enBref['titre']) ?></h2>
            <?= FormatTexte::blocs($enBref['blocs']) ?>
            <p class="invite-sommaire">Choisis une rubrique dans le sommaire pour lire son texte.</p>
        </aside>
<?php endif; ?>
<?php foreach ($rubriques as $rubrique): ?>
        <section id="<?= e($rubrique['id']) ?>" class="rubrique-cgu">
            <h2><?= e($rubrique['titre']) ?></h2>
            <div class="rubrique-corps">
                <?= FormatTexte::blocs($rubrique['blocs']) ?>
            </div>
        </section>
<?php endforeach; ?>

    </div>

</div>

<script>
/* Un seul texte affiché à la fois : « En bref » au départ, puis la rubrique choisie dans le sommaire.
   Sans JavaScript, tout le texte reste affiché à la suite (la page reste utilisable). */
(function () {
    var texte = document.querySelector('.texte-cgu');
    var panneaux = Array.prototype.slice.call(document.querySelectorAll('#en-bref, .rubrique-cgu'));
    if (!texte || panneaux.length < 2) { return; }

    var liens = document.querySelectorAll('.sommaire-lateral a, .sommaire-mobile a');
    var sommaireMobile = document.getElementById('sommaire');
    var numero = 0;

    texte.classList.add('js-onglets');

    // Numérote les rubriques réellement présentes (celles qui sont masquées ne comptent pas)
    panneaux.forEach(function (panneau) {
        if (panneau.classList.contains('rubrique-cgu')) {
            numero += 1;
            panneau.querySelector('h2').setAttribute('data-num', numero);
        }
    });

    function afficher(id, defiler) {
        var choisi = panneaux.filter(function (p) { return p.id === id; })[0] || panneaux[0];

        panneaux.forEach(function (p) { p.hidden = (p !== choisi); });

        liens.forEach(function (lien) {
            if (lien.getAttribute('href') === '#' + choisi.id) {
                lien.setAttribute('aria-current', 'true');
            } else {
                lien.removeAttribute('aria-current');
            }
        });

        if (sommaireMobile) { sommaireMobile.open = false; }
        if (defiler && texte.getBoundingClientRect().top < 0) { texte.scrollIntoView(); }
    }

    function suivreAdresse(defiler) {
        var id = decodeURIComponent(window.location.hash.slice(1));
        var cible = id ? document.getElementById(id) : null;
        var panneau = cible ? cible.closest('#en-bref, .rubrique-cgu') : null;

        afficher(panneau ? panneau.id : 'en-bref', defiler);
        if (cible && panneau && cible !== panneau) { cible.scrollIntoView(); }
    }

    window.addEventListener('hashchange', function () { suivreAdresse(true); });
    suivreAdresse(false);
})();
</script>
