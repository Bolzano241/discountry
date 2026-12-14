<?php
/**
 * Compte utilisateur : connexion et inscription (Mouhammed).
 * Le traitement des formulaires (vérification du mot de passe, compte
 * suspendu, création du compte…) est une étape séparée : pour l'instant,
 * ces méthodes affichent seulement les pages.
 */
class CompteController extends Controller
{
    private const POLICES = 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500&display=swap';

    public function connexion(): void
    {
        if (utilisateurConnecte() !== null) {
            $this->rediriger('accueil');
        }

        $this->afficher('compte/connexion', [
            'erreurs' => [],
            'alerte' => null,
            'saisie' => [],
            'retour' => $_GET['retour'] ?? null,
            'lienMotDePasseOublie' => false, // pas encore de page de réinitialisation
        ], titre: 'Connexion', css: 'compte', theme: 'verre', polices: self::POLICES);
    }

    public function inscription(): void
    {
        if (utilisateurConnecte() !== null) {
            $this->rediriger('accueil');
        }

        $this->afficher('compte/inscription', [
            'erreurs' => [],
            'alerte' => null,
            'saisie' => [],
        ], titre: 'Créer un compte', css: 'compte', theme: 'verre', polices: self::POLICES);
    }
}
