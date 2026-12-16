<?php
// Page « Proposer une pépite » : ?route=proposer
class PropositionController extends Controller
{
    // Motifs de refus que le modérateur peut choisir
    public const MOTIFS_REFUS = ['Doublon', 'Lieu inexistant', 'Publicité', 'Hors règle', 'Photos inadaptées'];

    public function ajouter(): void
    {
        // Il faut être connecté pour proposer une pépite
        $this->exigerRole('membre', 'commercant', 'moderateur', 'admin');

        $request = new PropositionRequest();

        if ($request->valide()) {
            // Champ par champ, jamais donnees() pour un INSERT : un visiteur ne doit
            // jamais pouvoir glisser une colonne en plus (ex. id_proposeur, statut).
            $pepite = [
                'nom'         => $request->get('nom'),
                'adresse'     => $request->get('adresse'),
                'description' => $request->get('description'),
                'conseil'     => $request->get('conseil'),
                'prix'        => $request->get('prix'),
                'horaires'    => $request->get('horaires'),
                'id_ville'    => $request->get('id_ville'),
            ];
            $modele = new LieuModel();

            // 1. le lieu, 2. ses types (une ligne par case cochée)
            $idUtilisateur = utilisateurConnecte()['id_utilisateur'];
            $idLieu = $modele->ajouterPepite($pepite, $idUtilisateur);
            foreach ((array) ($_POST['types'] ?? []) as $idType) {
                $modele->ajouterType($idLieu, (int) $idType);
            }

            // 3. la photo s'il y en a une : rangée dans public/uploads/lieux/<id du lieu>/
            if (!empty($_FILES['photo']['name'])) {
                $type = mime_content_type($_FILES['photo']['tmp_name']);
                $nomFichier = bin2hex(random_bytes(8)) . '.' . PropositionRequest::TYPES_PHOTO[$type];
                $dossier = 'uploads/lieux/' . $idLieu;
                $public = __DIR__ . '/../../public/';

                if (!is_dir($public . $dossier)) {
                    mkdir($public . $dossier, 0755, true);
                }
                move_uploaded_file($_FILES['photo']['tmp_name'], $public . $dossier . '/' . $nomFichier);
                $modele->ajouterPhoto($idLieu, $dossier . '/' . $nomFichier, $idUtilisateur);
            }

            $this->rediriger('proposer', 'Merci ! Votre pépite sera vérifiée par un modérateur.');
        }

        $this->afficher('proposition/formulaire', [
            'request' => $request,
            'villes'  => (new VilleModel())->listerPubliees(),
            'types'   => (new TypeLieuModel())->lister(),
        ], titre: 'Proposer une pépite', css: 'proposer');
    }

    // Espace modérateur : les pépites qui attendent une décision (?route=moderation/propositions)
    public function moderationListe(): void
    {
        $this->exigerRole('moderateur', 'admin');

        $modele = new LieuModel();
        $pepites = $modele->listerEnAttente();

        // Pour chaque pépite, on ajoute ses types et ses photos (méthodes d'Olivier)
        foreach ($pepites as $i => $pepite) {
            $pepites[$i]['types'] = $modele->listerTypes($pepite['id_lieu']);
            $pepites[$i]['photos'] = $modele->listerPhotos($pepite['id_lieu']);
        }

        $this->afficher('proposition/moderation', [
            'pepites' => $pepites,
            'motifs'  => self::MOTIFS_REFUS,
        ], titre: 'Pépites à valider', css: 'proposer');
    }

    // Bouton « Valider »
    public function valider(): void
    {
        $this->exigerRole('moderateur', 'admin');
        $this->exigerPost(); // formulaire POST avec jeton CSRF

        $idLieu = (int) ($_POST['id'] ?? 0);
        $idModerateur = utilisateurConnecte()['id_utilisateur'];

        // valider() renvoie false si la pépite n'est plus en attente (déjà traitée)
        if ((new LieuModel())->valider($idLieu, $idModerateur)) {
            (new JournalModel())->ajouter('valider_lieu', null, $idModerateur, $idLieu);
            $this->rediriger('moderation/propositions', 'Pépite validée : elle est visible sur le site.');
        }

        ajouterMessage('erreur', 'Cette pépite a déjà été traitée.');
        $this->rediriger('moderation/propositions');
    }

    // Bouton « Refuser », avec un motif obligatoire
    public function refuser(): void
    {
        $this->exigerRole('moderateur', 'admin');
        $this->exigerPost();

        $idLieu = (int) ($_POST['id'] ?? 0);
        $motif = $_POST['motif'] ?? '';
        $idModerateur = utilisateurConnecte()['id_utilisateur'];

        if (!in_array($motif, self::MOTIFS_REFUS)) {
            ajouterMessage('erreur', 'Choisissez un motif de refus.');
            $this->rediriger('moderation/propositions');
        }

        if ((new LieuModel())->refuser($idLieu, $motif, $idModerateur)) {
            (new JournalModel())->ajouter('refuser_lieu', $motif, $idModerateur, $idLieu);
            $this->rediriger('moderation/propositions', 'Pépite refusée.');
        }

        ajouterMessage('erreur', 'Cette pépite a déjà été traitée.');
        $this->rediriger('moderation/propositions');
    }
}
