<?php
/**
 * CONTROLEUR des pages Villes (Timothy).
 *
 * Adresses : ?route=villes       -> liste des villes publiees
 *            ?route=ville&id=1   -> page d'une ville
 */
class VilleController extends Controller
{
    /** Memes polices que les pages de compte (Mouhammed), pour garder le meme style. */
    private const POLICES = 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500&display=swap';

    /**
     * Page "Les villes" : toutes les villes publiees, en cartes.
     */
    public function index(): void
    {
        $modele = new VilleModel();

        // On range les photos par ville : $photosParVille[3] = ['img/a.jpg', 'img/b.jpg', ...]
        $photosParVille = [];

        foreach ($modele->listerPhotosVilles() as $photo) {
            $photosParVille[$photo['id_ville']][] = $photo['chemin'];
        }

        // Chaque ville recoit la liste de ses photos (vide si elle n'en a pas).
        $villes = [];

        foreach ($modele->listerPubliees() as $ville) {
            $ville['photos'] = $photosParVille[$ville['id_ville']] ?? [];
            $villes[] = $ville;
        }

        $this->afficher('ville/index', ['villes' => $villes], titre: 'Les villes', css: 'ville', theme: 'verre', polices: self::POLICES);
    }

    /**
     * Page d'une ville : description, photos, quartiers, puis ses lieux
     * separes en "Lieux célèbres" et "Pépites".
     */
    public function voir(): void
    {
        // L'id vient de l'adresse : on verifie que c'est bien un entier positif.
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            afficherErreur(404);
        }

        $modele = new VilleModel();
        $ville = $modele->trouverPubliee($id);

        // Ville inconnue ou pas encore publiee par l'admin : page 404.
        if ($ville === null) {
            afficherErreur(404);
        }

        // On range les photos par lieu : $photosParLieu[12] = ['img/a.png', 'img/b.png', ...]
        $photosParLieu = [];

        foreach ($modele->listerPhotosLieux($id) as $photo) {
            $photosParLieu[$photo['id_lieu']][] = $photo['chemin'];
        }

        // On range chaque lieu dans la bonne section selon son statut,
        // avec la liste de ses photos (vide s'il n'en a pas).
        $celebres = [];
        $pepites = [];

        foreach ($modele->listerLieux($id) as $lieu) {
            $lieu['photos'] = $photosParLieu[$lieu['id_lieu']] ?? [];

            if ($lieu['statut'] === 'pepite') {
                $pepites[] = $lieu;
            } else {
                $celebres[] = $lieu;
            }
        }

        $this->afficher('ville/voir', [
            'ville'     => $ville,
            'photos'    => $modele->listerPhotos($id),
            'quartiers' => $modele->listerQuartiers($id),
            'celebres'  => $celebres,
            'pepites'   => $pepites,
        ], titre: $ville['nom'], css: 'ville', theme: 'verre', polices: self::POLICES);
    }
}
