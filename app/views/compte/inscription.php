<?php
/**
 * Page d'inscription. Reçoit (CompteController::inscription) :
 *   $erreurs  tableau, clés possibles : prenom, nom, pseudo, email, mot_de_passe,
 *             confirmation, age, cgu — vide par défaut
 *   $alerte   null, ou ['titre' => ..., 'texte' => ..., 'contact' => bool]
 *   $saisie   tableau avec éventuellement prenom, nom, pseudo, email (jamais les mots
 *             de passe, jamais les cases à cocher)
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

            <?php if ($alerte !== null): ?>
                <div class="cx-alerte" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                    <p>
                        <b><?= e($alerte['titre']) ?></b>
                        <?= e($alerte['texte']) ?>
                        <?php if (!empty($alerte['contact'])): ?>
                            <a href="?route=contact">contactez l'équipe</a>
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>

            <form method="post" action="?route=inscription" novalidate>
                <?= champCsrf() ?>

                <div class="cx-ligne2">
                    <div class="cx-champ">
                        <label for="prenom">Prénom</label>
                        <div class="cx-saisie">
                            <input
                                id="prenom"
                                name="prenom"
                                type="text"
                                autocomplete="given-name"
                                maxlength="100"
                                value="<?= e($saisie['prenom'] ?? '') ?>"
                                <?php if (!empty($erreurs['prenom'])): ?>aria-invalid="true" aria-describedby="e-prenom"<?php endif; ?>
                            >
                        </div>
                        <?php if (!empty($erreurs['prenom'])): ?>
                            <p class="cx-msg-champ" id="e-prenom">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                                <?= e($erreurs['prenom']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="cx-champ">
                        <label for="nom">Nom</label>
                        <div class="cx-saisie">
                            <input
                                id="nom"
                                name="nom"
                                type="text"
                                autocomplete="family-name"
                                maxlength="100"
                                value="<?= e($saisie['nom'] ?? '') ?>"
                                <?php if (!empty($erreurs['nom'])): ?>aria-invalid="true" aria-describedby="e-nom"<?php endif; ?>
                            >
                        </div>
                        <?php if (!empty($erreurs['nom'])): ?>
                            <p class="cx-msg-champ" id="e-nom">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                                <?= e($erreurs['nom']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="cx-ligne2">
                    <div class="cx-champ">
                        <label for="pseudo">Pseudo</label>
                        <div class="cx-saisie">
                            <input
                                id="pseudo"
                                name="pseudo"
                                type="text"
                                autocomplete="username"
                                maxlength="50"
                                value="<?= e($saisie['pseudo'] ?? '') ?>"
                                <?php if (!empty($erreurs['pseudo'])): ?>aria-invalid="true" aria-describedby="a-pseudo e-pseudo"<?php else: ?>aria-describedby="a-pseudo"<?php endif; ?>
                            >
                        </div>
                        <p class="cx-aide" id="a-pseudo">Visible par les autres membres.</p>
                        <?php if (!empty($erreurs['pseudo'])): ?>
                            <p class="cx-msg-champ" id="e-pseudo">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                                <?= e($erreurs['pseudo']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="cx-champ">
                        <label for="email">E-mail</label>
                        <div class="cx-saisie">
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                maxlength="255"
                                placeholder="vous@exemple.fr"
                                value="<?= e($saisie['email'] ?? '') ?>"
                                <?php if (!empty($erreurs['email'])): ?>aria-invalid="true" aria-describedby="e-email"<?php endif; ?>
                            >
                        </div>
                        <?php if (!empty($erreurs['email'])): ?>
                            <p class="cx-msg-champ" id="e-email">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                                <?= e($erreurs['email']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="cx-ligne2">
                    <div class="cx-champ">
                        <label for="mdp">Mot de passe</label>
                        <div class="cx-saisie">
                            <input
                                id="mdp"
                                name="mot_de_passe"
                                type="password"
                                autocomplete="new-password"
                                maxlength="72"
                                <?php if (!empty($erreurs['mot_de_passe'])): ?>aria-invalid="true" aria-describedby="a-mdp e-mdp"<?php else: ?>aria-describedby="a-mdp"<?php endif; ?>
                            >
                            <button class="cx-oeil" type="button" aria-label="Afficher le mot de passe" aria-pressed="false" aria-controls="mdp">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="cx-barre" d="M4 4l16 16"/></svg>
                            </button>
                        </div>
                        <p class="cx-aide" id="a-mdp">8 caractères minimum.</p>
                        <?php if (!empty($erreurs['mot_de_passe'])): ?>
                            <p class="cx-msg-champ" id="e-mdp">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                                <?= e($erreurs['mot_de_passe']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="cx-champ">
                        <label for="confirmation">Confirmation</label>
                        <div class="cx-saisie">
                            <input
                                id="confirmation"
                                name="confirmation"
                                type="password"
                                autocomplete="new-password"
                                maxlength="72"
                                <?php if (!empty($erreurs['confirmation'])): ?>aria-invalid="true" aria-describedby="e-confirmation"<?php endif; ?>
                            >
                            <button class="cx-oeil" type="button" aria-label="Afficher le mot de passe" aria-pressed="false" aria-controls="confirmation">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="cx-barre" d="M4 4l16 16"/></svg>
                            </button>
                        </div>
                        <?php if (!empty($erreurs['confirmation'])): ?>
                            <p class="cx-msg-champ" id="e-confirmation">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                                <?= e($erreurs['confirmation']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="cx-cases">
                    <label class="cx-case">
                        <input type="checkbox" name="age" value="1"<?php if (!empty($erreurs['age'])): ?> aria-invalid="true" aria-describedby="e-age"<?php endif; ?>>
                        J'ai au moins 15 ans.
                    </label>
                    <label class="cx-case">
                        <input type="checkbox" name="cgu" value="1"<?php if (!empty($erreurs['cgu'])): ?> aria-invalid="true" aria-describedby="e-cgu"<?php endif; ?>>
                        <span>
                            J'accepte les
                            <a href="?route=cgu" target="_blank" rel="noopener" aria-label="conditions générales d'utilisation, nouvel onglet">CGU</a>.
                        </span>
                    </label>
                </div>
                <?php if (!empty($erreurs['age'])): ?>
                    <p class="cx-msg-champ" id="e-age">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                        <?= e($erreurs['age']) ?>
                    </p>
                <?php endif; ?>
                <?php if (!empty($erreurs['cgu'])): ?>
                    <p class="cx-msg-champ" id="e-cgu">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                        <?= e($erreurs['cgu']) ?>
                    </p>
                <?php endif; ?>

                <button class="cx-bouton" type="submit"><span class="cx-roue" aria-hidden="true"></span><span class="cx-lib">Créer mon compte</span></button>
            </form>

            <p class="cx-bas">Déjà inscrit ?<a href="?route=connexion">Se connecter</a></p>
        </div>

        <aside class="cx-carte" aria-hidden="true">
            <h2>Partagez vos adresses</h2>
            <p class="cx-txt">Proposez les pépites de votre quartier : l'équipe les vérifie avant de les publier.</p>
            <p class="cx-credit">Les Subsistances, depuis Fourvière · photo Romainbehar, CC0</p>
        </aside>
    </div>
</div>
</div>

<script src="js/compte.js" defer></script>
