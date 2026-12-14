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
}