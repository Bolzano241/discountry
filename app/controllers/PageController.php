<?php
/**
 * Pages « CGU » et « Mentions légales » (Patricia), et leur édition par l'admin.
 *
 * Le texte des deux pages vient de la table `page` (voir PageModel). L'admin le modifie
 * depuis le backoffice, dans le format simple décrit dans app/FormatTexte.php.
 */
class PageController extends Controller
{
    /** Polices du thème verre (les mêmes que les pages Connexion, Inscription et Villes). */
    private const POLICES = 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap';

    // =======================================================================
    //  Partie publique
    // =======================================================================

    public function cgu(): void
    {
        $page = (new PageModel())->contenuEffectif('cgu');

        $this->afficher('pages/cgu', [
            'sections'       => FormatTexte::analyser($page['contenu']),
            'dateMiseAJour'  => FormatTexte::dateFrancaise($page['date_maj']),
            'titrePage'      => $page['titre'],
        ], titre: $page['titre'], css: 'cgu', theme: 'verre', polices: self::POLICES);
    }

    public function mentionsLegales(): void
    {
        $page = (new PageModel())->contenuEffectif('mentions_legales');

        $this->afficher('pages/mentions_legales', [
            'sections'       => FormatTexte::analyser($page['contenu']),
            'dateMiseAJour'  => FormatTexte::dateFrancaise($page['date_maj']),
            'titrePage'      => $page['titre'],
        ], titre: $page['titre'], css: 'mentions_legales', theme: 'verre', polices: self::POLICES);
    }


    // =======================================================================
    //  Backoffice (réservé aux admins)
    // =======================================================================

    public function adminListe(): void
    {
        $this->exigerRole('admin');

        $modele = new PageModel();
        $pages = [];

        foreach (PageModel::CODES as $code) {
            $page = $modele->contenuEffectif($code);
            $page['code'] = $code;
            $page['date'] = FormatTexte::dateFrancaise($page['date_maj']);
            $page['route_publique'] = $code === 'cgu' ? 'cgu' : 'mentions-legales';
            $pages[] = $page;
        }

        $this->afficher('pages/admin_liste', ['pages' => $pages], titre: 'Pages - Backoffice', css: 'admin');
    }

    public function adminModifier(): void
    {
        $this->exigerRole('admin');

        $code = (string) ($_GET['code'] ?? '');

        if (!in_array($code, PageModel::CODES, true)) {
            afficherErreur(404);
        }

        $modele = new PageModel();
        $page = $modele->contenuEffectif($code);
        $request = new PageRequest();

        if ($request->valide()) {
            $modele->enregistrer($code, $request->get('titre'), $request->get('contenu'));
            $this->rediriger('admin/pages', 'Page enregistrée.');
        }

        $this->afficher('pages/admin_formulaire', [
            'code'    => $code,
            'request' => $request,
            'page'    => $page, // valeurs de départ = celles en base (ou le texte de départ)
        ], titre: 'Modifier : ' . $page['titre'], css: 'admin');
    }
}
