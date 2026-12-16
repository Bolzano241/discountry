<?php

/**
 * MODÈLE des signalements.
 *
 * Gère l'enregistrement des signalements en base de données.
 */
class SignalementModel
{
public function ajouter(array $signalement): void
{
    $requete = db()->prepare(
        'INSERT INTO signalement (
            motif,
            id_signaleur,
            id_lieu,
            id_photo,
            id_auteur_avis
        ) VALUES (
            :motif,
            :id_signaleur,
            :id_lieu,
            :id_photo,
            :id_auteur_avis
        )'
    );

    $requete->execute([
        'motif' => $signalement['motif'],
        'id_signaleur' => $signalement['id_signaleur'],
        'id_lieu' => $signalement['id_lieu'],
        'id_photo' => $signalement['id_photo'],
        'id_auteur_avis' => $signalement['id_auteur_avis'],
    ]);
}

/** Onglet "Signalements" de la page profil : ceux faits par cet utilisateur. */
public function listerDeUtilisateur(int $idSignaleur): array
{
    $requete = db()->prepare(
        'SELECT s.motif, s.date_signalement, s.traite, l.nom AS lieu, v.nom AS ville
           FROM signalement s
           INNER JOIN lieu l ON l.id_lieu = s.id_lieu
           INNER JOIN ville v ON v.id_ville = l.id_ville
          WHERE s.id_signaleur = :id_signaleur
          ORDER BY s.date_signalement DESC'
    );
    $requete->execute(['id_signaleur' => $idSignaleur]);

    return $requete->fetchAll();
}
}