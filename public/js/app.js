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