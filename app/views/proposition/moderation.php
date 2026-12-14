<?php // Espace modérateur. Variable : $pepites (avec leurs types et leurs photos) ?>
<h1>Pépites à valider</h1>

<?php if (empty($pepites)): ?>
    <p>Aucune pépite en attente.</p>
<?php else: ?>
    <p><?= count($pepites) ?> pépite(s) en attente, les plus anciennes d'abord.</p>

    <?php foreach ($pepites as $pepite): ?>
        <article class="carte-pepite">
            <h2><?= e($pepite['nom']) ?></h2>
            <p class="infos-pepite">
                <?= e($pepite['ville']) ?> · <?= e($pepite['adresse']) ?>
                · Proposé par <?= e($pepite['pseudo_proposeur'] ?? 'compte supprimé') ?>
            </p>

            <p>
                <?php foreach ($pepite['types'] as $type): ?>
                    <span class="etiquette-type"><?= e($type['libelle']) ?></span>
                <?php endforeach; ?>
            </p>

            <?php foreach ($pepite['photos'] as $photo): ?>
                <img src="<?= e($photo['chemin']) ?>" alt="Photo de <?= e($pepite['nom']) ?>" class="photo-pepite">
            <?php endforeach; ?>

            <?php if ($pepite['description']): ?>
                <p><strong>Description :</strong> <?= e($pepite['description']) ?></p>
            <?php endif; ?>
            <?php if ($pepite['conseil']): ?>
                <p><strong>Conseil :</strong> <?= e($pepite['conseil']) ?></p>
            <?php endif; ?>
            <?php if ($pepite['prix']): ?>
                <p><strong>Prix :</strong> <?= e($pepite['prix']) ?></p>
            <?php endif; ?>
            <?php if ($pepite['horaires']): ?>
                <p><strong>Horaires :</strong> <?= e($pepite['horaires']) ?></p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
