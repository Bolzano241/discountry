<?php

/**
 * CONTRÔLEUR des signalements.
 *
 * Gère les demandes de signalement des membres.
 */
class SignalementController extends Controller
{
    /**
     * Formulaire pour signaler un lieu ou une photo.
     */
    public function signaler(): void
    {
        // Seuls les membres connectés peuvent signaler.
        $utilisateur = utilisateurConnecte();

        if ($utilisateur === null) {
            ajouterMessage('erreur', 'Connectez-vous pour signaler un contenu.');
            $this->rediriger('accueil');
        }

        // Récupération des identifiants.
        $idLieu = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $idPhoto = filter_input(INPUT_GET, 'photo', FILTER_VALIDATE_INT);

        if ($idLieu === false || $idLieu === null || $idLieu <= 0) {
            afficherErreur(404);
        }

        if ($idPhoto === false || ($idPhoto !== null && $idPhoto <= 0)) {
            afficherErreur(404);
        }

        // Vérifier que le lieu existe et est visible.
        $lieuModel = new LieuModel();
        $lieu = $lieuModel->trouverVisible($idLieu);

        if ($lieu === null) {
            afficherErreur(404);
        }

        // Vérifier que la photo existe et appartient au lieu.
        $photo = null;

        if ($idPhoto !== null) {
            $photos = $lieuModel->listerPhotos($idLieu);

            foreach ($photos as $photoLieu) {
                if ((int) $photoLieu['id_photo'] === $idPhoto) {
                    $photo = $photoLieu;
                    break;
                }
            }

            if ($photo === null) {
                afficherErreur(404);
            }
        }

        // Vérification du formulaire.
        $request = new SignalementRequest();

        if ($request->valide()) {
            (new SignalementModel())->ajouter([
                'motif' => $request->get('motif'),
                'id_signaleur' => (int) $utilisateur['id_utilisateur'],
                'id_lieu' => $idLieu,
                'id_photo' => $idPhoto,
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
            'photo' => $photo,
        ], titre: 'Signaler un contenu');
    }
}
