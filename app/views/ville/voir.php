<?php
/**
 * VUE de la page d'une ville (Timothy).
 * Style "verre" repris de la page de connexion (theme: 'verre' dans le controleur).
 *
 * Variables transmises par VilleController::voir() :
 * @var array $ville
 * @var array $photos
 * @var array $quartiers
 * @var array $celebres
 * @var array $pepites
 */

// Les deux sections de lieux, affichees avec le meme code (boucle plus bas).
$sections = [
    'Lieux célèbres' => $celebres,
    'Pépites'        => $pepites,
];
?>
<div class="page-villes">
<div class="vl-contenu">

    <a class="vl-retour" href="?route=villes">&larr; Toutes les villes</a>

    <!-- GRAND PANNEAU : les photos de la ville en fond, le nom par-dessus.
         La 1re photo (ordre 0) est la plus representative de la ville. -->
    <section class="vl-verre vl-hero">
        <div class="vl-diaporama vl-hero-cadre" data-defilement="auto">

            <?php foreach ($photos as $index => $photo): ?>
                <img
                    class="vl-diapo<?= $index === 0 ? ' vl-diapo-active' : '' ?>"
                    src="<?= e($photo['chemin']) ?>"
                    alt="<?= e($photo['legende'] ?? $ville['nom']) ?>"
                    <?= $index === 0 ? '' : 'loading="lazy"' ?>
                >
            <?php endforeach; ?>

            <!-- Degrade sombre en bas : le texte blanc reste lisible sur n'importe quelle photo -->
            <div class="vl-hero-voile"></div>

            <div class="vl-hero-texte">
                <p class="vl-hero-region"><?= e($ville['region']) ?></p>
                <h1 class="vl-hero-nom"><?= e($ville['nom']) ?></h1>

                <?php if ($ville['description'] !== null): ?>
                    <p class="vl-hero-description"><?= e($ville['description']) ?></p>
                <?php endif; ?>

                <p class="vl-chiffres">
                    <span><?= count($celebres) ?> célèbres</span>
                    <span><?= count($pepites) ?> pépites</span>
                    <span><?= count($quartiers) ?> quartiers</span>
                </p>
            </div>

            <?php if (count($photos) > 1): ?>
                <!-- Fleches : photo precedente / suivante (js/ville.js) -->
                <button type="button" class="vl-fleche vl-fleche-gauche" aria-label="Photo précédente">&#8249;</button>
                <button type="button" class="vl-fleche vl-fleche-droite" aria-label="Photo suivante">&#8250;</button>

                <!-- Un point par photo, pour voir ou on en est -->
                <div class="vl-points" aria-hidden="true">
                    <?php foreach ($photos as $index => $photo): ?>
                        <span class="vl-point<?= $index === 0 ? ' vl-point-actif' : '' ?>"></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <?php if (!empty($quartiers)): ?>
        <section class="vl-bloc">
            <h2>Les quartiers</h2>
            <ul class="vl-quartiers">
                <?php foreach ($quartiers as $quartier): ?>
                    <li><?= e($quartier['nom']) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <?php foreach ($sections as $titreSection => $lieux): ?>

        <section class="vl-bloc">
            <h2><?= e($titreSection) ?></h2>

            <?php if (empty($lieux)): ?>
                <p class="vl-absence">Aucun lieu dans cette catégorie pour le moment.</p>
            <?php else: ?>

                <div class="vl-grille vl-grille-lieux">
                    <?php foreach ($lieux as $lieu): ?>

                        <article class="vl-verre vl-carte">

                            <?php if (!empty($lieu['photos'])): ?>
                                <!-- Photos du lieu : defilent au survol, ou avec les fleches.
                                     Les boutons ne sont pas dans le lien <a> (interdit en HTML) :
                                     un lien invisible couvre la photo pour la rendre cliquable. -->
                                <div class="vl-diaporama vl-photo" data-defilement="survol">
                                    <?php foreach ($lieu['photos'] as $index => $chemin): ?>
                                        <img
                                            class="vl-diapo<?= $index === 0 ? ' vl-diapo-active' : '' ?>"
                                            src="<?= e($chemin) ?>"
                                            alt="<?= e($lieu['nom']) ?>"
                                            loading="lazy"
                                        >
                                    <?php endforeach; ?>

                                    <a class="vl-lien-photo" href="?route=lieu&id=<?= (int) $lieu['id_lieu'] ?>" tabindex="-1" aria-hidden="true"></a>

                                    <?php if (count($lieu['photos']) > 1): ?>
                                        <button type="button" class="vl-fleche vl-fleche-gauche" aria-label="Photo précédente">&#8249;</button>
                                        <button type="button" class="vl-fleche vl-fleche-droite" aria-label="Photo suivante">&#8250;</button>
                                        <span class="vl-compteur"><?= count($lieu['photos']) ?> photos</span>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="vl-photo vl-photo-absente">Aucune photo</div>
                            <?php endif; ?>

                            <a class="vl-carte-texte" href="?route=lieu&id=<?= (int) $lieu['id_lieu'] ?>">
                                <span class="pastille pastille-<?= e($lieu['statut']) ?>">
                                    <?= $lieu['statut'] === 'pepite' ? 'Pépite' : 'Célèbre' ?>
                                </span>

                                <h3><?= e($lieu['nom']) ?></h3>

                                <p class="vl-infos">
                                    <?= e($lieu['types']) ?>
                                    <?php if ($lieu['quartier'] !== null): ?>
                                        · <?= e($lieu['quartier']) ?>
                                    <?php endif; ?>
                                </p>

                                <p class="vl-infos">
                                    <?php if ($lieu['moyenne'] !== null): ?>
                                        ★ <?= number_format((float) $lieu['moyenne'], 1, ',', ' ') ?>/5
                                        (<?= (int) $lieu['nombre_avis'] ?> avis)
                                    <?php else: ?>
                                        Pas encore d'avis
                                    <?php endif; ?>
                                </p>
                            </a>

                        </article>

                    <?php endforeach; ?>
                </div>

            <?php endif; ?>
        </section>

    <?php endforeach; ?>

</div>
</div>

<script src="js/ville.js" defer></script>
