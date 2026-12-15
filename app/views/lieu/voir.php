
<?php
/**
 * Fiche individuelle d'un lieu.
 *
 * Variables transmises par LieuController::voir().
 *
 * @var array $lieu
 * @var array $types
 * @var array $photos
 * @var array $avis
 * @var array $statistiques
 * @var string|null $lienOfficiel
 */
?>

<a class="retour-lieux" href="?route=lieux">
    &larr; Retour aux lieux
</a>

<section class="fiche-lieu">

    <header class="fiche-lieu-entete">
        <div>
            <h1><?= e($lieu['nom']) ?></h1>

            <span class="pastille pastille-<?= e($lieu['statut']) ?>">
                <?= $lieu['statut'] === 'pepite' ? 'Pépite' : 'Célèbre' ?>
            </span>
        </div>

        <div class="fiche-lieu-types">
            <?php foreach ($types as $type): ?>
                <span class="type-lieu"><?= e($type['libelle']) ?></span>
            <?php endforeach; ?>
        </div>
    </header>

    
    <section class="galerie-lieu" aria-label="Photos du lieu">
        <?php if (empty($photos)): ?>
            <p class="absence-donnee">Aucune photo disponible pour ce lieu.</p>
        <?php else: ?>
            <?php foreach ($photos as $index => $photo): ?>
                <figure class="photo-lieu">
                    <img
                        src="<?= e($photo['chemin']) ?>"
                        alt="<?= e($lieu['nom']) ?> - photo <?= $index + 1 ?>"
                        loading="<?= $index === 0 ? 'eager' : 'lazy' ?>"
                    >

                    <a
                        href="?route=lieu/signaler&id=<?= (int) $lieu['id_lieu'] ?>&photo=<?= (int) $photo['id_photo'] ?>"
                        class="signaler-photo"
                    >
                        Signaler cette photo
                    </a>
                </figure>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>


    <div class="fiche-lieu-contenu">

        <section class="informations-lieu">
            <h2>Informations pratiques</h2>

            <?php
            $adresseAffichee = trim($lieu['adresse'] ?? '');
            $ville = trim($lieu['ville'] ?? '');

            // Ajouter la ville uniquement si elle n'est pas déjà présente.
            if (
                $ville !== ''
                && stripos($adresseAffichee, $ville) === false
            ) {
                $adresseAffichee .= ($adresseAffichee !== '' ? ', ' : '') . $ville;
            }
            ?>

            <p>
                <strong>Adresse :</strong>
                <?= e($adresseAffichee) ?>
            </p>

            <?php if (!empty($lieu['horaires'])): ?>
                <p>
                    <strong>Horaires :</strong>
                    <?= e($lieu['horaires']) ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($lieu['prix'])): ?>
                <p>
                    <strong>Prix :</strong>
                    <?= e($lieu['prix']) ?>
                </p>
            <?php endif; ?>

            <?php if ($lienOfficiel !== null): ?>
                <p>
                    <strong>Site officiel :</strong>
                    <a href="<?= e($lienOfficiel) ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        Visiter le site officiel
                    </a>
                </p>
            <?php endif; ?>
        </section>

        <?php if (!empty($lieu['description'])): ?>
            <section class="description-lieu">
                <h2>Description</h2>
                <p><?= nl2br(e($lieu['description'])) ?></p>
            </section>
        <?php endif; ?>

        <?php if (!empty($lieu['conseil'])): ?>
            <section class="conseil-lieu">
                <h2>Conseil</h2>
                <p><?= nl2br(e($lieu['conseil'])) ?></p>
            </section>
        <?php endif; ?>

        <?php if (
            $lieu['statut'] === 'pepite'
            && !empty($lieu['pseudo_proposeur'])
        ): ?>
            <p class="proposeur-lieu">
                Proposé par <strong><?= e($lieu['pseudo_proposeur']) ?></strong>
            </p>
        <?php endif; ?>

    </div>

    <section class="avis-lieu">
        <h2>Avis des visiteurs</h2>

        <div class="statistiques-avis">
            <?php if ($statistiques['nombre_avis'] > 0): ?>
                <p class="note-moyenne">
                    <strong>
                        <?= e(number_format($statistiques['moyenne'], 1, ',', ' ')) ?>/5
                    </strong>
                    sur <?= e($statistiques['nombre_avis']) ?> avis
                </p>
            <?php else: ?>
                <p>Aucun avis pour le moment.</p>
            <?php endif; ?>
        </div>

        <?php foreach ($avis as $unAvis): ?>
            <article class="avis-item">

                <div class="avis-entete">
                    <strong><?= e($unAvis['pseudo']) ?></strong>
                    <span class="note-avis">
                        <?= e($unAvis['note']) ?>/5
                    </span>
                </div>

                <?php if (!empty($unAvis['date_avis'])): ?>
                    <p class="date-avis">
                        Publié le
                        <?= e(date('d/m/Y', strtotime($unAvis['date_avis']))) ?>
                    </p>
                <?php endif; ?>

                <?php if (!empty($unAvis['date_visite'])): ?>
                    <p>
                        <strong>Date de visite :</strong>
                        <?= e(date('d/m/Y', strtotime($unAvis['date_visite']))) ?>
                    </p>
                <?php endif; ?>

                <?php if (!empty($unAvis['commentaire'])): ?>
                    <p><?= nl2br(e($unAvis['commentaire'])) ?></p>
                <?php endif; ?>

                <?php if (!empty($unAvis['reponse'])): ?>
                    <div class="reponse-commercant">
                        <strong>Réponse du commerçant</strong>
                        <p><?= nl2br(e($unAvis['reponse'])) ?></p>
                    </div>
                <?php endif; ?>

            </article>
        <?php endforeach; ?>
    </section>

    <section class="actions-futures">
        <h2>Actions sur ce lieu</h2>
        <p>
            Les emplacements des fonctionnalités suivantes sont prévus :
            notation et commentaire, ajout aux favoris, signalement et revendication.
        </p>
    </section>

</section>
