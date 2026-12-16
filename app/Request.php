<?php
/**
 * CLASSE MÈRE DE TOUTES LES REQUESTS (une Request = un formulaire).
 *
 * Même idée que les "Form Requests" de Laravel : chaque formulaire a sa propre classe,
 * qui DÉCLARE ses règles, une par ligne. Exemple : app/requests/FaqRequest.php.
 *
 * Dès qu'on écrit "new FaqRequest()" dans un contrôleur, cette classe :
 *   1. regarde si le formulaire a été envoyé (requête POST) ;
 *   2. si oui, vérifie le jeton CSRF (automatique : impossible de l'oublier) ;
 *   3. nettoie les champs (espaces en trop au début et à la fin) ;
 *   4. applique les règles de la Request et retient les erreurs, champ par champ.
 *
 * Ensuite :
 *   - le contrôleur demande  : $request->valide()  puis  $request->donnees() ;
 *   - la vue demande          : $request->ancien('question')  et  $request->erreur('question').
 */
abstract class Request
{
    private bool $envoyee;

    /** @var array<string, mixed> Les champs reçus, nettoyés. */
    private array $donnees = [];

    /** @var array<string, string> Un message d'erreur par champ en défaut. */
    private array $erreurs = [];

    /**
     * Champs qui ne doivent JAMAIS passer par trim() : un mot de passe fait partie des
     * espaces qu'il contient, les lui retirer reviendrait à en vérifier un autre.
     * À remplir dans la Request concernée : protected array $champsBruts = ['mot_de_passe'];
     *
     * @var string[]
     */
    protected array $champsBruts = [];

    public function __construct()
    {
        $this->envoyee = ($_SERVER['REQUEST_METHOD'] === 'POST');

        if (!$this->envoyee) {
            return; // simple affichage du formulaire : rien à vérifier
        }

        if (!jetonCsrfValide()) {
            // Avant, une page 403 brute pour TOUS les formulaires (verifierCsrf()).
            // Pour la connexion et l'inscription, jetonInvalide() est redéfinie pour
            // réafficher le formulaire avec une alerte plutôt que de bloquer la page :
            // cette erreur sur 'formulaire' (un champ qui n'existe pas dans le HTML)
            // suffit à elle seule à faire échouer valide(), quoi qu'il arrive.
            $this->ajouterErreur('formulaire', 'La page a expiré, réessayez.');
            $this->jetonInvalide();
            return;
        }

        foreach ($_POST as $champ => $valeur) {
            if ($champ === 'jeton_csrf') {
                continue; // le jeton a servi, il ne fait pas partie des données
            }

            if (!is_string($valeur)) {
                // Des cases à cocher multiples (name="etiquettes[]") arrivent en tableau :
                // gardées telles quelles (voir aussi get(), qui les lit comme vides).
                $this->donnees[$champ] = $valeur;
                continue;
            }

            // trim() retire les espaces au début et à la fin, SAUF pour les champs
            // bruts (ex. mot_de_passe) déclarés dans $champsBruts.
            $this->donnees[$champ] = in_array($champ, $this->champsBruts, true) ? $valeur : trim($valeur);
        }

        $this->regles();
    }

    /**
     * Jeton CSRF absent ou faux : par défaut, page 403 (comportement historique, pour
     * tous les formulaires qui ne redéfinissent pas cette méthode). ConnexionRequest et
     * InscriptionRequest la redéfinissent pour ne RIEN faire de plus : l'erreur ajoutée
     * sur 'formulaire' juste avant suffit, le formulaire est simplement réaffiché.
     */
    protected function jetonInvalide(): void
    {
        afficherErreur(403);
    }

    /**
     * À écrire dans chaque Request : la liste des règles, une par ligne.
     * Exemple :
     *   $this->obligatoire('question', 'La question est obligatoire.');
     *   $this->longueurMax('question', 255);
     */
    abstract protected function regles(): void;


    // -----------------------------------------------------------------------
    //  Pour le CONTRÔLEUR
    // -----------------------------------------------------------------------

    /** Le formulaire a-t-il été envoyé ? (false = on vient juste d'arriver sur la page) */
    public function estEnvoyee(): bool
    {
        return $this->envoyee;
    }

    /** Envoyé ET sans aucune erreur. */
    public function valide(): bool
    {
        return $this->envoyee && $this->erreurs === [];
    }

    /**
     * Tous les champs reçus, nettoyés. À n'utiliser qu'après valide().
     *
     * Le contrôleur ne doit JAMAIS passer ce tableau directement à un INSERT/UPDATE :
     * un visiteur peut envoyer n'importe quel champ en plus (ex. id_role=4, actif=0).
     * Il lit toujours chaque champ attendu un par un : $request->get('pseudo'), etc.
     */
    public function donnees(): array
    {
        return $this->donnees;
    }

    /**
     * Un seul champ, sous forme de texte ('' s'il est absent).
     * Si le champ a été envoyé sous forme de tableau (ex. email[]=x), is_string() est
     * faux : il est donc lu comme vide, jamais comme un tableau.
     */
    public function get(string $champ): string
    {
        $valeur = $this->donnees[$champ] ?? '';

        return is_string($valeur) ? $valeur : '';
    }

    /**
     * Un e-mail nettoyé et normalisé : espaces retirés, tout en minuscules. À utiliser
     * pour chercher ou enregistrer un e-mail en base, pour que "Nom@Exemple.fr" et
     * "nom@exemple.fr" soient reconnus comme la même adresse.
     */
    public function emailNormalise(string $champ): string
    {
        return mb_strtolower(trim($this->get($champ)));
    }


    // -----------------------------------------------------------------------
    //  Pour la VUE
    // -----------------------------------------------------------------------

    /**
     * La valeur à remettre dans un champ du formulaire :
     *   - formulaire déjà envoyé  -> ce que le visiteur a tapé (il ne perd rien en cas d'erreur) ;
     *   - premier affichage       -> la valeur par défaut (vide pour un ajout,
     *                                la valeur en base pour une modification).
     *
     *   value="<?= e($request->ancien('question', $faq['question'])) ?>"
     */
    public function ancien(string $champ, string|int|null $parDefaut = ''): string
    {
        return $this->envoyee ? $this->get($champ) : (string) $parDefaut;
    }

    /** Le message d'erreur d'un champ, ou null s'il est correct. */
    public function erreur(string $champ): ?string
    {
        return $this->erreurs[$champ] ?? null;
    }


    // -----------------------------------------------------------------------
    //  Les RÈGLES disponibles (à utiliser dans regles())
    // -----------------------------------------------------------------------
    //  Fonctionnement commun :
    //   - un champ ne garde que sa PREMIÈRE erreur (la plus utile à l'utilisateur) ;
    //   - sauf obligatoire(), une règle ne dit rien sur un champ vide : un champ
    //     facultatif peut donc rester vide.

    protected function obligatoire(string $champ, string $message = 'Ce champ est obligatoire.'): void
    {
        if ($this->get($champ) === '') {
            $this->ajouterErreur($champ, $message);
        }
    }

    protected function longueurMax(string $champ, int $max, ?string $message = null): void
    {
        if (mb_strlen($this->get($champ)) > $max) {
            $this->ajouterErreur($champ, $message ?? "$max caractères maximum.");
        }
    }

    protected function longueurMin(string $champ, int $min, ?string $message = null): void
    {
        $valeur = $this->get($champ);

        if ($valeur !== '' && mb_strlen($valeur) < $min) {
            $this->ajouterErreur($champ, $message ?? "$min caractères minimum.");
        }
    }

    protected function email(string $champ, string $message = 'Adresse e-mail invalide.'): void
    {
        $valeur = $this->get($champ);

        if ($valeur !== '' && filter_var($valeur, FILTER_VALIDATE_EMAIL) === false) {
            $this->ajouterErreur($champ, $message);
        }
    }

    /** Nombre entier, avec un minimum et/ou un maximum facultatifs. */
    protected function entier(string $champ, ?int $min = null, ?int $max = null, ?string $message = null): void
    {
        $valeur = $this->get($champ);

        if ($valeur === '') {
            return;
        }

        $nombre = filter_var($valeur, FILTER_VALIDATE_INT);

        if ($nombre === false
            || ($min !== null && $nombre < $min)
            || ($max !== null && $nombre > $max)) {
            $bornes = match (true) {
                $min !== null && $max !== null => " entre $min et $max",
                $min !== null                  => " supérieur ou égal à $min",
                $max !== null                  => " inférieur ou égal à $max",
                default                        => '',
            };
            $this->ajouterErreur($champ, $message ?? "Nombre entier attendu$bornes.");
        }
    }

    /** La valeur doit faire partie d'une liste fermée (ex. ['celebre', 'pepite']). */
    protected function dansListe(string $champ, array $valeursAutorisees, string $message = 'Valeur non autorisée.'): void
    {
        $valeur = $this->get($champ);

        if ($valeur !== '' && !in_array($valeur, $valeursAutorisees, true)) {
            $this->ajouterErreur($champ, $message);
        }
    }

    /** Deux champs identiques (ex. mot de passe et confirmation). L'erreur va sur $champ. */
    protected function identique(string $champ, string $autreChamp, string $message = 'Les deux valeurs ne correspondent pas.'): void
    {
        if ($this->get($champ) !== $this->get($autreChamp)) {
            $this->ajouterErreur($champ, $message);
        }
    }

    /**
     * Comme longueurMax(), mais compte des OCTETS (strlen), pas des caractères
     * (mb_strlen). Sert pour le mot de passe : password_hash() (bcrypt) ignore tout ce
     * qui dépasse 72 octets, et un caractère accentué ou un emoji prend PLUSIEURS
     * octets — "72 caractères" pourrait donc en réalité dépasser 72 octets.
     */
    protected function octetsMax(string $champ, int $max, string $message): void
    {
        if (strlen($this->get($champ)) > $max) {
            $this->ajouterErreur($champ, $message);
        }
    }

    /**
     * La valeur doit correspondre à une expression régulière (preg_match). Un champ
     * vide n'est pas concerné : combiner avec obligatoire() si le champ est obligatoire.
     */
    protected function motif(string $champ, string $regex, string $message): void
    {
        $valeur = $this->get($champ);

        if ($valeur !== '' && preg_match($regex, $valeur) !== 1) {
            $this->ajouterErreur($champ, $message);
        }
    }

    /** Case à cocher : erreur si la valeur reçue n'est pas exactement '1'. */
    protected function coche(string $champ, string $message): void
    {
        if ($this->get($champ) !== '1') {
            $this->ajouterErreur($champ, $message);
        }
    }

    /**
     * Pour une règle particulière qui n'existe pas ci-dessus, à écrire dans regles() :
     *   if (…ma condition…) { $this->ajouterErreur('champ', 'Message.'); }
     */
    protected function ajouterErreur(string $champ, string $message): void
    {
        if (!isset($this->erreurs[$champ])) {
            $this->erreurs[$champ] = $message;
        }
    }
}
