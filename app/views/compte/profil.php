<?php
/**
 * Page "Mon profil" (ProfilController::index/modifierInfos/modifierMotDePasse).
 * Disposition reprise de la maquette profil_v10.html (Downloads) : titre de page,
 * menu de gauche, panneau "verre" par onglet, bouton "Modifier" dans l'entête de
 * chaque panneau (pas en bas), grille 2 colonnes pour les champs.
 *
 * Une seule page, plusieurs onglets : profil.js bascule quel panneau est visible
 * (aucun rechargement en cliquant dans le menu). $ongletActif dit quel panneau
 * afficher par défaut (utile SANS JavaScript, et après une erreur de validation :
 * la page revient directement sur le bon onglet, pas sur "Infos" par défaut).
 *
 * @var array                       $profil             pseudo, nom, prenom, email, avatar,
 *                                                       date_inscription, code_role, libelle_role
 * @var ModifierInfosRequest        $requestInfos
 * @var ModifierMotDePasseRequest   $requestMotDePasse
 * @var string                      $ongletActif
 * @var array                       $favoris
 * @var array                       $propositions
 * @var array                       $avis
 * @var array                       $signalements
 * @var array                       $revendications     vide si pas commerçant
 */

$estCommercant = $profil['code_role'] === 'commercant';

// Formulaire "Infos" déjà envoyé (avec ou sans erreur) : on rouvre direct l'édition,
// sinon un visiteur sans JavaScript qui corrige une erreur reverrait l'affichage en
// lecture seule, sans son formulaire.
$infosEnEdition = $requestInfos->estEnvoyee();
$motDePasseEnEdition = $requestMotDePasse->estEnvoyee();

/** 5 étoiles, pleines selon la moyenne arrondie (ex. 4.2 -> ★★★★☆). */
$etoiles = static fn (float $moyenne): string => str_repeat('★', (int) round($moyenne)) . str_repeat('☆', 5 - (int) round($moyenne));
?>
<div class="page-profil">
<div class="pr-ecran">
    <div class="pr-conteneur">

        <div class="pr-entete-page">
            <h1>Mon profil</h1>
            <p>Gérez vos informations, vos favoris et votre activité sur Discountry.</p>
        </div>

        <div class="pr-mise-en-page" data-onglet-initial="<?= e($ongletActif) ?>">

            <nav class="pr-verre pr-menu" aria-label="Sections du profil">
                <button type="button" class="pr-item" data-onglet="infos">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.5-7 8-7s8 3 8 7"/></svg>
                    <span class="pr-libelle">Infos</span>
                </button>
                <button type="button" class="pr-item" data-onglet="mot-de-passe">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    <span class="pr-libelle">Mot de passe</span>
                </button>

                <div class="pr-separateur"></div>

                <button type="button" class="pr-item" data-onglet="favoris">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 5c-2.5 4.5-9.5 9-9.5 9z"/></svg>
                    <span class="pr-libelle">Favoris</span>
                    <?php if (count($favoris) > 0): ?><span class="pr-pastille"><?= count($favoris) ?></span><?php endif; ?>
                </button>
                <button type="button" class="pr-item" data-onglet="propositions">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l2.4 6.5L21 10l-5.2 4.2L17.5 21 12 17.3 6.5 21l1.7-6.8L3 10l6.6-1.5z"/></svg>
                    <span class="pr-libelle">Propositions</span>
                    <?php if (count($propositions) > 0): ?><span class="pr-pastille"><?= count($propositions) ?></span><?php endif; ?>
                </button>
                <button type="button" class="pr-item" data-onglet="avis">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.4 8.4 0 0 1-8.9 8.4 9 9 0 0 1-3.9-.9L3 20l1-5a8.4 8.4 0 0 1 17-3.5z"/></svg>
                    <span class="pr-libelle">Avis</span>
                    <?php if (count($avis) > 0): ?><span class="pr-pastille"><?= count($avis) ?></span><?php endif; ?>
                </button>

                <?php if ($estCommercant): ?>
                    <div class="pr-separateur"></div>
                    <p class="pr-label-section">Commerçant</p>
                    <button type="button" class="pr-item" data-onglet="revendications">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11l8-8 8 8M5 10v10h14V10"/></svg>
                        <span class="pr-libelle">Revendications</span>
                    </button>
                <?php endif; ?>

                <div class="pr-separateur"></div>

                <button type="button" class="pr-item" data-onglet="signalements">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01M4.9 19h14.2a1 1 0 0 0 .87-1.5L13 4a1 1 0 0 0-1.74 0L4.03 17.5A1 1 0 0 0 4.9 19z"/></svg>
                    <span class="pr-libelle">Signalements</span>
                    <?php if (count($signalements) > 0): ?><span class="pr-pastille"><?= count($signalements) ?></span><?php endif; ?>
                </button>
            </nav>

            <div class="pr-panneaux">

                <!-- ============================= INFOS ============================= -->
                <section class="pr-verre pr-panneau" data-onglet="infos"<?php if ($ongletActif !== 'infos'): ?> hidden<?php endif; ?>>
                    <div class="pr-section-entete">
                        <h2>Mes informations</h2>
                        <button type="button" class="pr-bouton-fantome" data-cible="infos">Modifier</button>
                    </div>

                    <div class="pr-entete-profil">
                        <?php if ($profil['avatar'] !== null): ?>
                            <img class="pr-avatar" src="<?= e($profil['avatar']) ?>" alt="">
                        <?php else: ?>
                            <span class="pr-avatar pr-avatar-vide" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($profil['pseudo'], 0, 1))) ?></span>
                        <?php endif; ?>
                        <div>
                            <div class="pr-nom-complet">
                                <?= e($profil['prenom'] . ' ' . $profil['nom']) ?><span class="pr-role-badge"><?= e($profil['libelle_role']) ?></span>
                            </div>
                            <div class="pr-membre-depuis">Membre depuis le <?= e((new DateTimeImmutable($profil['date_inscription']))->format('d/m/Y')) ?></div>
                        </div>
                    </div>

                    <!-- Lecture seule : masqué dès que l'édition est ouverte (JS, ou par défaut si erreur). -->
                    <div class="pr-grille-champs pr-lecture"<?php if ($infosEnEdition): ?> hidden<?php endif; ?>>
                        <p class="pr-champ-lecture">
                            <span class="pr-label">Nom</span>
                            <span class="pr-valeur"><?= e($profil['nom']) ?></span>
                        </p>
                        <p class="pr-champ-lecture">
                            <span class="pr-label">Prénom</span>
                            <span class="pr-valeur"><?= e($profil['prenom']) ?></span>
                        </p>
                        <p class="pr-champ-lecture">
                            <span class="pr-label">Pseudo</span>
                            <span class="pr-valeur"><?= e($profil['pseudo']) ?></span>
                        </p>
                        <p class="pr-champ-lecture">
                            <span class="pr-label">E-mail</span>
                            <span class="pr-valeur"><?= e($profil['email']) ?></span>
                        </p>
                    </div>

                    <!-- Édition : visible par défaut seulement si ce formulaire vient d'échouer. -->
                    <form class="pr-edition" method="post" action="?route=profil/infos"<?php if (!$infosEnEdition): ?> hidden<?php endif; ?>>
                        <?= champCsrf() ?>

                        <div class="pr-grille-champs">
                            <div class="pr-champ">
                                <label for="nom">Nom</label>
                                <input id="nom" name="nom" type="text" maxlength="100" required
                                       value="<?= e($requestInfos->ancien('nom', $profil['nom'])) ?>"
                                       <?php if ($requestInfos->erreur('nom') !== null): ?>aria-invalid="true" aria-describedby="e-nom"<?php endif; ?>>
                                <?php if ($requestInfos->erreur('nom') !== null): ?>
                                    <p class="pr-msg-erreur" id="e-nom"><?= e($requestInfos->erreur('nom')) ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="pr-champ">
                                <label for="prenom">Prénom</label>
                                <input id="prenom" name="prenom" type="text" maxlength="100" required
                                       value="<?= e($requestInfos->ancien('prenom', $profil['prenom'])) ?>"
                                       <?php if ($requestInfos->erreur('prenom') !== null): ?>aria-invalid="true" aria-describedby="e-prenom"<?php endif; ?>>
                                <?php if ($requestInfos->erreur('prenom') !== null): ?>
                                    <p class="pr-msg-erreur" id="e-prenom"><?= e($requestInfos->erreur('prenom')) ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="pr-champ">
                                <label for="pseudo">Pseudo</label>
                                <input id="pseudo" name="pseudo" type="text" minlength="3" maxlength="50" required
                                       value="<?= e($requestInfos->ancien('pseudo', $profil['pseudo'])) ?>"
                                       <?php if ($requestInfos->erreur('pseudo') !== null): ?>aria-invalid="true" aria-describedby="e-pseudo"<?php endif; ?>>
                                <?php if ($requestInfos->erreur('pseudo') !== null): ?>
                                    <p class="pr-msg-erreur" id="e-pseudo"><?= e($requestInfos->erreur('pseudo')) ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="pr-champ">
                                <label for="email">E-mail</label>
                                <input id="email" name="email" type="email" maxlength="255" required
                                       value="<?= e($requestInfos->ancien('email', $profil['email'])) ?>"
                                       <?php if ($requestInfos->erreur('email') !== null): ?>aria-invalid="true" aria-describedby="e-email"<?php endif; ?>>
                                <?php if ($requestInfos->erreur('email') !== null): ?>
                                    <p class="pr-msg-erreur" id="e-email"><?= e($requestInfos->erreur('email')) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="pr-actions-edition">
                            <button type="submit" class="pr-bouton-principal">Enregistrer</button>
                            <button type="button" class="pr-bouton-fantome" data-annuler="infos">Annuler</button>
                        </div>
                    </form>
                </section>

                <!-- ========================= MOT DE PASSE ========================= -->
                <section class="pr-verre pr-panneau" data-onglet="mot-de-passe"<?php if ($ongletActif !== 'mot-de-passe'): ?> hidden<?php endif; ?>>
                    <div class="pr-section-entete">
                        <h2>Mot de passe</h2>
                        <button type="button" class="pr-bouton-fantome" data-cible="mot-de-passe">Modifier</button>
                    </div>

                    <div class="pr-lecture"<?php if ($motDePasseEnEdition): ?> hidden<?php endif; ?>>
                        <p class="pr-champ-lecture">
                            <span class="pr-label">Mot de passe actuel</span>
                            <span class="pr-mdp-points" aria-hidden="true">••••••••••</span>
                        </p>
                    </div>

                    <form class="pr-edition" method="post" action="?route=profil/mot-de-passe"<?php if (!$motDePasseEnEdition): ?> hidden<?php endif; ?>>
                        <?= champCsrf() ?>

                        <div class="pr-grille-champs">
                            <div class="pr-champ">
                                <label for="ancien_mot_de_passe">Mot de passe actuel</label>
                                <input id="ancien_mot_de_passe" name="ancien_mot_de_passe" type="password" autocomplete="current-password" required
                                       <?php if ($requestMotDePasse->erreur('ancien_mot_de_passe') !== null): ?>aria-invalid="true" aria-describedby="e-ancien"<?php endif; ?>>
                                <?php if ($requestMotDePasse->erreur('ancien_mot_de_passe') !== null): ?>
                                    <p class="pr-msg-erreur" id="e-ancien"><?= e($requestMotDePasse->erreur('ancien_mot_de_passe')) ?></p>
                                <?php endif; ?>
                            </div>
                            <div></div>
                            <div class="pr-champ">
                                <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                                <input id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" type="password" autocomplete="new-password"
                                       minlength="12" maxlength="72"
                                       pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{12,}" required
                                       <?php if ($requestMotDePasse->erreur('nouveau_mot_de_passe') !== null): ?>aria-invalid="true" aria-describedby="a-nouveau e-nouveau"<?php else: ?>aria-describedby="a-nouveau"<?php endif; ?>>
                                <p class="pr-aide" id="a-nouveau">12 caractères minimum, avec majuscule, minuscule, chiffre et caractère spécial.</p>
                                <?php if ($requestMotDePasse->erreur('nouveau_mot_de_passe') !== null): ?>
                                    <p class="pr-msg-erreur" id="e-nouveau"><?= e($requestMotDePasse->erreur('nouveau_mot_de_passe')) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="pr-champ">
                                <label for="confirmation">Confirmation</label>
                                <input id="confirmation" name="confirmation" type="password" autocomplete="new-password" maxlength="72" required
                                       <?php if ($requestMotDePasse->erreur('confirmation') !== null): ?>aria-invalid="true" aria-describedby="e-confirmation"<?php endif; ?>>
                                <?php if ($requestMotDePasse->erreur('confirmation') !== null): ?>
                                    <p class="pr-msg-erreur" id="e-confirmation"><?= e($requestMotDePasse->erreur('confirmation')) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="pr-actions-edition">
                            <button type="submit" class="pr-bouton-principal">Enregistrer</button>
                            <button type="button" class="pr-bouton-fantome" data-annuler="mot-de-passe">Annuler</button>
                        </div>
                    </form>
                </section>

                <!-- ============================ FAVORIS ============================ -->
                <section class="pr-verre pr-panneau" data-onglet="favoris"<?php if ($ongletActif !== 'favoris'): ?> hidden<?php endif; ?>>
                    <div class="pr-section-entete"><h2>Mes favoris</h2></div>

                    <?php if (empty($favoris)): ?>
                        <p class="pr-vide">Aucun lieu en favori pour le moment.</p>
                    <?php else: ?>
                        <div class="pr-minicartes">
                            <?php foreach ($favoris as $lieu): ?>
                                <article class="pr-minicarte">
                                    <?php if ($lieu['photo'] !== null): ?>
                                        <img src="<?= e($lieu['photo']) ?>" alt="" loading="lazy">
                                    <?php else: ?>
                                        <div class="pr-minicarte-photo-absente"></div>
                                    <?php endif; ?>
                                    <div class="pr-minicarte-corps">
                                        <a class="pr-minicarte-titre" href="?route=lieu&id=<?= (int) $lieu['id_lieu'] ?>"><?= e($lieu['nom']) ?></a>
                                        <div class="pr-minicarte-sous"><?= e($lieu['ville']) ?></div>
                                        <?php if ($lieu['moyenne'] !== null): ?>
                                            <div class="pr-note"><span class="pr-etoiles"><?= $etoiles((float) $lieu['moyenne']) ?></span> <?= number_format((float) $lieu['moyenne'], 1, ',') ?></div>
                                        <?php else: ?>
                                            <div class="pr-minicarte-sous">Pas encore d'avis</div>
                                        <?php endif; ?>
                                        <div class="pr-badge-ligne">
                                            <span class="pr-tag pr-<?= e($lieu['statut']) ?>"><?= $lieu['statut'] === 'pepite' ? 'Pépite' : 'Célèbre' ?></span>
                                            <?php if ($lieu['types'] !== null): ?>
                                                <?php foreach (explode(', ', $lieu['types']) as $type): ?>
                                                    <span class="pr-tag pr-type"><?= e($type) ?></span>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                        <form method="post" action="?route=profil/favori/retirer">
                                            <?= champCsrf() ?>
                                            <input type="hidden" name="id_lieu" value="<?= (int) $lieu['id_lieu'] ?>">
                                            <button type="submit" class="pr-bouton-retirer">Retirer</button>
                                        </form>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- ========================= PROPOSITIONS ========================= -->
                <section class="pr-verre pr-panneau" data-onglet="propositions"<?php if ($ongletActif !== 'propositions'): ?> hidden<?php endif; ?>>
                    <div class="pr-section-entete"><h2>Mes propositions</h2></div>

                    <?php if (empty($propositions)): ?>
                        <p class="pr-vide">Vous n'avez proposé aucun lieu pour le moment.</p>
                    <?php else: ?>
                        <div class="pr-minicartes">
                            <?php foreach ($propositions as $lieu): ?>
                                <?php
                                $suffixeDecision = match ($lieu['decision']) {
                                    'valide' => 'validé le ' . (new DateTimeImmutable($lieu['date_decision']))->format('d/m/Y'),
                                    'refuse' => 'refusé le ' . (new DateTimeImmutable($lieu['date_decision']))->format('d/m/Y') . ($lieu['motif'] !== null ? ' (' . $lieu['motif'] . ')' : ''),
                                    default  => 'en attente de décision',
                                };
                                ?>
                                <article class="pr-minicarte">
                                    <?php if ($lieu['photo'] !== null): ?>
                                        <img src="<?= e($lieu['photo']) ?>" alt="" loading="lazy">
                                    <?php else: ?>
                                        <div class="pr-minicarte-photo-absente"></div>
                                    <?php endif; ?>
                                    <div class="pr-minicarte-corps">
                                        <div class="pr-minicarte-titre"><?= e($lieu['nom']) ?></div>
                                        <div class="pr-minicarte-sous"><?= e($lieu['ville']) ?> — <?= e($suffixeDecision) ?></div>
                                        <span class="pr-badge pr-<?= $lieu['decision'] === 'valide' ? 'valide' : ($lieu['decision'] === 'refuse' ? 'refuse' : 'attente') ?>">
                                            <?= match ($lieu['decision']) {
                                                'valide' => 'Validé',
                                                'refuse' => 'Refusé',
                                                default  => 'En attente',
                                            } ?>
                                        </span>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- ============================== AVIS ============================= -->
                <section class="pr-verre pr-panneau" data-onglet="avis"<?php if ($ongletActif !== 'avis'): ?> hidden<?php endif; ?>>
                    <div class="pr-section-entete"><h2>Mes avis</h2></div>

                    <?php if (empty($avis)): ?>
                        <p class="pr-vide">Vous n'avez laissé aucun avis pour le moment.</p>
                    <?php else: ?>
                        <div class="pr-liste">
                            <?php foreach ($avis as $unAvis): ?>
                                <div class="pr-ligne pr-ligne-avis">
                                    <div class="pr-ligne-haut">
                                        <div>
                                            <div class="pr-ligne-titre"><a href="?route=lieu&id=<?= (int) $unAvis['id_lieu'] ?>"><?= e($unAvis['lieu']) ?></a></div>
                                            <div class="pr-ligne-sous"><?= e($unAvis['ville']) ?></div>
                                        </div>
                                        <span class="pr-etoiles"><?= $etoiles((float) $unAvis['note']) ?></span>
                                    </div>
                                    <?php if (!empty($unAvis['commentaire'])): ?>
                                        <div class="pr-ligne-sous">« <?= nl2br(e($unAvis['commentaire'])) ?> »</div>
                                    <?php endif; ?>
                                    <div class="pr-ligne-sous">
                                        <?php if ($unAvis['date_visite'] !== null): ?>
                                            Visité le <?= e((new DateTimeImmutable($unAvis['date_visite']))->format('d/m/Y')) ?> —
                                        <?php endif; ?>
                                        avis laissé le <?= e((new DateTimeImmutable($unAvis['date_avis']))->format('d/m/Y')) ?>
                                    </div>
                                    <?php if (!empty($unAvis['reponse'])): ?>
                                        <div class="pr-reponse">
                                            <p class="pr-label">Réponse du commerçant</p>
                                            <p><?= nl2br(e($unAvis['reponse'])) ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- ======================= REVENDICATIONS ========================= -->
                <?php if ($estCommercant): ?>
                    <section class="pr-verre pr-panneau" data-onglet="revendications"<?php if ($ongletActif !== 'revendications'): ?> hidden<?php endif; ?>>
                        <div class="pr-section-entete"><h2>Mes revendications</h2></div>

                        <?php if (empty($revendications)): ?>
                            <p class="pr-vide">Vous n'avez revendiqué aucun lieu pour le moment.</p>
                        <?php else: ?>
                            <div class="pr-liste">
                                <?php foreach ($revendications as $revendication): ?>
                                <?php
                                $suffixeRevendication = match ($revendication['statut']) {
                                    'acceptee' => 'acceptée le ' . (new DateTimeImmutable($revendication['date_decision']))->format('d/m/Y'),
                                    'refusee'  => 'refusée le ' . (new DateTimeImmutable($revendication['date_decision']))->format('d/m/Y') . ($revendication['motif'] !== null ? ' (' . $revendication['motif'] . ')' : ''),
                                    default    => 'demandée le ' . (new DateTimeImmutable($revendication['date_demande']))->format('d/m/Y'),
                                };
                                ?>
                                    <div class="pr-ligne">
                                        <div class="pr-ligne-gauche">
                                            <div>
                                                <div class="pr-ligne-titre"><?= e($revendication['lieu']) ?></div>
                                                <div class="pr-ligne-sous">
                                                    <?= e($revendication['ville']) ?> — <?= e($suffixeRevendication) ?>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="pr-badge pr-<?= $revendication['statut'] === 'acceptee' ? 'valide' : ($revendication['statut'] === 'refusee' ? 'refuse' : 'attente') ?>">
                                            <?= match ($revendication['statut']) {
                                                'acceptee' => 'Acceptée',
                                                'refusee'  => 'Refusée',
                                                default    => 'En attente',
                                            } ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>

                <!-- ========================= SIGNALEMENTS ========================= -->
                <section class="pr-verre pr-panneau" data-onglet="signalements"<?php if ($ongletActif !== 'signalements'): ?> hidden<?php endif; ?>>
                    <div class="pr-section-entete"><h2>Mes signalements</h2></div>

                    <?php if (empty($signalements)): ?>
                        <p class="pr-vide">Vous n'avez fait aucun signalement pour le moment.</p>
                    <?php else: ?>
                        <div class="pr-liste">
                            <?php foreach ($signalements as $signalement): ?>
                                <div class="pr-ligne">
                                    <div class="pr-ligne-gauche">
                                        <div>
                                            <div class="pr-ligne-titre">Lieu signalé : « <?= e($signalement['lieu']) ?> »</div>
                                            <div class="pr-ligne-sous">
                                                <?= e($signalement['ville']) ?> —
                                                signalé le <?= e((new DateTimeImmutable($signalement['date_signalement']))->format('d/m/Y')) ?>
                                                — <?= e($signalement['motif']) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="pr-badge <?= $signalement['traite'] ? 'pr-valide' : 'pr-attente' ?>">
                                        <?= $signalement['traite'] ? 'Traité' : 'Non traité' ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

            </div>
        </div>
    </div>
</div>
</div>

<script src="js/profil.js" defer></script>
