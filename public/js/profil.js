// Page "Mon profil" : bascule entre les onglets (menu de gauche) sans recharger la
// page, et bascule lecture/édition sur les onglets Infos et Mot de passe. Rien
// d'autre : les formulaires s'envoient réellement au serveur, la vérification se
// fait côté PHP (voir ProfilController).

const miseEnPage = document.querySelector('.pr-mise-en-page');

if (miseEnPage) {
    const boutonsMenu = miseEnPage.querySelectorAll('.pr-item');
    const panneaux = miseEnPage.querySelectorAll('.pr-panneau');

    const afficherOnglet = (nomOnglet) => {
        boutonsMenu.forEach((bouton) => {
            bouton.classList.toggle('pr-item-actif', bouton.dataset.onglet === nomOnglet);
        });

        panneaux.forEach((panneau) => {
            panneau.hidden = panneau.dataset.onglet !== nomOnglet;
        });
    };

    boutonsMenu.forEach((bouton) => {
        bouton.addEventListener('click', () => afficherOnglet(bouton.dataset.onglet));
    });

    // Onglet à afficher au chargement : dit par le serveur (ProfilController), pour
    // retomber sur le bon onglet après une erreur de validation, même sans JS.
    afficherOnglet(miseEnPage.dataset.ongletInitial);
}

// Infos et Mot de passe : "Modifier" bascule la lecture en formulaire d'édition sur
// place, "Annuler" revient en arrière. "Modifier" et "Annuler" partagent la même
// classe (.pr-bouton-fantome, même style) : on les distingue par data-cible/
// data-annuler, pas par la classe. Si une erreur a déjà forcé l'édition ouverte
// (voir profil.php), ces boutons permettent quand même de refermer sans recharger.
document.querySelectorAll('[data-cible]').forEach((bouton) => {
    bouton.addEventListener('click', () => {
        const panneau = bouton.closest('.pr-panneau');
        panneau.querySelector('.pr-lecture').hidden = true;
        panneau.querySelector('.pr-edition').hidden = false;
    });
});

document.querySelectorAll('[data-annuler]').forEach((bouton) => {
    bouton.addEventListener('click', () => {
        const panneau = bouton.closest('.pr-panneau');
        panneau.querySelector('.pr-edition').hidden = true;
        panneau.querySelector('.pr-lecture').hidden = false;
    });
});
