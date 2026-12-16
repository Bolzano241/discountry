<?php
/**
 * MODÈLE de la table `favori` (onglet "Favoris" de la page profil).
 *
 * L'AJOUT d'un favori (bouton cœur sur la fiche d'un lieu) est géré ailleurs, hors
 * périmètre ici : ce modèle ne fait que lister et retirer.
 */
class FavoriModel
{
    /**
     * Les lieux favoris d'un utilisateur, en minicartes : une photo, le nom de la
     * ville, la note moyenne, et les types (Manger/Voir/Faire/Sortir) séparés par
     * ", " (même convention que VilleModel::listerLieux(), à boucler côté vue pour
     * en faire des badges séparés).
     */
    public function listerDeUtilisateur(int $idUtilisateur): array
    {
        $requete = db()->prepare(
            'SELECT
                l.id_lieu,
                l.nom,
                l.statut,
                v.nom AS ville,
                (
                    SELECT GROUP_CONCAT(t.libelle ORDER BY t.libelle SEPARATOR \', \')
                    FROM lieu_type lt
                    INNER JOIN type_lieu t ON t.id_type = lt.id_type
                    WHERE lt.id_lieu = l.id_lieu
                ) AS types,
                (
                    SELECT AVG(e.note)
                    FROM evalue e
                    WHERE e.id_lieu = l.id_lieu AND e.visible = TRUE
                ) AS moyenne,
                (
                    SELECT p.chemin
                    FROM photo_lieu p
                    WHERE p.id_lieu = l.id_lieu AND p.visible = TRUE
                    ORDER BY p.ordre
                    LIMIT 1
                ) AS photo
             FROM favori f
             INNER JOIN lieu l ON l.id_lieu = f.id_lieu
             INNER JOIN ville v ON v.id_ville = l.id_ville
             WHERE f.id_utilisateur = :id_utilisateur
               AND l.decision = \'valide\' AND l.actif = TRUE
             ORDER BY l.nom'
        );
        $requete->execute(['id_utilisateur' => $idUtilisateur]);

        return $requete->fetchAll();
    }

    public function retirer(int $idUtilisateur, int $idLieu): void
    {
        $requete = db()->prepare(
            'DELETE FROM favori WHERE id_utilisateur = :id_utilisateur AND id_lieu = :id_lieu'
        );
        $requete->execute(['id_utilisateur' => $idUtilisateur, 'id_lieu' => $idLieu]);
    }
}
