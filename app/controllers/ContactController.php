<?php
/** Page "Contact" (Patricia). Contenu dans app/views/contact/index.php. */
class ContactController extends Controller
{
    /** Polices du thème verre (les mêmes que les pages Connexion, Inscription et Villes). */
    private const POLICES = 'https://fonts.googleapis.com/css2?family=Rubik:wght@500&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap';

    public function index(): void
    {
        $this->afficher('contact/index', titre: 'Contact', css: 'contact', theme: 'verre', polices: self::POLICES);
    }
}
