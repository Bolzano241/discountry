<?php
/**
 * MODELE des villes (Timothy).
 *
 * Toutes les requetes SQL sur les villes sont ici, en requetes preparees.
 * Une ville n'est visible sur le site que si l'admin l'a publiee (publiee = TRUE).
 */
class VilleModel
{
    /**
     * Liste des villes publiees, pour la page "Les villes".
     *
     * Pour chaque ville : sa region et le nombre de lieux visibles
     * (un lieu est visible s'il est valide ET actif, comme partout sur le site).
     */
    public function listerPubliees(): array
    {
        $requete = db()->prepare(
            'SELECT
                v.id_ville,
                v.nom,
                v.description,
                r.nom AS region,
                (
                    SELECT COUNT(*)
                    FROM lieu l
                    WHERE l.id_ville = v.id_ville
                      AND l.decision = \'valide\'
                      AND l.actif = TRUE
                ) AS nombre_lieux
             FROM ville v
             INNER JOIN region r
                ON r.id_region = v.id_region
             WHERE v.publiee = TRUE
             ORDER BY v.nom'
        );

        $requete->execute();

        return $requete->fetchAll();
    }

    /**
     * TOUTES les photos des villes publiees, en une seule requete,
     * pour le diaporama au survol des cartes de la page "Les villes".
     */
    public function listerPhotosVilles(): array
    {
        $requete = db()->prepare(
            'SELECT p.id_ville, p.chemin
             FROM photo_ville p
             INNER JOIN ville v
                ON v.id_ville = p.id_ville
             WHERE v.publiee = TRUE
             ORDER BY p.id_ville, p.ordre, p.id_photo'
        );

        $requete->execute();

        return $requete->fetchAll();
    }

    /**
     * Une ville publiee, avec le nom de sa region, ou null si elle n'existe pas
     * ou n'est pas publiee (le visiteur aura alors une page 404).
     */
    public function trouverPubliee(int $id): ?array
    {
        $requete = db()->prepare(
            'SELECT
                v.id_ville,
                v.nom,
                v.description,
                v.latitude,
                v.longitude,
                r.nom AS region
             FROM ville v
             INNER JOIN region r
                ON r.id_region = v.id_region
             WHERE v.id_ville = :id
               AND v.publiee = TRUE'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    /**
     * Les photos de la ville, dans l'ordre du carrousel.
     */
    public function listerPhotos(int $id): array
    {
        $requete = db()->prepare(
            'SELECT id_photo, chemin, legende
             FROM photo_ville
             WHERE id_ville = :id
             ORDER BY ordre, id_photo'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * Les quartiers de la ville, par ordre alphabetique.
     */
    public function listerQuartiers(int $id): array
    {
        $requete = db()->prepare(
            'SELECT id_quartier, nom
             FROM quartier
             WHERE id_ville = :id
             ORDER BY nom'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * Les lieux visibles de la ville (valides ET actifs).
     *
     * Pour chaque lieu : son quartier, ses types (ex. "Manger, Voir"), sa note moyenne
     * et son nombre d'avis visibles. Les photos sont lues a part (listerPhotosLieux).
     * Les mieux notes d'abord ; les lieux sans avis a la fin.
     */
    public function listerLieux(int $id): array
    {
        $requete = db()->prepare(
            'SELECT
                l.id_lieu,
                l.nom,
                l.statut,
                q.nom AS quartier,
                (
                    SELECT GROUP_CONCAT(t.libelle ORDER BY t.libelle SEPARATOR \', \')
                    FROM lieu_type lt
                    INNER JOIN type_lieu t ON t.id_type = lt.id_type
                    WHERE lt.id_lieu = l.id_lieu
                ) AS types,
                (
                    SELECT AVG(e.note)
                    FROM evalue e
                    WHERE e.id_lieu = l.id_lieu
                      AND e.visible = TRUE
                ) AS moyenne,
                (
                    SELECT COUNT(*)
                    FROM evalue e
                    WHERE e.id_lieu = l.id_lieu
                      AND e.visible = TRUE
                ) AS nombre_avis
             FROM lieu l
             LEFT JOIN quartier q
                ON q.id_quartier = l.id_quartier
             WHERE l.id_ville = :id
               AND l.decision = \'valide\'
               AND l.actif = TRUE
             ORDER BY moyenne IS NULL, moyenne DESC, nombre_avis DESC, l.nom'
        );

        $requete->execute(['id' => $id]);

        return $requete->fetchAll();
    }

    /**
     * TOUTES les photos visibles des lieux visibles de la ville, en une seule requete.
     *
     * Le controleur les range ensuite par lieu : une requete pour toute la page,
     * au lieu d'une requete par lieu.
     */
    public function listerPhotosLieux(int $idVille): array
    {
        $requete = db()->prepare(
            'SELECT p.id_lieu, p.chemin
             FROM photo_lieu p
             INNER JOIN lieu l
                ON l.id_lieu = p.id_lieu
             WHERE l.id_ville = :id
               AND l.decision = \'valide\'
               AND l.actif = TRUE
               AND p.visible = TRUE
             ORDER BY p.id_lieu, p.ordre, p.id_photo'
        );

        $requete->execute(['id' => $idVille]);

        return $requete->fetchAll();
    }
}
