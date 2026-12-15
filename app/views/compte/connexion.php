<?php
/**
 * Page de connexion. Reçoit (CompteController::connexion) :
 *   $request  l'objet ConnexionRequest (erreurs et saisie : $request->erreur('email'),
 *             $request->ancien('email')…)
 *   $alerte   null, ou ['titre' => ..., 'texte' => ..., 'contact' => bool]
 *   $retour   route vers laquelle revenir après connexion (déjà validée), ou null
 *   $lienMotDePasseOublie  bool : affiche ou non le lien "Mot de passe oublié ?"
 *
 * Les champs mot de passe n'ont jamais d'attribut value (voir Request::ancien(), jamais
 * appelée pour mot_de_passe) : en cas d'erreur, tout est reconservé SAUF le mot de passe.
 *
 * Toutes les classes propres à cette page sont préfixées "cx-" pour ne jamais entrer
 * en conflit avec une classe du site (ex. .entete, .carte, .pastille existent déjà
 * ailleurs dans public/css/style.css).
 */
?>
<div class="page-compte">
<div class="cx-ecran">
    <div class="cx-verre">
        <div class="cx-form cx-form-connexion">
            <h1>Bon retour !</h1>
            <p class="cx-sous-titre">Connectez-vous pour proposer vos pépites et donner votre avis sur les lieux.</p>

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

            <form method="post" action="?route=connexion" novalidate>
                <?= champCsrf() ?>
                <?php if ($retour !== null): ?>
                    <input type="hidden" name="retour" value="<?= e($retour) ?>">
                <?php endif; ?>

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
                            placeholder="vous@exemple.fr"
                            value="<?= e($request->ancien('email')) ?>"
                            <?php if ($request->erreur('email') !== null || $request->aIdentifiantsInconnus()): ?>aria-invalid="true" aria-describedby="<?= $request->aIdentifiantsInconnus() ? 'e-identifiants-email' : 'e-email' ?>"<?php endif; ?>
                        >
                    </div>
                    <?php if ($request->erreur('email') !== null): ?>
                        <p class="cx-msg-champ" id="e-email">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <?= e($request->erreur('email')) ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($request->aIdentifiantsInconnus()): ?>
                        <p class="cx-msg-champ" id="e-identifiants-email" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <?= e($request->erreur('identifiants')) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="cx-champ">
                    <label for="mdp">Mot de passe <span class="cx-requis" aria-hidden="true">*</span></label>
                    <div class="cx-saisie">
                        <input
                            id="mdp"
                            name="mot_de_passe"
                            type="password"
                            autocomplete="current-password"
                            maxlength="72"
                            required
                            placeholder="Votre mot de passe"
                            <?php if ($request->erreur('mot_de_passe') !== null || $request->aIdentifiantsInconnus()): ?>aria-invalid="true" aria-describedby="<?= $request->aIdentifiantsInconnus() ? 'e-identifiants-mdp' : 'e-mdp' ?>"<?php endif; ?>
                        >
                        <button class="cx-oeil" type="button" aria-label="Afficher le mot de passe" aria-pressed="false" aria-controls="mdp">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="cx-barre" d="M4 4l16 16"/></svg>
                        </button>
                    </div>
                    <?php if ($request->erreur('mot_de_passe') !== null): ?>
                        <p class="cx-msg-champ" id="e-mdp">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <?= e($request->erreur('mot_de_passe')) ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($request->aIdentifiantsInconnus()): ?>
                        <p class="cx-msg-champ" id="e-identifiants-mdp" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5"/><circle cx="12" cy="16.3" r=".6" fill="currentColor"/></svg>
                            <?= e($request->erreur('identifiants')) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <button class="cx-bouton" type="submit"><span class="cx-roue" aria-hidden="true"></span><span class="cx-lib">Se connecter</span></button>
            </form>

            <p class="cx-bas">Pas encore de compte ?<a href="?route=inscription">Créer un compte</a><?php if ($lienMotDePasseOublie): ?><a href="?route=mot-de-passe-oublie">Mot de passe oublié ?</a><?php endif; ?></p>
        </div>

        <aside class="cx-carte" aria-hidden="true">
            <h2>La ville, vue par ceux qui y vivent</h2>
            <p class="cx-txt">Les lieux célèbres choisis par l'équipe, et les pépites ajoutées par les habitants.</p>
            <p class="cx-credit">Un voyage à travers les lieux du monde</p>
        </aside>
    </div>
</div>
</div>

<script src="js/compte.js" defer></script>
