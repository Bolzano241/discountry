<?php
// Règles du formulaire « Proposer une pépite »
class PropositionRequest extends Request
{
    // Types de photo acceptés, et l'extension qu'on donne au fichier
    public const TYPES_PHOTO = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    protected function regles(): void
    {
        $this->obligatoire('nom', 'Donnez le nom du lieu.');
        $this->longueurMax('nom', 150);

        $this->obligatoire('adresse', "Indiquez l'adresse.");
        $this->longueurMax('adresse', 255);

        $this->obligatoire('id_ville', 'Choisissez une ville.');
        $this->entier('id_ville', min: 1);

        // Au moins une case « type » cochée
        if (empty($_POST['types'])) {
            $this->ajouterErreur('types', 'Choisissez au moins un type.');
        }

        $this->longueurMax('prix', 50);
        $this->longueurMax('horaires', 255);

        // Photo facultative : si un fichier est envoyé, on vérifie qu'il est bien arrivé,
        // que c'est vraiment une image (on lit le fichier, pas son nom) et qu'il fait moins de 2 Mo
        if (!empty($_FILES['photo']['name'])) {
            $photo = $_FILES['photo'];
            if ($photo['error'] !== UPLOAD_ERR_OK) {
                $this->ajouterErreur('photo', "La photo n'a pas pu être envoyée.");
            } elseif (!isset(self::TYPES_PHOTO[mime_content_type($photo['tmp_name'])])) {
                $this->ajouterErreur('photo', 'La photo doit être en JPG, PNG ou WebP.');
            } elseif ($photo['size'] > 2 * 1024 * 1024) {
                $this->ajouterErreur('photo', 'La photo ne doit pas dépasser 2 Mo.');
            }
        }
    }
}
