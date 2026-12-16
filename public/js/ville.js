// Pages Villes (Timothy) : les diaporamas de photos.
//
// Le HTML contient deja toutes les photos, empilees les unes sur les autres.
// Une seule a la classe "vl-diapo-active" : c'est la seule visible (voir ville.css).
// Ce script ne fait que deplacer cette classe d'une photo a l'autre.
//
//   data-defilement="auto"   -> grand panneau de la ville : defile tout seul toutes les 5 s
//   data-defilement="survol" -> cartes : defile seulement quand la souris est dessus
//   Fleches (.vl-fleche)     -> partout : photo precedente / suivante, quand on veut
//
// Sans JavaScript, la premiere photo reste affichee : la page reste utilisable.

// Si l'utilisateur a demande moins d'animations dans son systeme, pas de defilement
// automatique (les fleches marchent quand meme).
const moinsDeMouvement = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.querySelectorAll('.vl-diaporama').forEach((diaporama) => {
    const photos = diaporama.querySelectorAll('.vl-diapo');
    const points = diaporama.querySelectorAll('.vl-point');

    // Une seule photo : rien a faire defiler.
    if (photos.length < 2) {
        return;
    }

    let numeroActuel = 0;
    let minuteur = null;

    // Affiche la photo numero "numero" et cache celle d'avant.
    function afficher(numero) {
        photos[numeroActuel].classList.remove('vl-diapo-active');
        points[numeroActuel]?.classList.remove('vl-point-actif');

        // Le modulo fait boucler : apres la derniere, la premiere ; avant la premiere, la derniere.
        numeroActuel = (numero + photos.length) % photos.length;

        photos[numeroActuel].classList.add('vl-diapo-active');
        points[numeroActuel]?.classList.add('vl-point-actif');
    }

    // Lance (ou relance) le defilement automatique.
    function demarrer(delai) {
        arreter();
        if (!moinsDeMouvement) {
            minuteur = setInterval(() => afficher(numeroActuel + 1), delai);
        }
    }

    function arreter() {
        clearInterval(minuteur);
    }

    // --- Les fleches -------------------------------------------------------
    diaporama.querySelectorAll('.vl-fleche').forEach((fleche) => {
        fleche.addEventListener('click', () => {
            const sens = fleche.classList.contains('vl-fleche-gauche') ? -1 : 1;
            afficher(numeroActuel + sens);

            // Sur le grand panneau, on repart pour 5 s apres un clic,
            // pour que la photo choisie ne change pas aussitot.
            if (diaporama.dataset.defilement === 'auto') {
                demarrer(5000);
            } else {
                arreter(); // sur une carte : on laisse la main a l'utilisateur
            }
        });
    });

    // --- Le defilement automatique ------------------------------------------
    if (diaporama.dataset.defilement === 'auto') {
        demarrer(5000);
    } else {
        // Carte : la souris arrive -> photo suivante tout de suite, puis toutes les 1,5 s.
        diaporama.addEventListener('mouseenter', () => {
            afficher(numeroActuel + 1);
            demarrer(1500);
        });

        // La souris part -> on arrete et on revient a la premiere photo.
        diaporama.addEventListener('mouseleave', () => {
            arreter();
            afficher(0);
        });
    }
});
