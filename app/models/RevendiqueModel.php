<?php
/**
 * MODÈLE de la table `revendique` (onglet "Revendications", commerçants uniquement).
 */
class RevendiqueModel
{
    /** Les revendications d'un commerçant, les plus récentes d'abord. */
    public function listerDuCommercant(int $idUtilisateur): array
    {
        $requete = db()->prepare(
            'SELECT
                r.statut,
                r.motif,
                r.date_demande,
                r.date_decision,
                l.id_lieu,
                l.nom AS lieu,
                v.nom AS ville
             FROM revendique r
             INNER JOIN lieu l ON l.id_lieu = r.id_lieu
             INNER JOIN ville v ON v.id_ville = l.id_ville
             WHERE r.id_utilisateur = :id_utilisateur
             ORDER BY r.date_demande DESC'
        );
        $requete->execute(['id_utilisateur' => $idUtilisateur]);

        return $requete->fetchAll();
    }
}
