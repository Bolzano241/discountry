<?php
/**
 * Compte utilisateur : connexion (Mouhammed).
 * Le traitement du formulaire (vérification du mot de passe, compte suspendu,
 * compte désactivé…) est une étape séparée : pour l'instant, cette méthode
 * affiche seulement la page.
 */
class CompteController extends Controller
{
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
        ], titre: 'Connexion', css: 'connexion', theme: 'verre', polices: 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500&display=swap');
    }
}
