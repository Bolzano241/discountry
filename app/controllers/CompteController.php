<?php
/**
 * Compte utilisateur : connexion, inscription, déconnexion (Mouhammed).
 */
class CompteController extends Controller
{
    private const POLICES = 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500&display=swap';

    public function connexion(): void
    {
        if (utilisateurConnecte() !== null) {
            $this->rediriger('accueil');
        }

        // Lu en GET (lien "?route=connexion&retour=...") ou en POST (champ caché du
        // formulaire, qui le reporte d'un essai à l'autre) : toujours la même valeur.
        $retourBrut = $_POST['retour'] ?? $_GET['retour'] ?? null;
        $retour = $this->retourValide(is_string($retourBrut) ? $retourBrut : null);

        $request = new ConnexionRequest();

        if ($request->valide()) {
            $email = $request->emailNormalise('email');
            $modele = new UtilisateurModel();
            $utilisateur = $modele->trouverPourConnexion($email);

            if ($utilisateur === null) {
                $request->identifiantsInconnus();
            } elseif ((int) $utilisateur['secondes_attente'] > 0) {
                // Trop de tentatives : on ne vérifie même pas le mot de passe, et on ne
                // touche pas au compteur (sinon l'attente recommencerait à chaque essai).
                $request->tropDeTentatives((int) $utilisateur['secondes_attente']);
            } elseif (!password_verify($request->get('mot_de_passe'), $utilisateur['mot_de_passe'])) {
                $modele->enregistrerEchec((int) $utilisateur['id_utilisateur']);
                $request->identifiantsInconnus();
            } elseif (!$utilisateur['actif']) {
                $request->compteDesactive();
            } elseif ($utilisateur['suspendu']) {
                $motif = $modele->dernierMotifSuspension((int) $utilisateur['id_utilisateur']);
                $request->compteSuspendu($utilisateur['fin_suspension'], $motif);
            } else {
                // Succès. password_needs_rehash() : si l'empreinte a été créée avec un
                // réglage de bcrypt plus ancien (moins solide), on la renouvelle au
                // passage — on a justement le mot de passe en clair sous la main.
                $nouveauHash = password_needs_rehash($utilisateur['mot_de_passe'], PASSWORD_DEFAULT)
                    ? password_hash($request->get('mot_de_passe'), PASSWORD_DEFAULT)
                    : null;

                $modele->enregistrerConnexion((int) $utilisateur['id_utilisateur'], $nouveauHash);
                connecter((int) $utilisateur['id_utilisateur']);

                $this->rediriger($retour ?? 'accueil', sprintf(ConnexionRequest::CONNECTE, $utilisateur['pseudo']));
            }
        }

        $this->afficher('compte/connexion', [
            'request' => $request,
            'alerte' => $request->alerte(),
            'retour' => $retour,
            'lienMotDePasseOublie' => false, // pas encore de page de réinitialisation
        ], titre: 'Connexion', css: 'compte', theme: 'verre', polices: self::POLICES);
    }

    public function inscription(): void
    {
        if (utilisateurConnecte() !== null) {
            $this->rediriger('accueil');
        }

        $request = new InscriptionRequest();
        $modele = new UtilisateurModel();

        if ($request->valide()) {
            $email = $request->emailNormalise('email');
            $pseudo = $request->get('pseudo');

            // Les deux vérifications sont faites, même si la première échoue déjà :
            // le visiteur voit les deux erreurs d'un coup, pas l'une après l'autre.
            if ($modele->emailExiste($email)) {
                $request->emailDejaUtilise();
            }

            if ($modele->pseudoExiste($pseudo)) {
                $request->pseudoDejaUtilise();
            }
        }

        if ($request->valide()) {
            $hash = password_hash($request->get('mot_de_passe'), PASSWORD_DEFAULT);
            $nouvelId = null;

            try {
                $nouvelId = $modele->ajouter(
                    $request->get('prenom'),
                    $request->get('nom'),
                    $pseudo,
                    $email,
                    $hash
                );
            } catch (PDOException $erreur) {
                // 23000 = contrainte UNIQUE violée : deux inscriptions avec le même
                // pseudo ou e-mail à la même seconde (très rare, mais possible). On
                // refait les deux vérifications pour afficher un message clair, plutôt
                // qu'une erreur SQL illisible. Toute autre erreur est anormale : on la
                // laisse remonter (elle finira dans le journal du serveur).
                if ($erreur->getCode() !== '23000') {
                    throw $erreur;
                }

                if ($modele->emailExiste($email)) {
                    $request->emailDejaUtilise();
                }

                if ($modele->pseudoExiste($pseudo)) {
                    $request->pseudoDejaUtilise();
                }
            }

            if ($nouvelId !== null) {
                connecter($nouvelId);
                $this->rediriger('accueil', sprintf(InscriptionRequest::BIENVENUE, $pseudo));
            }
        }

        $this->afficher('compte/inscription', [
            'request' => $request,
        ], titre: 'Créer un compte', css: 'compte', theme: 'verre', polices: self::POLICES);
    }

    public function deconnexion(): void
    {
        $this->exigerPost();
        deconnecter();
        $this->rediriger('accueil', ConnexionRequest::DECONNEXION);
    }

    /**
     * Valide la destination d'un retour après connexion : un simple nom de route, avec
     * un éventuel "&id=123", qui existe réellement dans app/routes.php et n'est ni la
     * connexion, ni l'inscription, ni la déconnexion. Sinon, null (-> l'accueil).
     *
     * Jamais une URL complète ni "//..." : la regex n'autorise que des lettres
     * minuscules, chiffres, "/" et "-", donc ni ":" (http:), ni "." (exemple.com).
     */
    private function retourValide(?string $retour): ?string
    {
        if ($retour === null || preg_match('#^[a-z0-9/-]+(&id=[0-9]+)?$#', $retour) !== 1) {
            return null;
        }

        $route = explode('&', $retour, 2)[0];

        if (!routeExiste($route) || in_array($route, ['connexion', 'inscription', 'deconnexion'], true)) {
            return null;
        }

        return $retour;
    }
}
