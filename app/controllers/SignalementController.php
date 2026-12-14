
<?php

/**
 * CONTRÔLEUR des signalements.
 *
 * Gère les demandes de signalement des membres.
 */
class SignalementController extends Controller
{
    /**
     * Formulaire pour signaler un lieu.
     *
     * Adresse : ?route=lieu/signaler&id=1
     */
    public function signaler(): void
    {
        // Seuls les membres connectés peuvent signaler.
        $utilisateur = utilisateurConnecte();

        if ($utilisateur === null) {
            ajouterMessage('erreur', 'Connectez-vous pour signaler un contenu.');
            $this->rediriger('accueil');
        }

        // Récupération et vérification de l'identifiant du lieu.
        $idLieu = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($idLieu === false || $idLieu === null || $idLieu <= 0) {
            afficherErreur(404);
        }

        // Vérifier que le lieu existe et est visible.
        $lieu = (new LieuModel())->trouverVisible($idLieu);

        if ($lieu === null) {
            afficherErreur(404);
        }

        // Vérification du formulaire.
        $request = new SignalementRequest();

        if ($request->valide()) {
            (new SignalementModel())->ajouter([
                'motif' => $request->get('motif'),
                'id_signaleur' => (int) $utilisateur['id_utilisateur'],
                'id_lieu' => $idLieu,
                'id_photo' => null,
                'id_auteur_avis' => null,
            ]);

            $this->rediriger(
                'lieu&id=' . $idLieu,
                'Signalement envoyé.'
            );
        }

        // Affichage du formulaire.
        $this->afficher('signalement/formulaire', [
            'request' => $request,
            'lieu' => $lieu,
        ], titre: 'Signaler un lieu');
    }
}
