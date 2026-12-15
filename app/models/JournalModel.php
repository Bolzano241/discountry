<?php
// Table journal_moderation : l'historique de toutes les décisions des modérateurs.
// On n'y fait que des INSERT, jamais de modification ni de suppression.
class JournalModel
{
    // Ajoute une ligne. $action doit être une des valeurs prévues dans la base
    // (valider_lieu, refuser_lieu, masquer_avis...).
    public function ajouter(string $action, ?string $motif, int $idModerateur, ?int $idLieu): void
    {
        $requete = db()->prepare(
            'INSERT INTO journal_moderation (action, motif, id_moderateur, id_lieu)
             VALUES (:action, :motif, :id_moderateur, :id_lieu)'
        );
        $requete->execute([
            'action'        => $action,
            'motif'         => $motif,
            'id_moderateur' => $idModerateur,
            'id_lieu'       => $idLieu,
        ]);
    }
}
