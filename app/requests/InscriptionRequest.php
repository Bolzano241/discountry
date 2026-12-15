<?php
/**
 * RÈGLES du formulaire d'inscription.
 *
 * emailDejaUtilise() et pseudoDejaUtilise() sont appelées par CompteController::
 * inscription(), APRÈS avoir interrogé UtilisateurModel (une Request ne touche jamais
 * la base elle-même).
 */
class InscriptionRequest extends Request
{
    /** Message flash affiché une fois, juste après l'inscription. %s = le pseudo. */
    public const BIENVENUE = 'Bienvenue, %s !';

    /**
     * Repris par la vue (compte/inscription.php) pour le message "live" en JS : le
     * champ confirmation ne doit jamais afficher un texte différent de celui que le
     * serveur afficherait pour la même erreur.
     */
    public const CONFIRMATION_DIFFERENTE = 'Les deux mots de passe ne correspondent pas.';

    /** Mêmes raisons que CONFIRMATION_DIFFERENTE, pour le mot de passe lui-même. */
    public const MOT_DE_PASSE_COURT = '12 caractères minimum.';
    public const MOT_DE_PASSE_FAIBLE = 'Ajoutez une majuscule, une minuscule, un chiffre et un caractère spécial.';

    /**
     * Messages "champ obligatoire", repris eux aussi par la vue : le bouton est
     * inclickable tant qu'un champ manque, donc ces messages ne peuvent JAMAIS venir
     * d'un aller-retour serveur (impossible de cliquer "Créer mon compte" pour les
     * déclencher) — compte.js les affiche lui-même, au blur, à partir d'ici.
     */
    public const PRENOM_MANQUANT = 'Indiquez votre prénom.';
    public const NOM_MANQUANT = 'Indiquez votre nom.';
    public const PSEUDO_MANQUANT = 'Choisissez un pseudo.';
    public const EMAIL_MANQUANT = 'Indiquez votre adresse e-mail.';
    public const MOT_DE_PASSE_MANQUANT = 'Choisissez un mot de passe.';
    public const CONFIRMATION_MANQUANTE = 'Confirmez votre mot de passe.';
    public const AGE_MANQUANT = 'Vous devez avoir au moins 15 ans pour créer un compte.';
    public const CGU_MANQUANT = 'Vous devez accepter les CGU pour créer un compte.';

    // Les mots de passe ne doivent jamais être modifiés : un espace tapé en fait partie.
    protected array $champsBruts = ['mot_de_passe', 'confirmation'];

    protected function regles(): void
    {
        $this->obligatoire('prenom', self::PRENOM_MANQUANT);
        $this->longueurMax('prenom', 100, '100 caractères maximum.');

        $this->obligatoire('nom', self::NOM_MANQUANT);
        $this->longueurMax('nom', 100, '100 caractères maximum.');

        $this->obligatoire('pseudo', self::PSEUDO_MANQUANT);
        $this->longueurMin('pseudo', 3, '3 caractères minimum.');
        // 50 = la colonne `pseudo` est un VARCHAR(50) : pas une préférence de style, une
        // vraie limite technique (au-delà, l'INSERT échouerait). Sinon aucune autre
        // contrainte de caractères : le pseudo peut être n'importe quoi, du moment qu'il
        // n'est pas déjà pris (vérifié par pseudoExiste(), voir CompteController).
        $this->longueurMax('pseudo', 50, '50 caractères maximum.');

        $this->obligatoire('email', self::EMAIL_MANQUANT);
        $this->email('email', 'Adresse e-mail invalide.');
        $this->longueurMax('email', 255, 'Adresse e-mail invalide.');

        $this->obligatoire('mot_de_passe', self::MOT_DE_PASSE_MANQUANT);
        $this->longueurMin('mot_de_passe', 12, self::MOT_DE_PASSE_COURT);
        $this->octetsMax('mot_de_passe', 72, '72 caractères maximum.');
        // Règle "conventionnelle" (CNIL) : majuscule + minuscule + chiffre + caractère
        // spécial. Un seul motif global, pas quatre, pour ne garder qu'UN message (une
        // Request ne garde que la première erreur d'un champ).
        $this->motif(
            'mot_de_passe',
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).+$/',
            self::MOT_DE_PASSE_FAIBLE
        );
        // Règle particulière, pas de méthode toute faite pour celle-ci (voir Request::
        // ajouterErreur()) : comparaison insensible à la casse, "Camille" et "camille"
        // sont le même risque qu'un mot de passe identique au pseudo ou à l'e-mail.
        if (
            $this->get('mot_de_passe') !== ''
            && (
                mb_strtolower($this->get('mot_de_passe')) === mb_strtolower($this->get('pseudo'))
                || mb_strtolower($this->get('mot_de_passe')) === mb_strtolower($this->get('email'))
            )
        ) {
            $this->ajouterErreur('mot_de_passe', 'Votre mot de passe ne doit pas être votre pseudo ni votre e-mail.');
        }

        $this->obligatoire('confirmation', self::CONFIRMATION_MANQUANTE);
        $this->identique('confirmation', 'mot_de_passe', self::CONFIRMATION_DIFFERENTE);

        $this->coche('age', self::AGE_MANQUANT);
        $this->coche('cgu', self::CGU_MANQUANT);
    }

    /** Jeton CSRF absent ou faux : pas de page 403, l'erreur 'formulaire' suffit (la vue l'affiche). */
    protected function jetonInvalide(): void
    {
        // Rien de plus à faire ici : Request a déjà ajouté l'erreur sur 'formulaire'.
    }

    // -----------------------------------------------------------------------
    //  Appelées par CompteController, après avoir interrogé UtilisateurModel
    // -----------------------------------------------------------------------

    public function emailDejaUtilise(): void
    {
        $this->ajouterErreur(
            'email',
            "Un compte existe déjà avec cette adresse. Si vous avez supprimé votre compte, contactez l'équipe."
        );
    }

    public function pseudoDejaUtilise(): void
    {
        $this->ajouterErreur('pseudo', 'Ce pseudo est déjà utilisé.');
    }
}
