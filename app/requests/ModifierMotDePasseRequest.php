<?php
/**
 * RÈGLES du formulaire "Mot de passe" de la page profil.
 *
 * Une Request ne touche jamais la base : les vérifications qui en dépendent (mot de
 * passe actuel correct, nouveau différent de l'ancien, nouveau différent du pseudo/
 * e-mail actuels) ne peuvent donc pas être dans regles(). C'est ProfilController::
 * modifierMotDePasse() qui appelle les méthodes publiques ci-dessous, APRÈS avoir
 * interrogé UtilisateurModel — même schéma que ConnexionRequest/InscriptionRequest.
 */
class ModifierMotDePasseRequest extends Request
{
    /** Mêmes règles que l'inscription (InscriptionRequest), pour un seul mot de passe. */
    public const MOT_DE_PASSE_COURT = '12 caractères minimum.';
    public const MOT_DE_PASSE_FAIBLE = 'Ajoutez une majuscule, une minuscule, un chiffre et un caractère spécial.';

    // Un mot de passe ne doit jamais être modifié : un espace tapé en fait partie.
    protected array $champsBruts = ['ancien_mot_de_passe', 'nouveau_mot_de_passe', 'confirmation'];

    protected function regles(): void
    {
        $this->obligatoire('ancien_mot_de_passe', 'Indiquez votre mot de passe actuel.');

        $this->obligatoire('nouveau_mot_de_passe', 'Choisissez un nouveau mot de passe.');
        $this->longueurMin('nouveau_mot_de_passe', 12, self::MOT_DE_PASSE_COURT);
        $this->octetsMax('nouveau_mot_de_passe', 72, '72 caractères maximum.');
        $this->motif(
            'nouveau_mot_de_passe',
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).+$/',
            self::MOT_DE_PASSE_FAIBLE
        );

        $this->obligatoire('confirmation', 'Confirmez votre nouveau mot de passe.');
        $this->identique('confirmation', 'nouveau_mot_de_passe', 'Les deux mots de passe ne correspondent pas.');
    }

    // -----------------------------------------------------------------------
    //  Appelées par ProfilController, après avoir interrogé UtilisateurModel
    // -----------------------------------------------------------------------

    public function ancienIncorrect(): void
    {
        $this->ajouterErreur('ancien_mot_de_passe', 'Mot de passe actuel incorrect.');
    }

    public function nouveauIdentiqueAncien(): void
    {
        $this->ajouterErreur('nouveau_mot_de_passe', 'Le nouveau mot de passe doit être différent de l\'ancien.');
    }

    public function nouveauEstIdentifiant(): void
    {
        $this->ajouterErreur('nouveau_mot_de_passe', 'Votre mot de passe ne doit pas être votre pseudo ni votre e-mail.');
    }
}
