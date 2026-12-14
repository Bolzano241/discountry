// Pages de connexion et d'inscription : afficher/masquer le mot de passe (un
// bouton par champ), et indiquer un envoi en cours sur le bouton. Rien
// d'autre : le formulaire s'envoie réellement au serveur, la vérification se
// fait côté PHP.

document.querySelectorAll('.cx-oeil').forEach((boutonOeil) => {
    const idChamp = boutonOeil.getAttribute('aria-controls');
    const champMotDePasse = idChamp ? document.getElementById(idChamp) : null;

    if (!champMotDePasse) {
        return;
    }

    boutonOeil.addEventListener('click', () => {
        const visible = boutonOeil.getAttribute('aria-pressed') !== 'true';
        boutonOeil.setAttribute('aria-pressed', String(visible));
        champMotDePasse.type = visible ? 'text' : 'password';
        boutonOeil.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
    });
});

const formulaireCompte = document.querySelector('.page-compte form');
const boutonCompte = document.querySelector('.page-compte .cx-bouton');

if (formulaireCompte && boutonCompte) {
    // "Connexion…" sur la page de connexion, "Création…" sur l'inscription.
    const texteEnvoi = document.querySelector('.cx-form-inscription') ? 'Création…' : 'Connexion…';

    formulaireCompte.addEventListener('submit', () => {
        boutonCompte.setAttribute('aria-busy', 'true');
        boutonCompte.disabled = true;

        const libelle = boutonCompte.querySelector('.cx-lib');
        if (libelle) {
            libelle.textContent = texteEnvoi;
        }

        // Pas de preventDefault() : le formulaire s'envoie réellement au serveur.
    });
}
