/**
 * Diaporama du héro : la photo change toutes les 6 secondes (le fondu est en CSS).
 * Les flèches changent de photo et les points montrent la photo affichée (classe est-active).
 * Pause quand la souris ou le clavier est dans le héro ; aucun défilement si prefers-reduced-motion.
 */
export class Diaporama {
    constructor(element) {
        // 1. Garder l'élément, les photos (.accueil-hero__diapositive), les points (.dot) et les deux flèches.
        // 2. État de départ : index actif 0, délai de 6000 ms, minuterie null, défilement permis sauf si prefers-reduced-motion (matchMedia).
        this.init();
    }

    init() {
        // 3. Moins de 2 photos : on s'arrête là.
        // 4. Clic sur les flèches : precedente() et suivante().
        // 5. mouseenter et focusin : arreter() ; mouseleave et focusout : demarrer().
        // 6. Lancer le défilement.
    }

    afficher(index) {
        // 7. Retirer est-active de la photo et du point actuels, changer l'index, puis ajouter est-active aux nouveaux.
    }

    suivante() {
        // 8. Index + 1 ; après la dernière photo, revenir à 0.
    }

    precedente() {
        // 9. Index - 1 ; avant la première photo, aller à la dernière.
    }

    demarrer() {
        // 10. Si le défilement n'est pas permis ou déjà lancé, ne rien faire ; sinon setInterval qui appelle suivante().
    }

    arreter() {
        // 11. clearInterval, puis remettre la minuterie à null.
    }
}