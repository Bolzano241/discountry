
<?php
/**
 * MODELE de la fiche individuelle d'un lieu.
 *
 * Toutes les requetes SQL relatives a la fiche sont centralisees ici.
 * Les donnees sont recuperees uniquement avec des requetes preparees.
 */
class LieuModel
{
    /**
     * Recupere un lieu publiable, ou null s'il n'existe pas.
     *
     * Un lieu est publiable uniquement s'il est valide et actif.
     */
    public function trouverVisible(int $id): ?array
    {
        $requete = db()->prepare(
            'SELECT
                l.id_lieu,
                l.nom,
                l.statut,
                l.adresse,
                l.description,
                l.conseil,
                l.prix,
                l.horaires,
                l.lien_officiel,
                v.nom AS ville,
                u.pseudo AS pseudo_proposeur
            FROM lieu l
            INNER JOIN ville v
                ON v.id_ville = l.id_ville
            LEFT JOIN utilisateur u
                ON u.id_utilisateur = l.id_proposeur
            WHERE l.id_lieu = :id
              AND l.decision = \'valide\'
              AND l.actif = TRUE'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    /**
     * Recupere les types associes au lieu.
     */
    public function listerTypes(int $id): array
    {
        $requete = db()->prepare(
            'SELECT t.libelle
             FROM lieu_type lt
             INNER JOIN type_lieu t ON t.id_type = lt.id_type
             WHERE lt.id_lieu = :id
             ORDER BY t.libelle'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * Recupere uniquement les photos visibles, dans leur ordre d'affichage.
     */
    public function listerPhotos(int $id): array
    {
        $requete = db()->prepare(
            'SELECT id_photo, chemin, ordre
             FROM photo_lieu
             WHERE id_lieu = :id
               AND visible = TRUE
             ORDER BY ordre, id_photo'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * Recupere les avis visibles et le pseudo de leur auteur.
     * La reponse du commercant est incluse.
     */
    public function listerAvis(int $id): array
    {
        $requete = db()->prepare(
            'SELECT
                e.id_utilisateur,
                e.note,
                e.commentaire,
                e.date_visite,
                e.date_avis,
                e.reponse,
                u.pseudo
             FROM evalue e
             INNER JOIN utilisateur u
                ON u.id_utilisateur = e.id_utilisateur
             WHERE e.id_lieu = :id
               AND e.visible = TRUE
             ORDER BY e.date_avis DESC'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * Calcule la moyenne et le nombre d'avis visibles.
     */
    public function statistiquesAvis(int $id): array
    {
        $requete = db()->prepare(
            'SELECT
                COUNT(*) AS nombre_avis,
                AVG(note) AS moyenne
             FROM evalue
             WHERE id_lieu = :id
               AND visible = TRUE'
        );

        $requete->execute(['id' => $id]);

        $statistiques = $requete->fetch();

        return [
            'nombre_avis' => (int) $statistiques['nombre_avis'],
            'moyenne' => $statistiques['moyenne'] !== null
                ? (float) $statistiques['moyenne']
                : null,
        ];
    }

    // --- Proposer une pépite (Cédric) ---

    // Ajoute une pépite proposée par un membre. Elle part « en attente » (valeur par défaut de la base).
    // Renvoie l'id du nouveau lieu.
    public function ajouterPepite(array $pepite, int $idProposeur): int
    {
        $requete = db()->prepare(
            "INSERT INTO lieu (nom, statut, adresse, description, conseil, prix, horaires, id_ville, id_proposeur)
             VALUES (:nom, 'pepite', :adresse, :description, :conseil, :prix, :horaires, :id_ville, :id_proposeur)"
        );
        $requete->execute([
            'nom'          => $pepite['nom'],
            'adresse'      => $pepite['adresse'],
            'description'  => $pepite['description'] ?: null, // champ vide -> NULL dans la base
            'conseil'      => $pepite['conseil'] ?: null,
            'prix'         => $pepite['prix'] ?: null,
            'horaires'     => $pepite['horaires'] ?: null,
            'id_ville'     => (int) $pepite['id_ville'],
            'id_proposeur' => $idProposeur,
        ]);

        return (int) db()->lastInsertId();
    }

    // Relie un lieu à un type (Manger, Voir, Faire, Sortir)
    public function ajouterType(int $idLieu, int $idType): void
    {
        $requete = db()->prepare('INSERT INTO lieu_type (id_lieu, id_type) VALUES (:id_lieu, :id_type)');
        $requete->execute(['id_lieu' => $idLieu, 'id_type' => $idType]);
    }

    // Ajoute une photo à un lieu (le fichier est déjà copié dans public/uploads)
    public function ajouterPhoto(int $idLieu, string $chemin, int $idUtilisateur): void
    {
        $requete = db()->prepare(
            'INSERT INTO photo_lieu (chemin, id_lieu, id_utilisateur) VALUES (:chemin, :id_lieu, :id_utilisateur)'
        );
        $requete->execute(['chemin' => $chemin, 'id_lieu' => $idLieu, 'id_utilisateur' => $idUtilisateur]);
    }

    // Les pépites qui attendent un modérateur, les plus anciennes d'abord
    public function listerEnAttente(): array
    {
        return db()->query(
            "SELECT l.id_lieu, l.nom, l.adresse, l.description, l.conseil, l.prix, l.horaires,
                    v.nom AS ville, u.pseudo AS pseudo_proposeur
             FROM lieu l
             INNER JOIN ville v ON v.id_ville = l.id_ville
             LEFT JOIN utilisateur u ON u.id_utilisateur = l.id_proposeur
             WHERE l.decision = 'en_attente'
             ORDER BY l.id_lieu"
        )->fetchAll();
    }

    // Valide une pépite en attente. Renvoie false si elle n'était plus en attente.
    public function valider(int $idLieu, int $idModerateur): bool
    {
        $requete = db()->prepare(
            "UPDATE lieu SET decision = 'valide', id_moderateur = :id_moderateur, date_decision = NOW()
             WHERE id_lieu = :id_lieu AND decision = 'en_attente'"
        );
        $requete->execute(['id_moderateur' => $idModerateur, 'id_lieu' => $idLieu]);

        return $requete->rowCount() === 1; // 1 ligne modifiée = c'est bon
    }

    // Refuse une pépite en attente, avec le motif. Renvoie false si elle n'était plus en attente.
    public function refuser(int $idLieu, string $motif, int $idModerateur): bool
    {
        $requete = db()->prepare(
            "UPDATE lieu SET decision = 'refuse', motif = :motif, id_moderateur = :id_moderateur, date_decision = NOW()
             WHERE id_lieu = :id_lieu AND decision = 'en_attente'"
        );
        $requete->execute(['motif' => $motif, 'id_moderateur' => $idModerateur, 'id_lieu' => $idLieu]);

        return $requete->rowCount() === 1;
    }

    /**
     * Onglet "Propositions" de la page profil : les lieux proposés par un membre,
     * quelle que soit la décision (en_attente/valide/refuse).
     *
     * NOTE : la table `lieu` n'a pas de colonne "date de proposition" — seulement
     * date_decision (NULL tant qu'en attente). Pas de date affichable pour une
     * proposition encore en attente avec le schéma actuel.
     */
    public function listerProposees(int $idProposeur): array
    {
        $requete = db()->prepare(
            'SELECT
                l.id_lieu,
                l.nom,
                l.decision,
                l.motif,
                l.date_decision,
                v.nom AS ville,
                (
                    SELECT p.chemin
                    FROM photo_lieu p
                    WHERE p.id_lieu = l.id_lieu AND p.visible = TRUE
                    ORDER BY p.ordre
                    LIMIT 1
                ) AS photo
             FROM lieu l
             INNER JOIN ville v ON v.id_ville = l.id_ville
             WHERE l.id_proposeur = :id_proposeur
             ORDER BY COALESCE(l.date_decision, \'9999-12-31\') DESC'
        );
        $requete->execute(['id_proposeur' => $idProposeur]);

        return $requete->fetchAll();
    }
}
