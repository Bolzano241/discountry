<?php
/**
 * RÈGLES du formulaire « modifier une page » (CGU, mentions légales). Même principe que FaqRequest.
 */
class PageRequest extends Request
{
    protected function regles(): void
    {
        $this->obligatoire('titre', 'Le titre est obligatoire.');
        $this->longueurMax('titre', 150);   // colonne VARCHAR(150)

        $this->obligatoire('contenu', 'Le texte est obligatoire.');
        // La colonne est un TEXT (65 535 octets) : 20 000 caractères restent sous la limite, accents compris.
        $this->longueurMax('contenu', 20000, '20 000 caractères maximum.');

        // Au moins une rubrique, sinon la page publique serait vide.
        if (!preg_match('/^##\s+\S/mu', $this->get('contenu'))) {
            $this->ajouterErreur('contenu', 'Le texte doit contenir au moins une rubrique, qui commence par « ## ».');
        }
    }
}
