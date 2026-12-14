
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
}
