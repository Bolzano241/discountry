<?php
/**
 * Page d'inscription. Reçoit (CompteController::inscription) :
 *   $request  l'objet InscriptionRequest : $request->erreur('champ'), $request->ancien('champ')
 *
 * Les champs mot de passe et confirmation n'ont jamais d'attribut value, et les cases
 * à cocher (age, cgu) ne sont jamais recochées après une erreur : Request::ancien()
 * n'est appelée pour aucun des quatre.
 *
 * Même structure que connexion.php : .page-compte, .cx-ecran, .cx-verre, classes "cx-".
 * .cx-inscription (sur .cx-verre) et .cx-form-inscription (sur la colonne formulaire)
 * ajustent la mise en page et la taille des champs (voir public/css/pages/compte.css
 * sections 9 et 13), et nomment le formulaire pour le glissement animé (section 14).
 */
?>
<div class="page-compte">
<div class="cx-ecran">
    <div class="cx-verre cx-inscription">
        <div class="cx-form cx-form-inscription">
            <h1>Créer un compte</h1>
            <p class="cx-sous-titre">Gratuit, pour proposer vos pépites et donner votre avis.</p>

            <?php if ($request->erreur('formulaire') !== null): ?>
                <div class="cx-alerte" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                    <p><?= e($request->erreur('formulaire')) ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="?route=inscription" novalidate>
                <?= champCsrf() ?>

                <div class="cx-ligne2">
                    <div class="cx-champ">
                        <label for="prenom">Prénom <span class="cx-requis" aria-hidden="true">*</span></label>
                        <div class="cx-saisie">
                            <input
                                id="prenom"
                                name="prenom"
                                type="text"
                                autocomplete="given-name"
                                maxlength="100"
                                required
                                data-message-manquant="<?= e(InscriptionRequest::PRENOM_MANQUANT) ?>"
                                aria-describedby="e-prenom"
                                value="<?= e($request->ancien('prenom')) ?>"
                                <?php if ($request->erreur('prenom') !== null): ?>aria-invalid="true"<?php endif; ?>
                            >
                        </div>
                        <!-- Toujours dans le DOM : bouton inclickable tant que ce champ est vide, donc
                             impossible d'atteindre ce message par un aller-retour serveur. compte.js
                             l'affiche lui-même au blur, depuis data-message-manquant ci-dessus. -->
                        <p class="cx-msg-champ" id="e-prenom"<?php if ($request->erreur('prenom') === null): ?> hidden<?php endif; ?>>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <span id="e-prenom-texte"><?= e($request->erreur('prenom') ?? '') ?></span>
                        </p>
                    </div>

                    <div class="cx-champ">
                        <label for="nom">Nom <span class="cx-requis" aria-hidden="true">*</span></label>
                        <div class="cx-saisie">
                            <input
                                id="nom"
                                name="nom"
                                type="text"
                                autocomplete="family-name"
                                maxlength="100"
                                required
                                data-message-manquant="<?= e(InscriptionRequest::NOM_MANQUANT) ?>"
                                aria-describedby="e-nom"
                                value="<?= e($request->ancien('nom')) ?>"
                                <?php if ($request->erreur('nom') !== null): ?>aria-invalid="true"<?php endif; ?>
                            >
                        </div>
                        <p class="cx-msg-champ" id="e-nom"<?php if ($request->erreur('nom') === null): ?> hidden<?php endif; ?>>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <span id="e-nom-texte"><?= e($request->erreur('nom') ?? '') ?></span>
                        </p>
                    </div>
                </div>

                <div class="cx-ligne2">
                    <div class="cx-champ">
                        <label for="pseudo">Pseudo <span class="cx-requis" aria-hidden="true">*</span></label>
                        <div class="cx-saisie">
                            <input
                                id="pseudo"
                                name="pseudo"
                                type="text"
                                autocomplete="username"
                                minlength="3"
                                maxlength="50"
                                required
                                data-message-manquant="<?= e(InscriptionRequest::PSEUDO_MANQUANT) ?>"
                                aria-describedby="e-pseudo"
                                value="<?= e($request->ancien('pseudo')) ?>"
                                <?php if ($request->erreur('pseudo') !== null): ?>aria-invalid="true"<?php endif; ?>
                            >
                        </div>
                        <p class="cx-msg-champ" id="e-pseudo"<?php if ($request->erreur('pseudo') === null): ?> hidden<?php endif; ?>>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <span id="e-pseudo-texte"><?= e($request->erreur('pseudo') ?? '') ?></span>
                        </p>
                    </div>

                    <div class="cx-champ">
                        <label for="email">E-mail <span class="cx-requis" aria-hidden="true">*</span></label>
                        <div class="cx-saisie">
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                maxlength="255"
                                required
                                data-message-manquant="<?= e(InscriptionRequest::EMAIL_MANQUANT) ?>"
                                aria-describedby="e-email"
                                placeholder="vous@exemple.fr"
                                value="<?= e($request->ancien('email')) ?>"
                                <?php if ($request->erreur('email') !== null): ?>aria-invalid="true"<?php endif; ?>
                            >
                        </div>
                        <p class="cx-msg-champ" id="e-email"<?php if ($request->erreur('email') === null): ?> hidden<?php endif; ?>>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <span id="e-email-texte"><?= e($request->erreur('email') ?? '') ?></span>
                        </p>
                    </div>
                </div>

                <div class="cx-ligne2">
                    <div class="cx-champ">
                        <label for="mdp">Mot de passe <span class="cx-requis" aria-hidden="true">*</span></label>
                        <div class="cx-saisie">
                            <input
                                id="mdp"
                                name="mot_de_passe"
                                type="password"
                                autocomplete="new-password"
                                minlength="12"
                                maxlength="72"
                                pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{12,}"
                                required
                                data-message-manquant="<?= e(InscriptionRequest::MOT_DE_PASSE_MANQUANT) ?>"
                                data-message-court="<?= e(InscriptionRequest::MOT_DE_PASSE_COURT) ?>"
                                data-message-faible="<?= e(InscriptionRequest::MOT_DE_PASSE_FAIBLE) ?>"
                                aria-describedby="a-mdp e-mdp"
                                <?php if ($request->erreur('mot_de_passe') !== null): ?>aria-invalid="true"<?php endif; ?>
                            >
                            <button class="cx-oeil" type="button" aria-label="Afficher le mot de passe" aria-pressed="false" aria-controls="mdp">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="cx-barre" d="M4 4l16 16"/></svg>
                            </button>
                        </div>
                        <p class="cx-aide" id="a-mdp">12 caractères minimum, avec majuscule, minuscule, chiffre et caractère spécial.</p>
                        <!-- Toujours dans le DOM, comme #e-confirmation : compte.js bascule hidden ET
                             réécrit le texte (deux messages possibles ici, contre un seul pour la
                             confirmation), toujours depuis data-message-* ci-dessus, jamais inventé en JS. -->
                        <p class="cx-msg-champ" id="e-mdp"<?php if ($request->erreur('mot_de_passe') === null): ?> hidden<?php endif; ?>>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <span id="e-mdp-texte"><?= e($request->erreur('mot_de_passe') ?? '') ?></span>
                        </p>
                    </div>

                    <div class="cx-champ">
                        <label for="confirmation">Confirmation <span class="cx-requis" aria-hidden="true">*</span></label>
                        <div class="cx-saisie">
                            <input
                                id="confirmation"
                                name="confirmation"
                                type="password"
                                autocomplete="new-password"
                                maxlength="72"
                                required
                                data-message-manquante="<?= e(InscriptionRequest::CONFIRMATION_MANQUANTE) ?>"
                                aria-describedby="e-confirmation"
                                <?php if ($request->erreur('confirmation') !== null): ?>aria-invalid="true"<?php endif; ?>
                            >
                            <button class="cx-oeil" type="button" aria-label="Afficher le mot de passe" aria-pressed="false" aria-controls="confirmation">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="cx-barre" d="M4 4l16 16"/></svg>
                            </button>
                        </div>
                        <!-- Toujours dans le DOM (juste masqué par "hidden" si pas d'erreur serveur) :
                             compte.js bascule hidden en direct quand la confirmation ne correspond
                             plus, sans jamais réécrire le texte (une seule source : InscriptionRequest). -->
                        <p class="cx-msg-champ" id="e-confirmation"<?php if ($request->erreur('confirmation') === null): ?> hidden<?php endif; ?>>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <span id="e-confirmation-texte"><?= e($request->erreur('confirmation') ?? '') ?></span>
                        </p>
                    </div>
                </div>

                <div class="cx-cases">
                    <label class="cx-case">
                        <input id="age" type="checkbox" name="age" value="1" required aria-describedby="e-age"<?php if ($request->erreur('age') !== null): ?> aria-invalid="true"<?php endif; ?>>
                        J'ai au moins 15 ans.
                    </label>
                    <label class="cx-case">
                        <input id="cgu" type="checkbox" name="cgu" value="1" required aria-describedby="e-cgu"<?php if ($request->erreur('cgu') !== null): ?> aria-invalid="true"<?php endif; ?>>
                        <span>
                            J'accepte les
                            <a href="?route=cgu" target="_blank" rel="noopener" aria-label="conditions générales d'utilisation, nouvel onglet">CGU</a>.
                        </span>
                    </label>
                </div>
                <p class="cx-msg-champ" id="e-age"<?php if ($request->erreur('age') === null): ?> hidden<?php endif; ?>>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                    <?= e($request->erreur('age') ?? InscriptionRequest::AGE_MANQUANT) ?>
                </p>
                <p class="cx-msg-champ" id="e-cgu"<?php if ($request->erreur('cgu') === null): ?> hidden<?php endif; ?>>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                    <?= e($request->erreur('cgu') ?? InscriptionRequest::CGU_MANQUANT) ?>
                </p>

                <button class="cx-bouton" type="submit"><span class="cx-roue" aria-hidden="true"></span><span class="cx-lib">Créer mon compte</span></button>
            </form>

            <p class="cx-bas">Déjà inscrit ?<a href="?route=connexion">Se connecter</a></p>
        </div>

        <aside class="cx-carte" aria-hidden="true">
            <h2>Le monde n'a pas fini de vous surprendre.</h2>
            <p class="cx-txt">Retrouvez les lieux qui vous inspirent. Et découvrez ceux que vous ne connaissez pas encore.</p>
        </aside>
    </div>
</div>
</div>

<script src="js/compte.js" defer></script>
