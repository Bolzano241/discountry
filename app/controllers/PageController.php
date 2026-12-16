<?php
/** Pages "CGU" et "Mentions légales" (Patricia). */
class PageController extends Controller
{
    /** Polices du thème verre (les mêmes que les pages Connexion, Inscription et Villes). */
    private const POLICES = 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap';

    public function cgu(): void
    {
        $this->afficher('pages/cgu', titre: "Conditions générales d'utilisation", css: 'cgu', theme: 'verre', polices: self::POLICES);
    }

    public function mentionsLegales(): void
    {
        $this->afficher('pages/mentions_legales', titre: 'Mentions légales', css: 'mentions_legales', theme: 'verre', polices: self::POLICES);
    }
}

