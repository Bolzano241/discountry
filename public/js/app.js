/* ==========================================================================
   Page Contact : l'aide sous la liste des motifs change avec le motif choisi
   ========================================================================== */
(function () {
    var selectMotif = document.getElementById('motif');
    var aideMotif = document.getElementById('aide-motif');

    // Sur les autres pages, il n'y a pas de #motif : on ne fait rien.
    if (!selectMotif || !aideMotif) {
        return;
    }

    var texteParDefaut = 'Précise ta demande en quelques lignes.';

    function afficherAide() {
        var option = selectMotif.options[selectMotif.selectedIndex];
        var aide = option ? option.getAttribute('data-aide') : null;
        aideMotif.textContent = aide ? aide : texteParDefaut;
    }

    selectMotif.addEventListener('change', afficherAide);
    afficherAide(); // une fois au chargement : un motif peut déjà être re-sélectionné
})();

const boutonMenu = document.querySelector('.bouton-menu');
const menuPrincipal = document.querySelector('.menu-principal');

if (boutonMenu && menuPrincipal) {
    boutonMenu.addEventListener('click', () => {
        const menuOuvert = boutonMenu.getAttribute('aria-expanded') === 'true';

        boutonMenu.setAttribute('aria-expanded', !menuOuvert);

        boutonMenu.setAttribute(
            'aria-label',
            menuOuvert ? 'Ouvrir le menu' : 'Fermer le menu'
        );

        menuPrincipal.classList.toggle('menu-ouvert');
    });
}

// Popups de messages flash (succès/erreur) : disparaissent seules après quelques
// secondes, décalées pour ne pas s'empiler pile au même instant s'il y en a plusieurs.
document.querySelectorAll('.message-flash').forEach((message, position) => {
    setTimeout(() => {
        message.classList.add('message-flash-disparait');
        message.addEventListener('transitionend', () => message.remove(), { once: true });
    }, 4000 + position * 300);
});