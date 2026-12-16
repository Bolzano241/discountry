<?php
/**
 * Page Contact : orienter le visiteur (FAQ, proposer une pépite), puis recueillir son message.
 * Le formulaire est utilisable à l'écran, mais tant que $envoiActif vaut false rien n'est envoyé :
 * le bouton « Envoyer » affiche seulement un message « pas encore disponible » (voir le script en bas).
 */

$envoiActif = false;                 // passera à true quand l'envoi sera codé (le script en bas ne bloquera plus rien)
$erreurs    = $erreurs ?? [];        // ex. ['email' => 'Indique une adresse e-mail valide…']
$saisie     = $saisie ?? [];         // valeurs déjà saisies, à réafficher après une erreur
$envoye     = $envoye ?? false;      // true après un envoi réussi

// Les 7 motifs : valeur courte => [libellé affiché, phrase d'aide]
$motifs = [
    'question'    => ['Une question sur Discountry', 'Pose ta question en quelques lignes.'],
    'compte'      => ['Un problème avec mon compte', 'Indique l\'adresse e-mail de ton compte et décris le problème. Ne communique jamais ton mot de passe.'],
    'erreur-lieu' => ['Une erreur sur un lieu ou une ville', 'Indique le nom du lieu, la ville et l\'information à corriger.'],
    'moderation'  => ['Une décision de modération', 'Indique la contribution concernée. Ton message sera lu par l\'équipe, sans garantie de réexamen de la décision.'],
    'donnees'     => ['Mes données personnelles', 'Précise ta demande (accès, rectification, suppression...) et l\'adresse e-mail de ton compte.'],
    'retrait'     => ['Le retrait d\'un contenu qui me concerne', 'Indique le contenu concerné et la raison de ta demande. Chaque demande est examinée.'],
    'autre'       => ['Autre', 'Décris ta demande en quelques lignes.'],
];

// Pré-remplissage : ce qui a été saisi, sinon les infos du membre connecté, sinon vide
$membreConnecte = isset($utilisateur) && $utilisateur !== null;

$valeurNom = $saisie['nom']
    ?? ($membreConnecte ? trim(($utilisateur['prenom'] ?? '') . ' ' . ($utilisateur['nom'] ?? '')) : '');
$valeurEmail = $saisie['email']
    ?? ($membreConnecte ? ($utilisateur['email'] ?? '') : '');
$valeurMotif = $saisie['motif'] ?? '';
$valeurMessage = $saisie['message'] ?? '';

// Les attributs aria-describedby de chaque champ (aide du motif + erreur éventuelle)
$decritNom     = isset($erreurs['nom']) ? 'erreur-nom' : '';
$decritEmail   = isset($erreurs['email']) ? 'erreur-email' : '';
$decritMotif   = 'aide-motif' . (isset($erreurs['motif']) ? ' erreur-motif' : '');
$decritMessage = 'aide-motif' . (isset($erreurs['message']) ? ' erreur-message' : '');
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

<?php if ($envoye === true): ?>
            <p role="status" class="confirmation">Merci, ton message a bien été envoyé.</p>
            <p class="retour-accueil"><a href="?route=accueil">Retour à l'accueil</a></p>
<?php else: ?>
            <form method="post" action="?route=contact" novalidate<?= $envoiActif ? '' : ' data-envoi-inactif' ?>>
                <?= champCsrf() ?>
                <fieldset class="champs-contact">

                    <div class="champ champ-motif">
                        <label for="motif">Motif <span class="requis" aria-hidden="true">*</span></label>
                        <select id="motif" name="motif" required aria-describedby="<?= e($decritMotif) ?>"<?= isset($erreurs['motif']) ? ' aria-invalid="true"' : '' ?>>
                            <option value="">Choisis un motif</option>
<?php foreach ($motifs as $codeMotif => [$libelleMotif, $aideMotif]): ?>
                            <option value="<?= e($codeMotif) ?>" data-aide="<?= e($aideMotif) ?>"<?= $valeurMotif === $codeMotif ? ' selected' : '' ?>><?= e($libelleMotif) ?></option>
<?php endforeach; ?>
                        </select>
<?php if (isset($erreurs['motif'])): ?>
                        <p class="erreur-champ" id="erreur-motif"><?= e($erreurs['motif']) ?></p>
<?php endif; ?>
                    </div>

                    <p id="aide-motif" class="aide-champ" aria-live="polite">Précise ta demande en quelques lignes.</p>

                    <div class="ligne-champs">
                        <div class="champ">
                            <label for="nom">Nom <span class="requis" aria-hidden="true">*</span></label>
                            <input type="text" id="nom" name="nom" maxlength="100" autocomplete="name" required value="<?= e($valeurNom) ?>"<?= $decritNom !== '' ? ' aria-invalid="true" aria-describedby="' . $decritNom . '"' : '' ?>>
<?php if (isset($erreurs['nom'])): ?>
                            <p class="erreur-champ" id="erreur-nom"><?= e($erreurs['nom']) ?></p>
<?php endif; ?>
                        </div>

                        <div class="champ">
                            <label for="email">E-mail <span class="requis" aria-hidden="true">*</span></label>
                            <input type="email" id="email" name="email" maxlength="255" autocomplete="email" placeholder="vous@exemple.fr" required value="<?= e($valeurEmail) ?>"<?= $decritEmail !== '' ? ' aria-invalid="true" aria-describedby="' . $decritEmail . '"' : '' ?>>
<?php if (isset($erreurs['email'])): ?>
                            <p class="erreur-champ" id="erreur-email"><?= e($erreurs['email']) ?></p>
<?php endif; ?>
                        </div>
                    </div>

                    <div class="champ">
                        <label for="message">Message <span class="requis" aria-hidden="true">*</span></label>
                        <textarea id="message" name="message" rows="4" maxlength="5000" required aria-describedby="<?= e($decritMessage) ?>"<?= isset($erreurs['message']) ? ' aria-invalid="true"' : '' ?>><?= e($valeurMessage) ?></textarea>
<?php if (isset($erreurs['message'])): ?>
                        <p class="erreur-champ" id="erreur-message"><?= e($erreurs['message']) ?></p>
<?php endif; ?>
                    </div>

                    <button type="submit" class="bouton-envoyer">Envoyer le message</button>
                    <p class="envoi-indispo" id="envoi-indispo" role="status" hidden>L'envoi de messages n'est pas encore disponible. En attendant, la <a href="?route=faq">FAQ</a> répond aux questions les plus courantes.</p>

                    <p class="note-donnees">Les informations de ce formulaire servent uniquement à traiter ta demande et sont conservées un an. En savoir plus : <a href="?route=cgu#donnees-personnelles">Données personnelles</a>.</p>

                </fieldset>
            </form>
<?php endif; ?>
        </section>

    </div>

</div>

<?php if ($envoiActif === false): ?>
<script>
/* L'envoi n'est pas encore codé : le bouton (ou la touche Entrée) affiche un message au lieu d'envoyer. */
(function () {
    var formulaire = document.querySelector('form[data-envoi-inactif]');
    var message = document.getElementById('envoi-indispo');
    if (!formulaire || !message) { return; }
    formulaire.addEventListener('submit', function (evenement) {
        evenement.preventDefault();
        message.hidden = false;
    });
})();
</script>
<?php endif; ?>
