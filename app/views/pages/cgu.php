<?php
/**
 * Conditions générales d'utilisation de Discountry.
 *
 * Un document long : on veut le lire confortablement et retrouver vite une rubrique.
 * Les rubriques qui décrivent une fonctionnalité pas encore ouverte restent masquées
 * tant que son interrupteur ci-dessous vaut false. Les numéros sont calculés par le CSS
 * (compteur) : quand une rubrique est masquée, les numéros se suivent quand même.
 */

$dateMiseAJour = '13 décembre 2026'; // DATE DE MAQUETTE : à remplacer par la date d'entrée en vigueur
$fonctionnalites = [
    'mon_espace'         => false,
    'suppression_compte' => false,
    'avis'               => false,
    'badges'             => false,
    'signalements'       => false,
    'alertes'            => false,
    'commercants'        => false,
    'favoris'            => false,
];
$f = $fonctionnalites; // raccourci pour alléger les conditions plus bas

// Les rubriques, dans l'ordre : identifiant => [titre, affichée ?]
// Cette liste sert aux deux sommaires, pour ne pas écrire les titres deux fois.
$rubriques = [
    'presentation'         => ['Présentation et acceptation', true],
    'acces'                => ['Accès au site', true],
    'compte'               => ['Le compte membre', true],
    'conduite'             => ['Règles de conduite', true],
    'pepites'              => ['Proposer une pépite', true],
    'avis'                 => ['Notes et avis', $f['avis']],
    'moderation'           => ['Modération', true],
    'commercants'          => ['Commerçants', $f['commercants']],
    'contenus'             => ['Contenus et droits', true],
    'donnees-personnelles' => ['Données personnelles', true],
    'responsabilite'       => ['Responsabilité', true],
    'evolution'            => ['Évolution des conditions', true],
];
$nombreRubriques = count(array_filter($rubriques, fn($r) => $r[1]));
?>
<div class="page-cgu">

    <header class="entete-page">
        <p class="surtitre">Discountry · conditions d'utilisation</p>
        <h1>Conditions générales d'utilisation</h1>
        <p class="date-maj">Dernière mise à jour : <?= e($dateMiseAJour) ?></p>
    </header>

    <nav class="sommaire-lateral" aria-label="Sommaire">
        <p class="sommaire-titre">Sommaire</p>
        <ol>
            <li class="sans-numero"><a href="#en-bref">En bref</a></li>
<?php foreach ($rubriques as $idRubrique => [$titreRubrique, $rubriqueAffichee]): ?>
<?php if ($rubriqueAffichee): ?>
            <li><a href="#<?= e($idRubrique) ?>"><?= e($titreRubrique) ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
        </ol>
    </nav>

    <div class="texte-cgu">

        <details class="sommaire-mobile" id="sommaire">
            <summary>Sommaire (<?= $nombreRubriques ?> rubriques)</summary>
            <ol>
                <li class="sans-numero"><a href="#en-bref">En bref</a></li>
<?php foreach ($rubriques as $idRubrique => [$titreRubrique, $rubriqueAffichee]): ?>
<?php if ($rubriqueAffichee): ?>
                <li><a href="#<?= e($idRubrique) ?>"><?= e($titreRubrique) ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
            </ol>
        </details>

        <aside id="en-bref" class="en-bref">
            <h2>En bref</h2>
            <ul>
                <li>Discountry est gratuit, et le classement des lieux ne s'achète pas.</li>
                <li>Vous pouvez tout consulter sans compte. Un compte, à partir de 15 ans, permet de contribuer.</li>
                <li>Votre pseudo est public ; votre nom, votre prénom et votre adresse e-mail ne sont jamais affichés.</li>
                <li>Chaque pépite proposée est vérifiée par un modérateur, qui la publie ou la refuse en indiquant un motif.</li>
                <li>Vous restez propriétaire de vos photos et de vos textes ; vous autorisez seulement Discountry à les héberger, à les adapter techniquement et à les afficher sur le site.</li>
<?php if ($f['suppression_compte']): ?>
                <li>Vous pouvez supprimer votre compte à tout moment : vos informations d'identification sont effacées, <?php if ($f['avis']): ?>vos avis restent publiés sous « Membre supprimé », <?php endif; ?>et certaines traces sont conservées un an (voir « Données personnelles »).</li>
<?php endif; ?>
            </ul>
            <p class="invite-sommaire">Choisis une rubrique dans le sommaire pour lire son texte.</p>
        </aside>
        <section id="presentation" class="rubrique-cgu">
            <h2>Présentation et acceptation</h2>
            <div class="rubrique-corps">
            <p>Discountry est un guide gratuit des villes françaises, vues par celles et ceux qui y vivent. On y découvre des lieux <strong>célèbres</strong>, choisis par l'équipe, et des <strong>pépites</strong>, des endroits moins connus proposés par les membres et vérifiés par des modérateurs.</p>
            <p>Discountry ne vend rien et ne réserve rien : chaque fiche renvoie vers le site officiel du lieu ou sa page de réservation. Le classement des lieux ne s'achète pas : aucune option, aucun rôle et aucun paiement ne modifie les notes, le statut ou la position d'un lieu.</p>
            <p>Discountry est édité, conçu et réalisé par <strong>404 Studios</strong>, une équipe d'étudiants de l'ISEP.</p>
            <p>En utilisant Discountry, vous acceptez les présentes conditions. La création d'un compte suppose de les avoir lues et acceptées.</p>
            </div>
        </section>

        <section id="acces" class="rubrique-cgu">
            <h2>Accès au site</h2>
            <div class="rubrique-corps">
            <p>Discountry est accessible gratuitement. Sans compte, vous pouvez consulter les villes, les fiches des lieux, la FAQ et les pages d'information. Un compte est nécessaire pour contribuer.</p>
            <p>404 Studios s'efforce de maintenir le site accessible, sans pouvoir garantir une disponibilité continue : une maintenance, une mise à jour ou un incident technique peuvent l'interrompre.</p>
            </div>
        </section>

        <section id="compte" class="rubrique-cgu">
            <h2>Le compte membre</h2>
            <div class="rubrique-corps">
            <p><strong>Qui peut créer un compte.</strong> La création d'un compte est réservée aux personnes âgées d'au moins 15 ans.</p>
            <p><strong>Les informations demandées.</strong> À l'inscription, nous vous demandons votre nom, votre prénom, un pseudo, votre adresse e-mail et un mot de passe. Ces informations doivent être exactes.</p>
            <p><strong>Ce qui est public.</strong> Votre pseudo est public : il apparaît sur vos contributions. Votre nom, votre prénom et votre adresse e-mail ne sont jamais affichés sur le site.</p>
            <p><strong>Votre mot de passe.</strong> Il est personnel. Ne le communiquez à personne : l'équipe ne vous le demandera jamais. Il est enregistré sous forme hachée, jamais en clair.</p>
            <p><strong>L'usage de votre compte.</strong> Vous êtes responsable de l'usage de votre compte. Si vous pensez qu'une autre personne l'utilise, signalez-le-nous via la page <a href="?route=contact">Contact</a>.</p>
            </div>
        </section>

        <section id="conduite" class="rubrique-cgu">
            <h2>Règles de conduite</h2>
            <div class="rubrique-corps">
            <p>Vous vous engagez à utiliser Discountry conformément à la loi et dans le respect des autres utilisateurs.</p>
            <p><strong>Il est interdit de publier :</strong></p>
            <ul>
                <li>de la publicité ou de la promotion déguisée : un lieu se propose pour ses qualités, jamais contre une contrepartie ;</li>
                <li>des propos injurieux, diffamatoires, haineux ou discriminatoires ;</li>
                <li>des informations personnelles concernant d'autres personnes ;</li>
                <li>un lieu qui n'existe pas, ou une information que vous savez fausse ;</li>
                <li>un contenu sans rapport avec le lieu concerné ;</li>
                <li>un contenu dont vous ne détenez pas les droits ;</li>
                <li>une photo sur laquelle une personne est reconnaissable sans son accord.</li>
            </ul>
            <p><strong>Il est également interdit</strong> de perturber le fonctionnement du site, par exemple en tentant d'accéder à des parties qui ne vous sont pas destinées ou en envoyant des contenus de façon automatisée.</p>
            <p><strong>En cas de non-respect</strong> de ces règles, un contenu peut être refusé ou retiré, et l'accès à votre compte peut être restreint.</p>
            </div>
        </section>

        <section id="pepites" class="rubrique-cgu">
            <h2>Proposer une pépite</h2>
            <div class="rubrique-corps">
            <p><strong>Ce qu'est une pépite.</strong> Un lieu a sa place sur Discountry s'il est réel, ouvert au public, et si un voyageur de passage aurait envie d'y aller. En cas de doute, une seule question : quelqu'un qui passe deux ou trois jours dans cette ville voudrait-il y aller ? Une pépite est un lieu de ce type, encore peu connu.</p>
            <p><strong>Comment proposer un lieu.</strong> Tout membre connecté peut proposer une pépite depuis la page « Proposer une pépite ». Il indique :</p>
            <ul>
                <li>obligatoirement : le nom du lieu, son adresse, sa ville, son type, au moins une photo, pourquoi il vaut le détour, et un conseil pour bien en profiter ;</li>
                <li>s'il le souhaite : le quartier, les prix, les horaires et le lien vers le site officiel.</li>
            </ul>
            <p><strong>La vérification.</strong> Une proposition n'est jamais publiée automatiquement. Elle reste invisible jusqu'à la décision d'un modérateur, qui vérifie que le lieu existe, qu'il ne s'agit pas de publicité et que le lieu respecte la règle ci-dessus.</p>
            <p><strong>La décision.</strong></p>
            <ul>
                <li>Si la proposition est <strong>validée</strong>, la pépite est publiée avec la mention « proposé par » suivie de votre pseudo.</li>
                <li>Si elle est <strong>refusée</strong>, la décision est toujours accompagnée d'un motif : doublon, lieu inexistant, publicité, lieu hors règle ou photos inadaptées.</li>
            </ul>
<?php if ($f['mon_espace']): ?>
            <p>Vous suivez l'état de vos propositions et le motif d'un éventuel refus dans votre espace.</p>
<?php endif; ?>
            <p><strong>Après la publication.</strong> L'équipe de modération peut compléter ou corriger la fiche, y compris le texte que vous avez proposé. Une pépite peut aussi perdre son statut à la suite d'une décision de modération (voir « Modération »).</p>
<?php if ($f['badges']): ?>
            <p><strong>Votre badge.</strong> Chaque pépite validée compte pour votre badge, qui évolue avec le nombre de vos pépites validées : Bronze, Argent, Or, puis Diamant. Seules les pépites validées comptent, jamais les propositions. Un badge récompense une contribution ; il ne donne aucun droit de gestion.</p>
<?php endif; ?>
            </div>
        </section>

<?php if ($f['avis']): ?>
        <section id="avis" class="rubrique-cgu">
            <h2>Notes et avis</h2>
            <div class="rubrique-corps">
            <p><strong>Noter un lieu.</strong> Un membre connecté peut donner à un lieu une note de 1 à 5 étoiles, accompagnée, s'il le souhaite, d'un commentaire et de photos. Votre avis doit refléter votre propre expérience du lieu.</p>
            <p><strong>Un seul avis par lieu.</strong> Vous ne pouvez publier qu'un avis par lieu. Si vous le modifiez, la nouvelle version remplace l'ancienne. Vous pouvez aussi le supprimer à tout moment.</p>
            <p><strong>Ce qui est affiché.</strong> Chaque lieu affiche la moyenne de ses notes et le nombre d'avis. Un lieu n'est classé qu'à partir de 5 avis ; en dessous, il porte la mention « Nouveau ». Dans les rangées d'une ville, les lieux les mieux notés apparaissent en premier.</p>
<?php if ($f['badges']): ?>
            <p><strong>La mise en avant de certains avis.</strong> Les avis des membres titulaires d'un badge Argent, Or ou Diamant sont mis en avant.</p>
<?php endif; ?>
            </div>
        </section>

<?php endif; ?>
        <section id="moderation" class="rubrique-cgu">
            <h2>Modération</h2>
            <div class="rubrique-corps">
            <p><strong>Le principe.</strong> Le système repère, le modérateur décide. Les notes ne changent jamais seules le statut d'un lieu : elles peuvent seulement déclencher une alerte, qu'un modérateur examine. Les modérateurs sont des membres de confiance nommés par l'administrateur.</p>
<?php if ($f['signalements']): ?>
            <p><strong>Les signalements.</strong> Tout membre connecté peut signaler un avis, une photo ou un lieu.</p>
<?php endif; ?>
<?php if ($f['alertes']): ?>
            <p><strong>Les alertes automatiques.</strong> Un lieu est ajouté à la liste des lieux à vérifier lorsqu'il reçoit au moins dix avis, dont au moins la moitié à 1 ou 2 étoiles, ou lorsqu'il reçoit au moins cinq avis à 1 ou 2 étoiles en moins de 24 heures. L'équipe peut ajuster ces seuils. Une alerte ne sanctionne jamais : elle déclenche seulement un examen.</p>
<?php endif; ?>
            <p><strong>Les décisions possibles.</strong></p>
            <ul>
                <li>Sur une <strong>proposition</strong> : la valider ou la refuser, avec un motif.</li>
                <li>Sur un <strong>contenu signalé</strong> : le masquer ou le laisser en ligne.</li>
                <li>Sur un <strong>lieu en alerte</strong> : lui laisser son statut, le lui retirer, ou lui attribuer la mention « piège signalé ».</li>
                <li>Sur un <strong>compte</strong> : en cas d'abus, le suspendre pour une durée limitée. Pendant la suspension, il est impossible de se connecter au compte. En cas de manquement grave ou répété, l'administrateur peut fermer définitivement un compte.</li>
            </ul>
            <p><strong>Des décisions tracées et motivées.</strong> Toute décision de modération est enregistrée dans un journal (son auteur, l'action, la date et le motif). Un refus ou une suspension est toujours accompagné d'un motif.</p>
            <p><strong>Contester une décision.</strong> Vous pouvez écrire à l'équipe via la page <a href="?route=contact">Contact</a>, avec le motif « Une décision de modération ». Votre message sera lu, mais il ne garantit pas un réexamen de la décision.</p>
            </div>
        </section>

<?php if ($f['commercants']): ?>
        <section id="commercants" class="rubrique-cgu">
            <h2>Commerçants</h2>
            <div class="rubrique-corps">
            <p><strong>Se faire connaître, jamais acheter sa place.</strong> Un commerçant peut proposer son établissement gratuitement, par le même formulaire et avec la même vérification que n'importe quel membre. Sur la fiche, la mention devient alors « proposé par l'établissement ».</p>
            <p><strong>Gérer sa fiche.</strong> Lorsqu'un modérateur accepte la demande de référencement, le commerçant peut gérer la fiche de son seul établissement (horaires, prix et photos) et répondre aux avis. Sa réponse s'affiche sous l'avis concerné.</p>
            <p><strong>Ce qui lui est interdit.</strong> Un commerçant ne peut ni payer pour être mieux classé, ni noter son propre établissement ou publier un avis sur celui-ci, ni le déclarer lui-même pépite, ni modifier son statut ou les avis des autres. C'est la communauté qui juge.</p>
            </div>
        </section>

<?php endif; ?>
        <section id="contenus" class="rubrique-cgu">
            <h2>Contenus et droits</h2>
            <div class="rubrique-corps">
            <p><strong>Les contenus de Discountry.</strong> Les textes rédigés par l'équipe, la sélection des lieux célèbres, le nom Discountry, son logo et son identité visuelle appartiennent à 404 Studios. Ils ne peuvent pas être réutilisés sans autorisation.</p>
            <p><strong>Vos contributions.</strong> Vous restez propriétaire de vos photos et de vos textes. En les publiant, vous autorisez Discountry, gratuitement et sans exclusivité, à :</p>
            <ul>
                <li>les stocker ;</li>
                <li>les reproduire ;</li>
                <li>les adapter techniquement (redimensionnement, recadrage, compression) ;</li>
                <li>les diffuser aux visiteurs du site.</li>
            </ul>
            <p>Cette autorisation vaut uniquement pour leur affichage sur Discountry et pendant la durée de leur publication. Elle ne permet aucun usage commercial, aucune revente et aucune publication sur un autre support, réseaux sociaux compris. Votre pseudo accompagne vos photos.</p>
            <p><strong>Ce que vous garantissez.</strong> En publiant un contenu, vous garantissez avoir le droit de le faire : c'est votre photo ou votre texte, et aucune personne n'y est reconnaissable sans son accord.</p>
<?php if ($f['suppression_compte']): ?>
            <p><strong>Si vous supprimez votre compte</strong>, vos photos sont retirées du site. <?php if ($f['avis']): ?>Vos avis restent publiés sous la mention « Membre supprimé ». <?php endif; ?></p>
<?php endif; ?>
            <p><strong>Demander le retrait d'un contenu.</strong> Toute personne qui estime qu'un contenu porte atteinte à ses droits, notamment à son image, peut en demander le retrait via la page <a href="?route=contact">Contact</a>, avec le motif « Le retrait d'un contenu qui me concerne ». Chaque demande est examinée, et le contenu est retiré si l'atteinte est établie.</p>
            <p><strong>Les photos de tiers</strong> utilisées par l'équipe sont créditées dans les <a href="?route=mentions-legales">mentions légales</a>.</p>
            </div>
        </section>

        <section id="donnees-personnelles" class="rubrique-cgu">
            <h2>Données personnelles</h2>
            <div class="rubrique-corps">

            <h3>Qui traite vos données</h3>
            <p>Vos données personnelles sont traitées par 404 Studios, éditeur de Discountry. Pour toute question, écrivez-nous via la page <a href="?route=contact">Contact</a>, avec le motif « Mes données personnelles ».</p>

            <h3>Les données collectées</h3>
            <ul>
                <li><strong>Votre compte :</strong> votre nom, votre prénom, votre pseudo, votre adresse e-mail, votre mot de passe (enregistré sous forme hachée, jamais en clair), votre avatar si vous en ajoutez un, la date de votre inscription et celle de votre dernière connexion.</li>
                <li><strong>Vos contributions :</strong> vos propositions de lieux et vos photos<?php if ($f['avis']): ?>, vos notes et vos avis<?php endif; ?><?php if ($f['favoris']): ?>, vos favoris<?php endif; ?><?php if ($f['signalements']): ?>, vos signalements<?php endif; ?>.</li>
                <li><strong>Vos messages :</strong> le nom, l'adresse e-mail, le motif et le texte des messages envoyés via la page Contact.</li>
                <li><strong>La modération :</strong> les décisions de modération qui vous concernent.</li>
            </ul>

            <h3>Pourquoi nous les utilisons</h3>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Utilisation</th>
                        <th scope="col">Base légale</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Créer et gérer votre compte, publier vos contributions</td>
                        <td>L'exécution des présentes conditions</td>
                    </tr>
                    <tr>
                        <td>Modérer les contenus et assurer la sécurité du site</td>
                        <td>Notre intérêt légitime : garantir un guide fiable</td>
                    </tr>
                    <tr>
                        <td>Répondre à vos messages</td>
                        <td>Notre intérêt légitime : traiter votre demande</td>
                    </tr>
                </tbody>
            </table>
            <p>Vos données ne servent à aucune publicité ni à aucun profilage, et elles ne sont jamais vendues. Si Discountry transmet un jour des statistiques à des tiers, elles seront uniquement anonymes et regroupées.</p>

            <h3>Qui y a accès</h3>
            <p>Seuls les membres de l'équipe 404 Studios y ont accès, chacun selon son rôle (modération ou administration), ainsi que l'hébergeur du site, pour les besoins techniques. Elles ne sont communiquées à personne d'autre.</p>

            <h3>Combien de temps nous les conservons</h3>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Données</th>
                        <th scope="col">Durée de conservation</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Compte actif</td>
                        <td>Tant que le compte existe</td>
                    </tr>
                    <tr>
                        <td>Compte inactif</td>
                        <td>Supprimé après 3 ans sans connexion, selon les modalités décrites dans « Supprimer votre compte »</td>
                    </tr>
                    <tr>
                        <td>Messages envoyés via Contact</td>
                        <td>1 an après leur réception</td>
                    </tr>
                    <tr>
                        <td>Décisions de modération</td>
                        <td>1 an après chaque décision</td>
                    </tr>
                </tbody>
            </table>

            <h3>Cookies</h3>
            <p>Discountry n'utilise qu'un seul cookie : le cookie de session, strictement nécessaire pour rester connecté. Il est supprimé à la fermeture du navigateur. Aucun cookie publicitaire ni de mesure d'audience n'est utilisé, et les polices de caractères sont hébergées sur le site : naviguer sur Discountry ne transmet aucune donnée à un service tiers.</p>

<?php if ($f['suppression_compte']): ?>
            <h3 id="supprimer-compte">Supprimer votre compte</h3>
            <p>Vous pouvez supprimer votre compte à tout moment depuis votre espace. Toutes les données ne disparaissent pas au même moment. Voici, dans l'ordre, ce qui se passe.</p>
            <p><strong>Immédiatement</strong></p>
            <ul>
                <li>Votre compte est fermé : vous ne pouvez plus vous y connecter.</li>
                <li>Votre nom, votre prénom, votre adresse e-mail, votre mot de passe et votre avatar sont effacés.</li>
                <li>Votre pseudo est remplacé : vos contributions affichent désormais « Membre supprimé ».</li>
                <li>Vos photos sont retirées du site.</li>
            </ul>
            <p><strong>Ce qui reste publié</strong></p>
            <ul>
<?php if ($f['avis']): ?>
                <li><strong>Vos avis</strong> restent en ligne sous la mention « Membre supprimé ». Attention : si vous avez écrit dans un avis des informations qui permettent de vous reconnaître, elles restent visibles. Modifiez ou supprimez cet avis avant de fermer votre compte.</li>
<?php endif; ?>
                <li><strong>Les pépites que vous avez proposées</strong> et qui ont été publiées restent en ligne, avec la mention « proposé par Membre supprimé ».</li>
            </ul>
            <p><strong>Ce qui est conservé temporairement, puis effacé</strong></p>
            <ul>
                <li><strong>Les décisions de modération</strong> qui vous concernaient sont conservées un an après chaque décision.</li>
                <li><strong>Vos messages envoyés via la page Contact</strong> sont conservés un an après leur réception.</li>
            </ul>

<?php endif; ?>
            <h3>Vos droits</h3>
            <p>Vous pouvez à tout moment :</p>
            <ul>
                <li><strong>accéder</strong> à vos données et en obtenir une copie ;</li>
                <li>les <strong>faire rectifier</strong> si elles sont inexactes<?php if ($f['mon_espace']): ?> ; vous pouvez aussi modifier vous-même vos informations depuis votre espace<?php endif; ?> ;</li>
                <li>les <strong>faire effacer</strong> ;</li>
                <li>demander la <strong>limitation</strong> de leur traitement ;</li>
                <li>vous <strong>opposer</strong> aux traitements fondés sur notre intérêt légitime ;</li>
                <li>récupérer les données de votre compte et vos contributions dans un format réutilisable (<strong>portabilité</strong>).</li>
            </ul>
            <p><strong>Comment exercer ces droits.</strong> Écrivez-nous via la page <a href="?route=contact">Contact</a>, avec le motif « Mes données personnelles », depuis l'adresse e-mail de votre compte, ou en l'indiquant dans votre message. Nous pouvons vous demander de confirmer votre identité. Nous vous répondons dans un délai d'un mois.</p>
            <p><strong>Une réclamation.</strong> Si vous estimez que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL (<a href="https://www.cnil.fr" target="_blank" rel="noopener">www.cnil.fr</a>).</p>

            <h3>Sécurité</h3>
            <p>Votre mot de passe est enregistré sous forme hachée : personne, pas même l'équipe, ne peut le lire. Le cookie de session n'est pas accessible aux scripts de la page, et les échanges avec le site sont chiffrés.</p>
            </div>
        </section>

        <section id="responsabilite" class="rubrique-cgu">
            <h2>Responsabilité</h2>
            <div class="rubrique-corps">
            <p><strong>Des informations à vérifier.</strong> Les informations pratiques (horaires, prix, adresses) sont données à titre indicatif et peuvent changer. Vérifiez-les auprès du lieu ou sur son site officiel avant de vous déplacer.</p>
            <p><strong>Les contributions des membres.</strong> Elles sont publiées sous la responsabilité de leurs auteurs. La vérification d'une proposition par un modérateur ne garantit pas l'exactitude de chaque information.</p>
            <p><strong>Les sites tiers.</strong> Les liens vers les sites officiels mènent vers des sites tiers, dont Discountry n'est pas responsable.</p>
            </div>
        </section>

        <section id="evolution" class="rubrique-cgu">
            <h2>Évolution des conditions</h2>
            <div class="rubrique-corps">
            <p>Ces conditions peuvent évoluer, notamment lorsque de nouvelles fonctionnalités sont ouvertes. La date de la dernière mise à jour figure en haut de cette page. Pour toute question, écrivez-nous via la page <a href="?route=contact">Contact</a>.</p>
            </div>
        </section>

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