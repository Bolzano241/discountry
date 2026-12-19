<?php
/**
 * MODÈLE de la table `page` (id_page, code, titre, contenu, date_maj).
 * Deux pages y sont rangées : 'cgu' et 'mentions_legales'. Même structure que FaqModel.
 *
 * Tant que l'admin n'a rien écrit (contenu vide ou « À rédiger. » comme dans sql/discountry.sql),
 * on affiche le TEXTE DE DÉPART : app/contenus/<code>.txt. Le site n'est donc jamais vide.
 */
class PageModel
{
    /** Les pages que l'admin peut modifier. */
    public const CODES = ['cgu', 'mentions_legales'];

    private const TITRES_PAR_DEFAUT = [
        'cgu'              => "Conditions générales d'utilisation",
        'mentions_legales' => 'Mentions légales',
    ];

    /** La ligne de la table, ou null si elle n'existe pas. */
    public function trouver(string $code): ?array
    {
        $requete = db()->prepare('SELECT id_page, code, titre, contenu, date_maj FROM page WHERE code = :code');
        $requete->execute(['code' => $code]);

        return $requete->fetch() ?: null;
    }

    /**
     * Ce qu'il faut afficher (et pré-remplir dans le formulaire de l'admin) :
     * ['titre', 'contenu', 'date_maj' (null = texte de départ), 'personnalise' (true = écrit par l'admin)].
     */
    public function contenuEffectif(string $code): array
    {
        $page = $this->trouver($code);
        $contenu = $page === null ? '' : trim((string) $page['contenu']);
        $titre = ($page !== null && trim((string) $page['titre']) !== '') ? $page['titre'] : self::TITRES_PAR_DEFAUT[$code];

        if ($contenu === '' || $contenu === 'À rédiger.') {
            return [
                'titre'        => $titre,
                'contenu'      => $this->texteDeDepart($code),
                'date_maj'     => null,
                'personnalise' => false,
            ];
        }

        return [
            'titre'        => $titre,
            'contenu'      => $page['contenu'],
            'date_maj'     => $page['date_maj'],
            'personnalise' => true,
        ];
    }

    /** Enregistre le titre et le texte (crée la ligne si elle n'existe pas encore). */
    public function enregistrer(string $code, string $titre, string $contenu): void
    {
        $contenu = str_replace(["\r\n", "\r"], "\n", $contenu); // un seul type de saut de ligne

        if ($this->trouver($code) === null) {
            $requete = db()->prepare('INSERT INTO page (code, titre, contenu) VALUES (:code, :titre, :contenu)');
        } else {
            // date_maj se met à jour toute seule (ON UPDATE CURRENT_TIMESTAMP dans la table)
            $requete = db()->prepare('UPDATE page SET titre = :titre, contenu = :contenu WHERE code = :code');
        }

        $requete->execute(['code' => $code, 'titre' => $titre, 'contenu' => $contenu]);
    }

    /** Le texte d'origine, versionné avec le code (app/contenus/). */
    public function texteDeDepart(string $code): string
    {
        if (!in_array($code, self::CODES, true)) {
            return '';
        }

        return (string) @file_get_contents(__DIR__ . '/../contenus/' . $code . '.txt');
    }
}
