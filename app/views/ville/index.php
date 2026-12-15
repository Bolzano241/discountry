<?php
/**
 * VUE de la page "Les villes" (Timothy).
 * Style "verre" repris de la page de connexion (theme: 'verre' dans le controleur).
 *
 * Variable transmise par VilleController::index() :
 * @var array $villes  chaque ville a une cle 'photos' (liste des chemins)
 */
?>
<div class="page-villes">
<div class="vl-contenu">

    <section class="vl-verre vl-entete">
        <h1>Les villes</h1>
        <p class="vl-sous-titre">Choisis une ville pour découvrir ses lieux célèbres et ses pépites.</p>
    </section>

    <?php if (empty($villes)): ?>

        <p class="vl-absence">Aucune ville n'est disponible pour le moment.</p>

    <?php else: ?>

        <div class="vl-grille vl-grille-villes">

            <?php foreach ($villes as $ville): ?>

                <article class="vl-verre vl-carte">

                    <!-- Photo de la ville avec son nom par-dessus.
                         Les photos defilent au survol, ou avec les fleches. -->
                    <div class="vl-diaporama vl-photo vl-photo-ville" data-defilement="survol">
                        <?php foreach ($ville['photos'] as $index => $chemin): ?>
                            <img
                                class="vl-diapo<?= $index === 0 ? ' vl-diapo-active' : '' ?>"
                                src="<?= e($chemin) ?>"
                                alt="<?= e($ville['nom']) ?>"
                                loading="lazy"
                            >
                        <?php endforeach; ?>

                        <div class="vl-hero-voile"></div>

                        <!-- Le nom est dans le lien : cliquer n'importe ou sur la photo ouvre la ville -->
                        <a class="vl-lien-photo vl-nom-sur-photo" href="?route=ville&id=<?= (int) $ville['id_ville'] ?>">
                            <span class="vl-hero-region"><?= e($ville['region']) ?></span>
                            <span class="vl-nom-ville"><?= e($ville['nom']) ?></span>
                        </a>

                        <?php if (count($ville['photos']) > 1): ?>
                            <button type="button" class="vl-fleche vl-fleche-gauche" aria-label="Photo précédente">&#8249;</button>
                            <button type="button" class="vl-fleche vl-fleche-droite" aria-label="Photo suivante">&#8250;</button>
                        <?php endif; ?>
                    </div>

                    <a class="vl-carte-texte" href="?route=ville&id=<?= (int) $ville['id_ville'] ?>">
                        <?php if ($ville['description'] !== null): ?>
                            <p class="vl-description"><?= e($ville['description']) ?></p>
                        <?php endif; ?>

                        <p class="vl-nombre">
                            <?= (int) $ville['nombre_lieux'] ?>
                            <?= (int) $ville['nombre_lieux'] > 1 ? 'lieux' : 'lieu' ?> à découvrir &rarr;
                        </p>
                    </a>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>
</div>

<script src="js/ville.js" defer></script>
