/**
 * Diaporama : les photos du héro se remplacent en fondu toutes les 6 secondes.
 * Les flèches changent de photo.
 * Les points montrent quelle photo est affichée ; un clic sur un point affiche sa photo.
 * Le défilement s'arrête quand la souris ou le clavier est dans le héro.
 * Reçoit l'élément HTML qui porte data-js-component="Diaporama".
 */
export class Diaporama { // « export » permet à classMapping.js d'importer cette classe.
    constructor(element) { // S'exécute une fois, quand main.js trouve le héro dans la page.
        this.element = element; // Le héro (la <section>), reçu de main.js.
        this.diapositives = element.querySelectorAll('.accueil-hero__diapositive'); // Toutes les photos (les <li>).
        this.points = element.querySelectorAll('.dot'); // Tous les points (les <button class="dot">).
        this.flechePrecedente = element.querySelector('.accueil-hero__fleche--precedente'); // La flèche gauche.
        this.flecheSuivante = element.querySelector('.accueil-hero__fleche--suivante'); // La flèche droite.

        this.indexActif = 0; // Numéro de la photo affichée (0 = la première).
        this.delai = 6000; // Temps d'affichage d'une photo : 6000 millisecondes = 6 secondes.
        this.minuterie = null; // La minuterie du défilement ; null = arrêtée.
        this.defilementPermis = !window.matchMedia('(prefers-reduced-motion: reduce)').matches; // false si l'ordinateur demande moins d'animations : pas de défilement automatique.

        this.init(); // Branche tous les comportements.
    }

    /**
     * Initialise les comportements
     */
    init() {
        if (this.diapositives.length < 2) return; // Moins de 2 photos : rien à faire défiler, on s'arrête là.

        this.flechePrecedente.addEventListener('click', () => this.precedente()); // Clic sur la flèche gauche : affiche la photo précédente.
        this.flecheSuivante.addEventListener('click', () => this.suivante()); // Clic sur la flèche droite : affiche la photo suivante.
        this.points.forEach((point, index) => point.addEventListener('click', () => this.afficher(index))); // Clic sur un point : affiche sa photo.

        this.element.addEventListener('mouseenter', () => this.arreter()); // La souris entre dans le héro : on arrête.
        this.element.addEventListener('mouseleave', () => this.demarrer()); // La souris sort du héro : on relance.
        this.element.addEventListener('focusin', () => this.arreter()); // Le clavier (Tab) entre dans le héro : on arrête.
        this.element.addEventListener('focusout', () => this.demarrer()); // Le clavier sort du héro : on relance.

        this.demarrer(); // Lance le défilement automatique.
    }

    /**
     * Affiche la photo demandée et met son point en évidence
     */
    afficher(index) {
        this.diapositives[this.indexActif].classList.remove('est-active'); // Cache la photo actuelle (le Sass la rend transparente).
        this.points[this.indexActif].classList.remove('est-active'); // Rend pâle le point de la photo actuelle.

        this.indexActif = index; // Retient le numéro de la nouvelle photo.

        this.diapositives[this.indexActif].classList.add('est-active'); // Montre la nouvelle photo (fondu fait par le Sass).
        this.points[this.indexActif].classList.add('est-active'); // Rend blanc plein le point de la nouvelle photo.
    }

    /**
     * Passe à la photo suivante ; après la dernière, revient à la première
     */
    suivante() {
        let prochainIndex = this.indexActif + 1; // Numéro de la photo suivante : celui de la photo actuelle, plus 1.

        if (prochainIndex === this.diapositives.length) { // Vérifie si ce numéro dépasse la dernière photo (avec 5 photos, les numéros vont de 0 à 4).
            prochainIndex = 0; // Dans ce cas, revient à la première photo.
        }

        this.afficher(prochainIndex); // Affiche cette photo.
    }

    /**
     * Revient à la photo précédente ; avant la première, va à la dernière
     */
    precedente() {
        let indexPrecedent = this.indexActif - 1; // Numéro de la photo précédente : celui de la photo actuelle, moins 1.

        if (indexPrecedent === -1) { // Vérifie si on était sur la première photo (0 - 1 donne -1, un numéro qui n'existe pas).
            indexPrecedent = this.diapositives.length - 1; // Dans ce cas, va à la dernière photo (avec 5 photos, le numéro 4).
        }

        this.afficher(indexPrecedent); // Affiche cette photo.
    }

    /**
     * Lance le défilement automatique
     */
    demarrer() {
        if (!this.defilementPermis || this.minuterie) return; // Défilement non permis, ou déjà lancé : on ne fait rien.
        this.minuterie = setInterval(() => this.suivante(), this.delai); // Appelle suivante() toutes les 6 secondes.
    }

    /**
     * Arrête le défilement automatique
     */
    arreter() {
        clearInterval(this.minuterie); // Annule la minuterie.
        this.minuterie = null; // Note qu'elle est arrêtée.
    }
}
