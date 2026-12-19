<?php
/**
 * Page « Contact » (Patricia) et réception des messages par l'admin.
 *
 *   index()          : le formulaire public (affichage, puis enregistrement du message) ;
 *   adminListe()     : les messages reçus, réservé aux admins ;
 *   adminVoir()      : un message (il passe en « lu » à l'ouverture) ;
 *   adminLu()        : marquer lu / non lu (formulaire POST) ;
 *   adminSupprimer() : supprimer un message (formulaire POST).
 *
 * Les messages contiennent des données personnelles (nom, e-mail) : seuls les admins les lisent.
 */
class ContactController extends Controller
{
    /** Polices du thème verre (les mêmes que les pages Connexion, Inscription et Villes). */
    private const POLICES = 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap';

    // =======================================================================
    //  Partie publique
    // =======================================================================

    public function index(): void
    {
        $request = new ContactRequest(); // si le formulaire est envoyé : CSRF + règles vérifiés ici

        if ($request->valide()) {
            // Champ piège « site_web » : invisible pour une personne, rempli par les robots.
            // S'il est rempli, on fait comme si tout allait bien, sans rien enregistrer.
            if ($request->get('site_web') === '') {
                $utilisateur = utilisateurConnecte();

                (new MessageContactModel())->ajouter([
                    'nom'     => $request->get('nom'),
                    'email'   => $request->emailNormalise('email'),
                    'sujet'   => ContactRequest::MOTIFS[$request->get('motif')][0],
                    'message' => $request->get('message'),
                ], $utilisateur !== null ? (int) $utilisateur['id_utilisateur'] : null);
            }

            $this->rediriger('contact', "Merci, ton message a bien été envoyé à l'équipe.");
        }

        $this->afficher('contact/index', ['request' => $request], titre: 'Contact', css: 'contact', theme: 'verre', polices: self::POLICES);
    }


    // =======================================================================
    //  Backoffice (réservé aux admins)
    // =======================================================================

    public function adminListe(): void
    {
        $this->exigerRole('admin');

        $modele = new MessageContactModel();

        $this->afficher('contact/admin_liste', [
            'messagesRecus' => $modele->lister(),
            'nonLus'   => $modele->compterNonLus(),
        ], titre: 'Messages - Backoffice', css: 'admin');
    }

    public function adminVoir(): void
    {
        $this->exigerRole('admin');

        $id = (int) ($_GET['id'] ?? 0);
        $modele = new MessageContactModel();
        $message = $modele->trouver($id);

        if ($message === null) {
            afficherErreur(404);
        }

        if (!$message['lu']) {
            $modele->marquerLu($id, true); // ouvrir un message = l'avoir lu
        }

        $this->afficher('contact/admin_voir', ['messageContact' => $message], titre: 'Message - Backoffice', css: 'admin');
    }

    public function adminLu(): void
    {
        $this->exigerRole('admin');
        $this->exigerPost();

        (new MessageContactModel())->marquerLu((int) ($_POST['id'] ?? 0), ($_POST['lu'] ?? '') === '1');

        $this->rediriger('admin/messages', 'Message mis à jour.');
    }

    public function adminSupprimer(): void
    {
        $this->exigerRole('admin');
        $this->exigerPost();

        (new MessageContactModel())->supprimer((int) ($_POST['id'] ?? 0));

        $this->rediriger('admin/messages', 'Message supprimé.');
    }
}
