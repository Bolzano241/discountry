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