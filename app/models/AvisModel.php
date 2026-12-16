<?php
/**
 * MODÈLE de la table `evalue` (onglet "Avis" de la page profil).
 *
 * Volontairement minimal : juste la lecture nécessaire ici. La PR d'Olivier sur le
 * dépôt d'avis (pas encore mergée) apportera sûrement son propre AvisModel plus
 * complet — à fusionner avec celui-ci à ce moment-là plutôt que d'avoir deux
 * fichiers séparés (même situation que VilleModel entre Timothy et Cédric).
 */
class AvisModel
{
    /** Les avis laissés par un utilisateur, les plus récents d'abord. */
    public function listerDeUtilisateur(int $idUtilisateur): array
    {
        $requete = db()->prepare(
            'SELECT
                e.note,
                e.commentaire,
                e.date_visite,
                e.date_avis,
                e.reponse,
                l.id_lieu,
                l.nom AS lieu,
                v.nom AS ville
             FROM evalue e
             INNER JOIN lieu l ON l.id_lieu = e.id_lieu
             INNER JOIN ville v ON v.id_ville = l.id_ville
             WHERE e.id_utilisateur = :id_utilisateur
             ORDER BY e.date_avis DESC'
        );
        $requete->execute(['id_utilisateur' => $idUtilisateur]);

        return $requete->fetchAll();
    }
}
