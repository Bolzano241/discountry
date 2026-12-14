// Page de connexion : afficher/masquer le mot de passe, et indiquer un envoi
// en cours sur le bouton. Rien d'autre : le formulaire s'envoie réellement au
// serveur, la vérification se fait côté PHP.

const boutonOeil = document.querySelector('.cx-oeil');
const champMotDePasse = document.getElementById('mdp');

if (boutonOeil && champMotDePasse) {
    boutonOeil.addEventListener('click', () => {
        const visible = boutonOeil.getAttribute('aria-pressed') !== 'true';
        boutonOeil.setAttribute('aria-pressed', String(visible));
        champMotDePasse.type = visible ? 'text' : 'password';
        boutonOeil.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
    });
}

const formulaireConnexion = document.querySelector('.page-connexion form');
const boutonConnexion = document.querySelector('.page-connexion .cx-bouton');

if (formulaireConnexion && boutonConnexion) {
    formulaireConnexion.addEventListener('submit', () => {
        boutonConnexion.setAttribute('aria-busy', 'true');
        boutonConnexion.disabled = true;

        const libelle = boutonConnexion.querySelector('.cx-lib');
        if (libelle) {
            libelle.textContent = 'Connexion…';
        }

        // Pas de preventDefault() : le formulaire s'envoie réellement au serveur.
    });
}
