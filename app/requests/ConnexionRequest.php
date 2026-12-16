<?php
/**
 * RÈGLES du formulaire de connexion.
 *
 * Une Request ne touche JAMAIS la base : les vérifications qui en dépendent (e-mail
 * inconnu, mauvais mot de passe, trop de tentatives, compte suspendu ou désactivé) ne
 * peuvent donc pas être des règles de regles(). C'est CompteController::connexion() qui
 * appelle les méthodes publiques ci-dessous, APRÈS avoir interrogé UtilisateurModel.
 * Chacune ajoute l'erreur ou l'alerte correspondante — tous les textes affichés sont
 * ici, nulle part ailleurs.
 */
class ConnexionRequest extends Request
{
    /** Messages flash (affichés une fois, après redirection) liés à la connexion. */
    public const DECONNEXION = 'Vous êtes déconnecté.';
    public const SESSION_EXPIREE = 'Votre session a expiré, reconnectez-vous.';
    /** %s = le pseudo. Avant, la connexion réussie ne montrait AUCUN message. */
    public const CONNECTE = 'Connecté, bon retour %s !';

    // Un mot de passe ne doit jamais être modifié : un espace tapé en fait partie.
    protected array $champsBruts = ['mot_de_passe'];

    /** @var array{titre: string, texte: string, contact: bool}|null */
    private ?array $alerte = null;

    private bool $identifiantsInconnus = false;

    protected function regles(): void
    {
        $this->obligatoire('email', 'Indiquez votre adresse e-mail.');
        $this->email('email', 'Adresse e-mail invalide.');
        $this->longueurMax('email', 255, 'Adresse e-mail invalide.');

        $this->obligatoire('mot_de_passe', 'Indiquez votre mot de passe.');
        // bcrypt (password_hash) ignore tout au-delà de 72 octets : au-delà, ce n'est de
        // toute façon jamais le bon mot de passe, pas besoin d'aller interroger la base.
        $this->octetsMax('mot_de_passe', 72, 'Mot de passe incorrect.');
    }

    /** Jeton CSRF absent ou faux : pas de page 403, juste l'alerte "page expirée". */
    protected function jetonInvalide(): void
    {
        $this->alerte = [
            'titre' => 'La page a expiré.',
            'texte' => 'Réessayez de vous connecter.',
            'contact' => false,
        ];
    }

    // -----------------------------------------------------------------------
    //  Appelées par CompteController, après avoir interrogé UtilisateurModel
    // -----------------------------------------------------------------------

    public function identifiantsInconnus(): void
    {
        $this->identifiantsInconnus = true;
        $this->ajouterErreur('identifiants', 'Identifiants inconnus');
    }

    public function aIdentifiantsInconnus(): bool
    {
        return $this->identifiantsInconnus;
    }

    public function tropDeTentatives(int $secondes): void
    {
        $this->definirAlerte('Trop de tentatives.', "Réessayez dans $secondes secondes.");
    }

    public function compteDesactive(): void
    {
        $this->definirAlerte('Ce compte a été désactivé.', 'Pour toute question,', contact: true);
    }

    public function compteSuspendu(string $finSuspension, ?string $motif): void
    {
        // Calculée par MySQL (voir UtilisateurModel::trouverPourConnexion) : une simple
        // chaîne "AAAA-MM-JJ HH:MM:SS", que DateTimeImmutable sait lire directement.
        $date = (new DateTimeImmutable($finSuspension))->format('d/m/Y \à H\hi');

        $texte = ($motif !== null ? "Motif : $motif " : '') . "Pour plus d'informations ou pour contester,";

        $this->definirAlerte("Votre compte est suspendu jusqu'au $date.", $texte, contact: true);
    }

    /** @return array{titre: string, texte: string, contact: bool}|null */
    public function alerte(): ?array
    {
        return $this->alerte;
    }

    /**
     * Remplit l'alerte générale ET ajoute une erreur sur 'formulaire' (un champ qui
     * n'existe pas dans le HTML) : cette erreur suffit à elle seule à faire échouer
     * valide(), sans avoir à viser un champ précis du formulaire.
     */
    private function definirAlerte(string $titre, string $texte, bool $contact = false): void
    {
        $this->alerte = ['titre' => $titre, 'texte' => $texte, 'contact' => $contact];
        $this->ajouterErreur('formulaire', $titre);
    }
}
