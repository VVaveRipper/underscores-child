/**
 * Navigation — panneau du menu (mobile et tablette), recherche (desktop) et sous-menus.
 * Reçoit l'en-tête qui porte data-js-component="Navigation".
 *
 * L'état ouvert ou fermé est écrit dans aria-expanded et dans des classes de l'en-tête :
 * le Sass (sass/_header.scss) s'en sert pour afficher ou cacher.
 */
export class Navigation {
    constructor(element) {
        this.element = element;                                                  // L'en-tête du site.
        this.boutonMenu = element.querySelector('.menu-toggle');                 // Bouton du menu (trois traits ou X).
        this.boutonRecherche = element.querySelector('.search-toggle');          // Bouton loupe.
        this.champRecherche = element.querySelector('.recherche__champ');        // Champ du formulaire de recherche.
        this.parentsSousMenu = element.querySelectorAll('.main-navigation .menu-item-has-children'); // Éléments du menu qui ont un sous-menu.
        this.intitulesBarre = element.querySelectorAll('.header-navigation-right .menu-item-has-children > a'); // Intitulés à sous-menu de la barre desktop.
        this.formatDesktop = window.matchMedia('(min-width: 1200px)');           // Vrai à partir du format desktop (même largeur que $desktop dans le Sass).
        this.dernierBouton = null;                                               // Bouton qui a ouvert le panneau ou la recherche.

        this.init();
    }

    /**
     * Initialise les comportements
     */
    init() {
        this.ajouterBoutonsSousMenus();                                                       // Ajoute une flèche à côté de chaque lien qui a un sous-menu.
        this.boutonMenu.addEventListener('click', () => this.basculerMenu());                 // Clic sur le bouton du menu : ouvre ou ferme le panneau.
        this.boutonRecherche.addEventListener('click', () => this.basculerRecherche());       // Clic sur la loupe : ouvre ou ferme la recherche.
        this.element.addEventListener('keydown', (evenement) => this.gererEchap(evenement));  // Touche Échap dans l'en-tête.
        this.element.addEventListener('focusout', (evenement) => this.gererSortie(evenement)); // Le focus quitte un élément de l'en-tête.
        document.addEventListener('click', (evenement) => this.gererClicDehors(evenement));   // Clic n'importe où dans la page.
        this.formatDesktop.addEventListener('change', () => this.toutFermer());               // Passage entre mobile et desktop : tout se referme.

        // Barre desktop : cliquer sur l'intitulé n'ouvre pas sa page ; le sous-menu s'ouvre au survol et au clavier.
        this.intitulesBarre.forEach((lien) => {
            lien.addEventListener('click', (evenement) => evenement.preventDefault());
        });
    }

    /**
     * Ajoute un bouton flèche après chaque lien qui a un sous-menu
     */
    ajouterBoutonsSousMenus() {
        this.parentsSousMenu.forEach((parent, index) => {                     // Pour chaque élément du menu qui a un sous-menu.
            const lien = parent.querySelector(':scope > a');                  // Son lien.
            const sousMenu = parent.querySelector(':scope > .sub-menu');      // Sa liste de sous-liens.

            if (!lien || !sousMenu) return;                                   // Structure inattendue : on passe à l'élément suivant.

            const bouton = document.createElement('button');                  // Crée le bouton flèche.
            sousMenu.id = `sous-menu-${index + 1}`;                           // Donne un id au sous-menu pour que le bouton puisse le désigner.
            bouton.type = 'button';                                           // Bouton simple : il n'envoie aucun formulaire.
            bouton.className = 'sous-menu-bouton';                            // Classe utilisée par le Sass.
            bouton.setAttribute('aria-controls', sousMenu.id);                // Indique quel sous-menu ce bouton ouvre.
            bouton.setAttribute('aria-expanded', 'false');                    // Le sous-menu est fermé au départ.
            bouton.setAttribute('aria-label', `Sous-menu ${lien.textContent.trim()}`); // Nom lu par le lecteur d'écran, ex. « Sous-menu Conditions de travail ».
            bouton.innerHTML = '<svg width="21" height="13" viewBox="0 0 21 13" aria-hidden="true" focusable="false"><path d="M1.5 1.5l9 9 9-9" fill="none" stroke="currentColor" stroke-width="2.5"/></svg>'; // Dessin de la flèche (décoratif).
            lien.after(bouton);                                               // Place le bouton juste après le lien.

            bouton.addEventListener('click', () => this.basculerSousMenu(bouton)); // Clic : ouvre ou ferme ce sous-menu.

            // En mobile et tablette, toucher le texte ouvre le sous-menu au lieu d'aller sur la page.
            lien.addEventListener('click', (evenement) => {
                if (this.formatDesktop.matches) return;
                evenement.preventDefault();
                this.basculerSousMenu(bouton);
            });
        });
    }

    /**
     * Ouvre ou ferme un sous-menu
     * @param {HTMLButtonElement} bouton La flèche cliquée.
     */
    basculerSousMenu(bouton) {
        const ouvrir = bouton.getAttribute('aria-expanded') === 'false'; // true si le sous-menu est fermé : il faut l'ouvrir.

        if (ouvrir && this.formatDesktop.matches) this.fermerSousMenus(); // En desktop, un seul sous-menu ouvert à la fois.
        bouton.setAttribute('aria-expanded', ouvrir);                     // Nouvel état ; le Sass affiche le sous-menu quand c'est « true ».
    }

    /**
     * Ferme tous les sous-menus
     */
    fermerSousMenus() {
        this.element.querySelectorAll('.sous-menu-bouton').forEach((bouton) => { // Pour chaque flèche.
            bouton.setAttribute('aria-expanded', 'false');                       // Marque son sous-menu comme fermé.
        });
    }

    /**
     * Ouvre ou ferme le panneau avec le bouton du menu
     */
    basculerMenu() {
        const ouvrir = this.boutonMenu.getAttribute('aria-expanded') === 'false'; // true si le panneau est fermé.
        this.changerPanneau(ouvrir, this.boutonMenu);                             // Applique le nouvel état.
    }

    /**
     * Clic sur la loupe : en desktop, ouvre la recherche seule ; en mobile et tablette, ouvre le panneau
     */
    basculerRecherche() {
        const ouvrir = this.boutonRecherche.getAttribute('aria-expanded') === 'false'; // true si la recherche est fermée.

        if (this.formatDesktop.matches) {                                   // En desktop, le menu est déjà visible dans la barre.
            this.boutonRecherche.setAttribute('aria-expanded', ouvrir);     // Nouvel état de la loupe.
            this.element.classList.toggle('recherche-ouverte', ouvrir);     // Classe lue par le Sass pour afficher le formulaire.
            this.dernierBouton = ouvrir ? this.boutonRecherche : null;      // Retient la loupe pour lui rendre le focus avec Échap.
        } else {
            this.changerPanneau(ouvrir, this.boutonRecherche);             // En mobile et tablette, le formulaire est dans le panneau.
        }

        if (ouvrir) this.champRecherche.focus();                            // Place le curseur dans le champ : on peut taper tout de suite.
    }

    /**
     * Ouvre ou ferme le panneau (mobile et tablette)
     * @param {boolean} ouvert Nouvel état du panneau.
     * @param {HTMLButtonElement|null} bouton Le bouton qui a demandé le changement.
     */
    changerPanneau(ouvert, bouton) {
        this.boutonMenu.setAttribute('aria-expanded', ouvert);      // Bouton du menu : X quand le panneau est ouvert.
        this.boutonRecherche.setAttribute('aria-expanded', ouvert); // La loupe aussi : le formulaire est dans le panneau.
        this.element.classList.toggle('menu-ouvert', ouvert);       // Classe lue par le Sass pour afficher le panneau.
        this.dernierBouton = ouvert ? bouton : null;                // Retient le bouton pour lui rendre le focus avec Échap.
    }

    /**
     * Ferme le panneau, la recherche et les sous-menus
     */
    toutFermer() {
        this.changerPanneau(false, null);                    // Ferme le panneau et remet les deux boutons à « fermé ».
        this.element.classList.remove('recherche-ouverte');  // Ferme la recherche du format desktop.
        this.fermerSousMenus();                              // Ferme les sous-menus.
    }

    /**
     * Touche Échap : ferme le sous-menu ouvert en desktop, sinon tout ce qui est ouvert
     * @param {KeyboardEvent} evenement La touche enfoncée.
     */
    gererEchap(evenement) {
        if (evenement.key !== 'Escape') return; // Seule la touche Échap nous intéresse.

        const boutonSousMenu = evenement.target.closest('.menu-item-has-children')?.querySelector(':scope > .sous-menu-bouton'); // Flèche du sous-menu où se trouve le focus, s'il y en a un.

        if (this.formatDesktop.matches && boutonSousMenu?.getAttribute('aria-expanded') === 'true') { // En desktop, le focus est dans un sous-menu ouvert.
            boutonSousMenu.setAttribute('aria-expanded', 'false');  // Ferme ce sous-menu.
            boutonSousMenu.focus();                                 // Remet le focus sur sa flèche.
            return;                                                 // Le reste de l'en-tête ne change pas.
        }

        const bouton = this.dernierBouton; // Bouton qui avait ouvert le panneau ou la recherche.
        this.toutFermer();                 // Referme tout.
        if (bouton) bouton.focus();        // Rend le focus à ce bouton : la personne garde sa place.
    }

    /**
     * Le focus part vers le reste de la page : tout se referme
     * @param {FocusEvent} evenement Le changement de focus.
     */
    gererSortie(evenement) {
        const destination = evenement.relatedTarget;                                     // Élément qui reçoit le focus.
        if (destination && !this.element.contains(destination)) this.toutFermer();      // Il est en dehors de l'en-tête : on referme.
    }

    /**
     * Clic en dehors de l'en-tête : tout se referme
     * @param {MouseEvent} evenement Le clic.
     */
    gererClicDehors(evenement) {
        if (!this.element.contains(evenement.target)) this.toutFermer(); // Le clic n'est pas dans l'en-tête : on referme.
    }
}
