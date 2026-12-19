<?php
/**
 * FORMAT DE TEXTE des pages éditables (CGU, mentions légales).
 *
 * L'admin écrit un texte simple, SANS HTML, dans un formulaire. Cette classe le
 * transforme en HTML. Comme tout ce que l'admin écrit passe par e() (échappement), il
 * est impossible d'injecter une balise ou un script dans une page publique.
 *
 * Le format (expliqué aussi à l'admin sous le formulaire) :
 *
 *   ## Titre d'une rubrique {#identifiant}     une rubrique (l'identifiant est facultatif)
 *   ### Sous-titre {#identifiant}              un sous-titre dans la rubrique
 *   Un paragraphe de texte.                    lignes collées = un paragraphe ; ligne vide = nouveau
 *   - un point de liste                        une liste
 *   | Titre A | Titre B |                      un tableau (la 1re ligne est l'en-tête)
 *   | case 1  | case 2  |
 *   Libellé :: valeur                          une ligne « libellé / valeur » (mentions légales)
 *   **gras**   [texte du lien](?route=faq)     dans le texte courant
 *
 * Liens autorisés : ?route=… (une page du site), #… (une rubrique), https://… et mailto:….
 * Tout autre lien (ex. javascript:) est ignoré : seul le texte s'affiche.
 */
class FormatTexte
{
    /**
     * Découpe le texte en rubriques.
     *
     * @return array<int, array{titre: string, id: string, blocs: array}>
     */
    public static function analyser(string $texte): array
    {
        $sections = [];
        $bloc = null;       // le bloc en cours (paragraphe, liste, tableau…)
        $idsPris = [];

        $fermer = function () use (&$sections, &$bloc): void {
            if ($bloc !== null && $sections !== []) {
                $sections[array_key_last($sections)]['blocs'][] = $bloc;
            }
            $bloc = null;
        };

        foreach (preg_split('/\R/u', $texte) as $ligne) {
            $ligne = trim($ligne);

            if ($ligne === '') {
                $fermer();
                continue;
            }

            if (preg_match('/^##\s+(.+)$/u', $ligne, $m)) {
                $fermer();
                [$titre, $id] = self::titreEtId($m[1]);
                $id = self::idUnique($id !== '' ? $id : self::identifiant($titre), $idsPris);
                $sections[] = ['titre' => $titre, 'id' => $id, 'blocs' => []];
                continue;
            }

            if ($sections === []) {
                continue; // texte écrit avant la première rubrique : ignoré
            }

            if (preg_match('/^###\s+(.+)$/u', $ligne, $m)) {
                $fermer();
                [$titre, $id] = self::titreEtId($m[1]);
                $id = $id !== '' ? self::idUnique($id, $idsPris) : '';
                $bloc = ['type' => 'h3', 'texte' => $titre, 'id' => $id];
                $fermer();
            } elseif (preg_match('/^[-*]\s+(.+)$/u', $ligne, $m)) {
                if (($bloc['type'] ?? '') !== 'ul') {
                    $fermer();
                    $bloc = ['type' => 'ul', 'items' => []];
                }
                $bloc['items'][] = $m[1];
            } elseif ($ligne[0] === '|') {
                if (($bloc['type'] ?? '') !== 'table') {
                    $fermer();
                    $bloc = ['type' => 'table', 'lignes' => []];
                }
                $cases = array_map('trim', explode('|', trim($ligne, '| ')));
                $bloc['lignes'][] = $cases;
            } elseif (str_contains($ligne, ' :: ')) {
                if (($bloc['type'] ?? '') !== 'dl') {
                    $fermer();
                    $bloc = ['type' => 'dl', 'lignes' => []];
                }
                [$libelle, $valeur] = array_map('trim', explode(' :: ', $ligne, 2));
                $bloc['lignes'][] = ['libelle' => $libelle, 'valeurs' => [$valeur]];
            } elseif (($bloc['type'] ?? '') === 'dl') {
                // ligne sans « :: » : suite de la valeur précédente (ex. l'adresse de l'hébergeur)
                $bloc['lignes'][array_key_last($bloc['lignes'])]['valeurs'][] = $ligne;
            } elseif (($bloc['type'] ?? '') === 'p') {
                $bloc['texte'] .= ' ' . $ligne;
            } else {
                $fermer();
                $bloc = ['type' => 'p', 'texte' => $ligne];
            }
        }

        $fermer();

        return $sections;
    }

    /** Le HTML d'une liste de blocs (paragraphes, listes, tableaux…). */
    public static function blocs(array $blocs): string
    {
        $html = '';

        foreach ($blocs as $bloc) {
            switch ($bloc['type']) {
                case 'p':
                    $html .= '<p>' . self::ligne($bloc['texte']) . "</p>\n";
                    break;

                case 'h3':
                    $id = $bloc['id'] !== '' ? ' id="' . e($bloc['id']) . '"' : '';
                    $html .= '<h3' . $id . '>' . self::ligne($bloc['texte']) . "</h3>\n";
                    break;

                case 'ul':
                    $html .= "<ul>\n";
                    foreach ($bloc['items'] as $item) {
                        $html .= '<li>' . self::ligne($item) . "</li>\n";
                    }
                    $html .= "</ul>\n";
                    break;

                case 'table':
                    $html .= "<table>\n";
                    foreach ($bloc['lignes'] as $numero => $cases) {
                        if ($numero === 0) {
                            $html .= "<thead><tr>";
                            foreach ($cases as $case) {
                                $html .= '<th scope="col">' . self::ligne($case) . '</th>';
                            }
                            $html .= "</tr></thead>\n<tbody>\n";
                            continue;
                        }
                        $html .= '<tr>';
                        foreach ($cases as $case) {
                            $html .= '<td>' . self::ligne($case) . '</td>';
                        }
                        $html .= "</tr>\n";
                    }
                    $html .= "</tbody>\n</table>\n";
                    break;

                case 'dl':
                    $html .= "<dl class=\"registre\">\n";
                    foreach ($bloc['lignes'] as $ligne) {
                        $valeur = '';
                        foreach ($ligne['valeurs'] as $position => $texteValeur) {
                            // un saut de ligne entre deux lignes, sauf après le logo (qui fait déjà une ligne)
                            if ($position > 0 && !str_starts_with($ligne['valeurs'][$position - 1], '{logo}')) {
                                $valeur .= "<br>\n";
                            }
                            $valeur .= self::ligne($texteValeur);
                        }
                        $html .= '<div><dt>' . self::ligne($ligne['libelle']) . '</dt><dd>' . $valeur . "</dd></div>\n";
                    }
                    $html .= "</dl>\n";
                    break;
            }
        }

        return $html;
    }

    /**
     * Le texte courant d'une ligne : échappé, puis **gras**, [liens](adresse) et {logo}.
     * L'échappement vient EN PREMIER : tout ce qui est écrit reste du texte, jamais du HTML.
     */
    public static function ligne(string $texte): string
    {
        $html = e($texte);

        // {logo} en début de ligne : le logo 404 Studios, aligné avec le texte qui suit
        if (str_starts_with($html, '{logo}')) {
            $logo = @file_get_contents(__DIR__ . '/views/pages/logo_404_studios.svg') ?: '';
            $html = '<span class="nom-editeur">' . $logo . ' ' . self::ligne(substr($texte, 6)) . '</span>';

            return $html;
        }

        $html = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $html);

        return preg_replace_callback(
            '/\[([^\]]+)\]\(([^)\s]+)\)/u',
            function (array $m): string {
                $adresse = $m[2]; // déjà échappée par e() : impossible de sortir de l'attribut href

                if (str_starts_with($adresse, 'https://')) {
                    return '<a href="' . $adresse . '" target="_blank" rel="noopener">' . $m[1] . '</a>';
                }

                if (str_starts_with($adresse, '?route=') || str_starts_with($adresse, '#') || str_starts_with($adresse, 'mailto:')) {
                    return '<a href="' . $adresse . '">' . $m[1] . '</a>';
                }

                return $m[1]; // lien non autorisé : on garde seulement le texte
            },
            $html
        );
    }

    /** "17 décembre 2026" à partir d'une date de la base ; null si pas de date. */
    public static function dateFrancaise(?string $dateHeure): ?string
    {
        if ($dateHeure === null || $dateHeure === '') {
            return null;
        }

        $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août',
                 'septembre', 'octobre', 'novembre', 'décembre'];

        try {
            $date = new DateTime($dateHeure);
        } catch (Exception) {
            return null;
        }

        return (int) $date->format('j') . ' ' . $mois[(int) $date->format('n') - 1] . ' ' . $date->format('Y');
    }

    // -----------------------------------------------------------------------

    /** "Titre {#id}" -> ['Titre', 'id'] ; sans {#id} -> ['Titre', '']. */
    private static function titreEtId(string $texte): array
    {
        if (preg_match('/^(.*?)\s*\{#([a-z0-9-]+)\}\s*$/u', $texte, $m)) {
            return [trim($m[1]), $m[2]];
        }

        return [trim($texte), ''];
    }

    /** "Données personnelles" -> "donnees-personnelles". */
    private static function identifiant(string $titre): string
    {
        $titre = mb_strtolower($titre);
        $titre = strtr($titre, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'œ' => 'oe', 'æ' => 'ae',
        ]);
        $titre = trim(preg_replace('/[^a-z0-9]+/', '-', $titre), '-');

        return $titre !== '' ? $titre : 'rubrique';
    }

    /** Deux rubriques ne doivent jamais avoir le même identifiant : on ajoute -2, -3… */
    private static function idUnique(string $id, array &$pris): string
    {
        $candidat = $id;
        $n = 2;

        while (isset($pris[$candidat])) {
            $candidat = $id . '-' . $n++;
        }

        $pris[$candidat] = true;

        return $candidat;
    }
}
