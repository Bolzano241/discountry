<?php
/**
 * Controleur des pages relatives aux lieux.
 */
class LieuController extends Controller
{
    /**
     * Page generale des lieux.
     */
    public function index(): void
    {
        $this->afficher('lieu/index', titre: 'Les lieux', css: 'lieu');
    }

    /**
     * Fiche individuelle d'un lieu.
     *
     * Adresse : ?route=lieu&id=1
     */
    public function voir(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            afficherErreur(404);
        }

        $modele = new LieuModel();

        $lieu = $modele->trouverVisible($id);

        if ($lieu === null) {
            afficherErreur(404);
        }

        $types = $modele->listerTypes($id);
        $photos = $modele->listerPhotos($id);
        $avis = $modele->listerAvis($id);
        $statistiques = $modele->statistiquesAvis($id);

        // Seuls les liens HTTP et HTTPS sont autorises.
        $schema = $lieu['lien_officiel'] !== null
            ? parse_url($lieu['lien_officiel'], PHP_URL_SCHEME)
            : null;

        $lienOfficiel = in_array($schema, ['http', 'https'], true)
            ? $lieu['lien_officiel']
            : null;

        $this->afficher('lieu/voir', [
            'lieu' => $lieu,
            'types' => $types,
            'photos' => $photos,
            'avis' => $avis,
            'statistiques' => $statistiques,
            'lienOfficiel' => $lienOfficiel,
        ], titre: $lieu['nom'], css: 'lieu');
    }
}
