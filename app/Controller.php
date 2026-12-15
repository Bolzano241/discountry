<?php
/**
 * CLASSE MÈRE DE TOUS LES CONTRÔLEURS.
 *
 * Un contrôleur reçoit la demande du visiteur, va chercher ce qu'il faut (Request pour
 * un formulaire, Model pour la base), puis choisit quoi afficher.
 * Il ne contient JAMAIS de HTML (c'est le rôle des vues) ni de SQL (c'est le rôle des modèles).
 *
 * Chaque contrôleur écrit "extends Controller" et hérite ainsi des 4 outils ci-dessous.
 */
abstract class Controller
{
    /**
     * Affiche une page.
     *
     * Exemple :
     *   $this->afficher('faq/index', ['questions' => $questions], titre: 'FAQ', css: 'faq');
     *
     * $theme et $polices sont facultatifs, à utiliser en arguments nommés :
     *   $this->afficher('compte/connexion', titre: 'Connexion', css: 'connexion', theme: 'sombre');
     */
    protected function afficher(string $vue, array $donnees = [], ?string $titre = null, ?string $css = null, ?string $theme = null, ?string $polices = null): void
    {
        rendreVue($vue, $donnees, $titre, $css, $theme, $polices);
    }

    /**
     * Envoie le visiteur vers une autre page, avec un message facultatif, puis arrête le script.
     *
     * Exemple :
     *   $this->rediriger('admin/faq', 'Question ajoutée.');
     *
     * Toujours rediriger après un formulaire réussi : si le visiteur appuie ensuite sur F5,
     * il recharge la page d'arrivée, et ne renvoie pas le formulaire une 2e fois.
     */
    protected function rediriger(string $route, ?string $messageSucces = null): never
    {
        if ($messageSucces !== null) {
            ajouterMessage('succes', $messageSucces);
        }

        header('Location: ?route=' . $route);
        exit;
    }

    /**
     * RÉFLEXE N°2 : PREMIÈRE ligne de toute page réservée.
     *
     *   $this->exigerRole('admin');
     *   $this->exigerRole('moderateur', 'admin');   // l'un OU l'autre
     *
     * - visiteur non connecté      -> renvoyé vers l'accueil avec un message ;
     * - connecté sans le bon rôle  -> page 403, et le script s'arrête.
     *
     * Cacher un bouton dans le menu ne protège rien : n'importe qui peut taper l'adresse
     * à la main. Seule cette vérification, faite sur le serveur, protège vraiment la page.
     */
    protected function exigerRole(string ...$rolesAutorises): void
    {
        $utilisateur = utilisateurConnecte();

        if ($utilisateur === null) {
            ajouterMessage('erreur', 'Connectez-vous pour accéder à cette page.');
            $this->rediriger('accueil');
        }

        // true = comparaison stricte (type compris) : aucune conversion surprise.
        if (!in_array($utilisateur['code_role'], $rolesAutorises, true)) {
            afficherErreur(403);
        }
    }

    /**
     * Pour une action SANS formulaire à valider, mais qui modifie des données
     * (ex. un bouton "Supprimer") : exige une requête POST avec un jeton CSRF valide.
     *
     * Pourquoi pas un simple lien GET "?supprimer&id=3" ? Parce qu'un autre site pourrait
     * le déclencher à l'insu de l'admin, avec une simple image : <img src="…supprimer&id=3">.
     */
    protected function exigerPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            afficherErreur(403);
        }

        verifierCsrf();
    }
}
