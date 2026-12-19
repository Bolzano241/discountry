<?php
/**
 * MODÈLE de la table `message_contact`
 * (id_message, nom, email, sujet, message, date_envoi, lu, id_utilisateur).
 * Même structure que FaqModel : du SQL préparé uniquement, aucun HTML, aucun $_POST.
 */
class MessageContactModel
{
    /**
     * Enregistre un message reçu par le formulaire de contact.
     *
     * @param array    $message       nom, email, sujet, message (déjà validés par ContactRequest)
     * @param int|null $idUtilisateur l'auteur s'il est connecté, null pour un visiteur
     */
    public function ajouter(array $message, ?int $idUtilisateur): void
    {
        $requete = db()->prepare(
            'INSERT INTO message_contact (nom, email, sujet, message, id_utilisateur)
             VALUES (:nom, :email, :sujet, :message, :id_utilisateur)'
        );
        $requete->execute([
            'nom'            => $message['nom'],
            'email'          => $message['email'],
            'sujet'          => $message['sujet'],
            'message'        => $message['message'],
            'id_utilisateur' => $idUtilisateur,
        ]);
    }

    /** Les messages les plus récents d'abord (les 200 derniers). */
    public function lister(): array
    {
        return db()->query(
            'SELECT id_message, nom, email, sujet, date_envoi, lu
             FROM message_contact
             ORDER BY date_envoi DESC, id_message DESC
             LIMIT 200'
        )->fetchAll();
    }

    /** Combien de messages n'ont pas encore été lus. */
    public function compterNonLus(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM message_contact WHERE lu = 0')->fetchColumn();
    }

    /** Un message complet, ou null si l'id n'existe pas. */
    public function trouver(int $id): ?array
    {
        $requete = db()->prepare(
            'SELECT id_message, nom, email, sujet, message, date_envoi, lu, id_utilisateur
             FROM message_contact WHERE id_message = :id'
        );
        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    public function marquerLu(int $id, bool $lu): void
    {
        $requete = db()->prepare('UPDATE message_contact SET lu = :lu WHERE id_message = :id');
        $requete->execute(['lu' => $lu ? 1 : 0, 'id' => $id]);
    }

    public function supprimer(int $id): void
    {
        $requete = db()->prepare('DELETE FROM message_contact WHERE id_message = :id');
        $requete->execute(['id' => $id]);
    }
}
