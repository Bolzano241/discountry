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
const estInscription = document.querySelector('.cx-form-inscription') !== null;

if (formulaireCompte && boutonCompte) {
    const champMotDePasse = document.getElementById('mdp');
    const champConfirmation = estInscription ? document.getElementById('confirmation') : null;
    const erreurMotDePasse = estInscription ? document.getElementById('e-mdp') : null;
    const texteErreurMotDePasse = estInscription ? document.getElementById('e-mdp-texte') : null;
    const erreurConfirmation = estInscription ? document.getElementById('e-confirmation') : null;
    const texteErreurConfirmation = estInscription ? document.getElementById('e-confirmation-texte') : null;

    if (estInscription) {
        // Aide de confort, avant même d'avoir cliqué : chaque champ affiche son message
        // dès qu'on le quitte vide (toujours repris de InscriptionRequest via
        // data-message-*, jamais inventé ici). Ça ne bloque jamais le clic : la vraie
        // vérification reste celle du serveur, revue à chaque envoi du formulaire.
        const afficheSiVide = (champ, erreur, texte) => {
            if (!champ || !erreur) {
                return;
            }

            const verifier = () => {
                const vide = champ.value === '';

                if (texte) {
                    texte.textContent = champ.dataset.messageManquant;
                }

                erreur.hidden = !vide;
                champ.setAttribute('aria-invalid', vide ? 'true' : 'false');
            };

            champ.addEventListener('input', verifier);
            champ.addEventListener('blur', verifier);
        };

        afficheSiVide(document.getElementById('prenom'), document.getElementById('e-prenom'), document.getElementById('e-prenom-texte'));
        afficheSiVide(document.getElementById('nom'), document.getElementById('e-nom'), document.getElementById('e-nom-texte'));
        afficheSiVide(document.getElementById('pseudo'), document.getElementById('e-pseudo'), document.getElementById('e-pseudo-texte'));
        afficheSiVide(document.getElementById('email'), document.getElementById('e-email'), document.getElementById('e-email-texte'));

        const afficheSiDecochee = (champ, erreur) => {
            if (!champ || !erreur) {
                return;
            }

            const verifier = () => {
                erreur.hidden = champ.checked;
                champ.setAttribute('aria-invalid', champ.checked ? 'false' : 'true');
            };

            champ.addEventListener('change', verifier);
            champ.addEventListener('blur', verifier);
        };

        afficheSiDecochee(document.getElementById('age'), document.getElementById('e-age'));
        afficheSiDecochee(document.getElementById('cgu'), document.getElementById('e-cgu'));

        // Mot de passe : trois messages possibles (manquant, trop court, pas assez
        // "fort"), donc pas un simple afficheSiVide() comme les autres champs.
        const verifierMotDePasse = () => {
            if (champMotDePasse.value === '') {
                texteErreurMotDePasse.textContent = champMotDePasse.dataset.messageManquant;
                erreurMotDePasse.hidden = false;
            } else if (champMotDePasse.validity.tooShort) {
                texteErreurMotDePasse.textContent = champMotDePasse.dataset.messageCourt;
                erreurMotDePasse.hidden = false;
            } else if (champMotDePasse.validity.patternMismatch) {
                texteErreurMotDePasse.textContent = champMotDePasse.dataset.messageFaible;
                erreurMotDePasse.hidden = false;
            } else {
                erreurMotDePasse.hidden = true;
            }

            champMotDePasse.setAttribute('aria-invalid', erreurMotDePasse.hidden ? 'false' : 'true');
        };

        champMotDePasse.addEventListener('input', verifierMotDePasse);
        champMotDePasse.addEventListener('blur', verifierMotDePasse);

        // Confirmation : "manquante" dès que le champ est vide (même logique que les
        // autres champs obligatoires). La CORRESPONDANCE avec le mot de passe n'est pas
        // vérifiée ici : c'est le serveur (Request::identique()) qui la signale après
        // l'envoi, pas une copie de cette règle en JS.
        const verifierConfirmationVide = () => {
            const vide = champConfirmation.value === '';

            texteErreurConfirmation.textContent = champConfirmation.dataset.messageManquante;
            erreurConfirmation.hidden = !vide;
            champConfirmation.setAttribute('aria-invalid', vide ? 'true' : 'false');
        };

        champConfirmation.addEventListener('input', verifierConfirmationVide);
        champConfirmation.addEventListener('blur', verifierConfirmationVide);
    }

    // Le bouton reste cliquable même si le formulaire a encore des erreurs : c'est le
    // serveur qui les renvoie (InscriptionRequest/ConnexionRequest), affichées sous
    // chaque champ comme d'habitude. Les vérifications ci-dessus ne sont qu'une aide
    // en plus, jamais un blocage.

    // "Connexion…" sur la page de connexion, "Création…" sur l'inscription.
    const texteEnvoi = estInscription ? 'Création…' : 'Connexion…';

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
