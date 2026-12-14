<?php
/* GABARIT — bas de toutes les pages. Ne pas modifier pour une seule page.
 * $theme (fourni par rendreVue) choisit le logo 404 Studios : blanc sur le footer
 * marine des pages normales, marine sur le footer transparent du thème verre. */
?>
</main>

<footer class="pied-de-page">
    <div class="conteneur pied-contenu">
        <nav class="menu-pied">
            <a href="?route=faq">FAQ</a>
            <a href="?route=cgu">CGU</a>
            <a href="?route=mentions-legales">Mentions légales</a>
            <a href="?route=contact">Contact</a>
        </nav>
        <span class="signature">
            &copy; 2026 Discountry · projet ISEP · conçu par
            <img src="img/logos/404-studios<?= $theme === 'verre' ? '' : '-blanc' ?>.svg" alt="404 Studios">
        </span>
    </div>
</footer>

<script src="js/app.js"></script>
</body>
</html>
