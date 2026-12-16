// Fichier JavaScript réservé pour plus tard.
// Pour l'instant, le site fonctionne sans JavaScript (l'accordéon FAQ utilise
// <details>/<summary>, natif au navigateur). Ajoutez ici le JS de votre page,
// avec addEventListener plutôt que des attributs onclick/onsubmit dans le HTML.
/* ==========================================================================
   AJOUT À LA FIN DE public/js/app.js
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
