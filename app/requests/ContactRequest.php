<?php
/**
 * RÈGLES du formulaire de contact (?route=contact). Même principe que FaqRequest.
 *
 * MOTIFS : la liste fermée des motifs proposés. Elle est ici, à un seul endroit, parce que
 * la vue en a besoin (la liste déroulante) et que la Request doit refuser tout autre motif
 * (n'importe qui peut modifier le HTML de son navigateur).
 */
class ContactRequest extends Request
{
    /** code => [libellé affiché (et enregistré comme sujet), phrase d'aide sous la liste] */
    public const MOTIFS = [
        'question'    => ['Une question sur Discountry', 'Pose ta question en quelques lignes.'],
        'compte'      => ['Un problème avec mon compte', 'Indique l\'adresse e-mail de ton compte et décris le problème. Ne communique jamais ton mot de passe.'],
        'erreur-lieu' => ['Une erreur sur un lieu ou une ville', 'Indique le nom du lieu, la ville et l\'information à corriger.'],
        'moderation'  => ['Une décision de modération', 'Indique la contribution concernée. Ton message sera lu par l\'équipe, sans garantie de réexamen de la décision.'],
        'donnees'     => ['Mes données personnelles', 'Précise ta demande (accès, rectification, suppression...) et l\'adresse e-mail de ton compte.'],
        'retrait'     => ['Le retrait d\'un contenu qui me concerne', 'Indique le contenu concerné et la raison de ta demande. Chaque demande est examinée.'],
        'autre'       => ['Autre', 'Décris ta demande en quelques lignes.'],
    ];

    protected function regles(): void
    {
        $this->obligatoire('motif', 'Choisis un motif.');
        $this->dansListe('motif', array_keys(self::MOTIFS), 'Choisis un motif dans la liste.');

        $this->obligatoire('nom', 'Indique ton nom.');
        $this->longueurMax('nom', 100);          // colonne VARCHAR(100)

        $this->obligatoire('email', 'Indique ton adresse e-mail.');
        $this->email('email', 'Indique une adresse e-mail valide, par exemple nom@exemple.fr.');
        $this->longueurMax('email', 255);        // colonne VARCHAR(255)

        $this->obligatoire('message', 'Écris ton message.');
        $this->longueurMin('message', 10, 'Ton message est trop court (10 caractères minimum).');
        $this->longueurMax('message', 5000, 'Ton message est trop long (5 000 caractères maximum).');
    }
}
