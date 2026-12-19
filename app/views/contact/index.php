<?php
/**
 * Page Contact : orienter le visiteur (FAQ, proposer une pépite), puis recueillir son message.
 * Reçoit de ContactController::index() : $request (la ContactRequest : ancien() pour les valeurs
 * déjà saisies, erreur() pour les messages). Les motifs viennent de ContactRequest::MOTIFS.
 * Un envoi réussi redirige vers cette page avec un message de confirmation (voir le contrôleur).
 */

$motifs = ContactRequest::MOTIFS;

// Pré-remplissage : ce qui a été saisi, sinon les infos du membre connecté, sinon vide
$membreConnecte = isset($utilisateur) && $utilisateur !== null;

$nomParDefaut = $membreConnecte ? trim(($utilisateur['prenom'] ?? '') . ' ' . ($utilisateur['nom'] ?? '')) : '';
$emailParDefaut = $membreConnecte ? ($utilisateur['email'] ?? '') : '';

$valeurNom     = $request->ancien('nom', $nomParDefaut);
$valeurEmail   = $request->ancien('email', $emailParDefaut);
$valeurMotif   = $request->ancien('motif');
$valeurMessage = $request->ancien('message');

// Les attributs aria-describedby de chaque champ (aide du motif + erreur éventuelle)
$decritNom     = $request->erreur('nom') !== null ? 'erreur-nom' : '';
$decritEmail   = $request->erreur('email') !== null ? 'erreur-email' : '';
$decritMotif   = 'aide-motif' . ($request->erreur('motif') !== null ? ' erreur-motif' : '');
$decritMessage = 'aide-motif' . ($request->erreur('message') !== null ? ' erreur-message' : '');
?>
<div class="page-contact">
    <div class="carte-contact">

        <div class="infos-contact">
            <header class="entete-page">
                <p class="surtitre">Nous contacter</p>
                <h1>Contact</h1>
            </header>

            <div class="infos-bas">
                <section class="raccourcis-contact">
                    <h2>Avant de nous écrire</h2>
                    <div class="raccourcis-liste">
                        <a class="raccourci-contact" href="?route=faq">
                            <strong>Consulter la FAQ</strong>
                            <span class="raccourci-phrase">La réponse à ta question s'y trouve peut-être déjà.</span>
                            <span class="raccourci-fleche" aria-hidden="true">→</span>
                        </a>
                        <a class="raccourci-contact" href="?route=proposer">
                            <strong>Proposer une pépite</strong>
                            <span class="raccourci-phrase">Tu veux faire connaître un lieu ? Propose-le directement : un modérateur le vérifiera avant sa publication.</span>
                            <span class="raccourci-fleche" aria-hidden="true">→</span>
                        </a>
                    </div>
                </section>

                <p class="chapo">Une question, un souci avec ton compte ou une erreur repérée sur un lieu ? Écris à l'équipe de Discountry.</p>
            </div>
        </div>

        <section class="panneau-contact">
            <h2>Écrire à l'équipe</h2>

            <form method="post" action="?route=contact" novalidate>
                <?= champCsrf() ?>
                <fieldset class="champs-contact">

                    <div class="champ champ-motif">
                        <label for="motif">Motif <span class="requis" aria-hidden="true">*</span></label>
                        <select id="motif" name="motif" required aria-describedby="<?= e($decritMotif) ?>"<?= $request->erreur('motif') !== null ? ' aria-invalid="true"' : '' ?>>
                            <option value="">Choisis un motif</option>
<?php foreach ($motifs as $codeMotif => [$libelleMotif, $aideMotif]): ?>
                            <option value="<?= e($codeMotif) ?>" data-aide="<?= e($aideMotif) ?>"<?= $valeurMotif === $codeMotif ? ' selected' : '' ?>><?= e($libelleMotif) ?></option>
<?php endforeach; ?>
                        </select>
<?php if ($request->erreur('motif') !== null): ?>
                        <p class="erreur-champ" id="erreur-motif"><?= e($request->erreur('motif')) ?></p>
<?php endif; ?>
                    </div>

                    <p id="aide-motif" class="aide-champ" aria-live="polite">Précise ta demande en quelques lignes.</p>

                    <div class="ligne-champs">
                        <div class="champ">
                            <label for="nom">Nom <span class="requis" aria-hidden="true">*</span></label>
                            <input type="text" id="nom" name="nom" maxlength="100" autocomplete="name" required value="<?= e($valeurNom) ?>"<?= $decritNom !== '' ? ' aria-invalid="true" aria-describedby="' . $decritNom . '"' : '' ?>>
<?php if ($request->erreur('nom') !== null): ?>
                            <p class="erreur-champ" id="erreur-nom"><?= e($request->erreur('nom')) ?></p>
<?php endif; ?>
                        </div>

                        <div class="champ">
                            <label for="email">E-mail <span class="requis" aria-hidden="true">*</span></label>
                            <input type="email" id="email" name="email" maxlength="255" autocomplete="email" placeholder="vous@exemple.fr" required value="<?= e($valeurEmail) ?>"<?= $decritEmail !== '' ? ' aria-invalid="true" aria-describedby="' . $decritEmail . '"' : '' ?>>
<?php if ($request->erreur('email') !== null): ?>
                            <p class="erreur-champ" id="erreur-email"><?= e($request->erreur('email')) ?></p>
<?php endif; ?>
                        </div>
                    </div>

                    <div class="champ">
                        <label for="message">Message <span class="requis" aria-hidden="true">*</span></label>
                        <textarea id="message" name="message" rows="4" maxlength="5000" required aria-describedby="<?= e($decritMessage) ?>"<?= $request->erreur('message') !== null ? ' aria-invalid="true"' : '' ?>><?= e($valeurMessage) ?></textarea>
<?php if ($request->erreur('message') !== null): ?>
                        <p class="erreur-champ" id="erreur-message"><?= e($request->erreur('message')) ?></p>
<?php endif; ?>
                    </div>

                    <!-- Champ piège : invisible pour une personne, les robots le remplissent (voir ContactController) -->
                    <div class="piege" aria-hidden="true">
                        <label for="site_web">Ne pas remplir</label>
                        <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
                    </div>

                    <button type="submit" class="bouton-envoyer">Envoyer le message</button>

                    <p class="note-donnees">Les informations de ce formulaire servent uniquement à traiter ta demande et sont conservées un an. En savoir plus : <a href="?route=cgu#donnees-personnelles">Données personnelles</a>.</p>

                </fieldset>
            </form>
        </section>

    </div>

</div>

