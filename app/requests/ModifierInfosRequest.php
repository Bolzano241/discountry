<?php
/**
 * RÈGLES du formulaire "Infos" de la page profil (onglet Infos, bouton Modifier).
 *
 * emailDejaUtilise()/pseudoDejaUtilise() sont appelées par ProfilController::
 * modifierInfos(), APRÈS avoir interrogé UtilisateurModel (une Request ne touche
 * jamais la base elle-même) — même schéma que InscriptionRequest.
 */
class ModifierInfosRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('prenom', 'Indiquez votre prénom.');
        $this->longueurMax('prenom', 100, '100 caractères maximum.');

        $this->obligatoire('nom', 'Indiquez votre nom.');
        $this->longueurMax('nom', 100, '100 caractères maximum.');

        $this->obligatoire('pseudo', 'Choisissez un pseudo.');
        $this->longueurMin('pseudo', 3, '3 caractères minimum.');
        $this->longueurMax('pseudo', 50, '50 caractères maximum.'); // VARCHAR(50)

        $this->obligatoire('email', 'Indiquez votre adresse e-mail.');
        $this->email('email', 'Adresse e-mail invalide.');
        $this->longueurMax('email', 255, 'Adresse e-mail invalide.');
    }

    // -----------------------------------------------------------------------
    //  Appelées par ProfilController, après avoir interrogé UtilisateurModel
    // -----------------------------------------------------------------------

    public function emailDejaUtilise(): void
    {
        $this->ajouterErreur('email', 'Un autre compte utilise déjà cette adresse.');
    }

    public function pseudoDejaUtilise(): void
    {
        $this->ajouterErreur('pseudo', 'Ce pseudo est déjà utilisé.');
    }
}
