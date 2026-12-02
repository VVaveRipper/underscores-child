/**
 * Afficher plus : la carte d'un comité montre les trois premières lignes de son mandat.
 * Le bouton « Afficher plus » déplie le reste ; « Afficher moins » le replie.
 * Sans JavaScript, tout le mandat reste visible et le bouton reste caché (attribut hidden).
 * Reçoit l'élément HTML qui porte data-js-component="AfficherPlus" (la carte).
 */
export class AfficherPlus { // « export » permet à classMapping.js d'importer cette classe.
    constructor(element) { // S'exécute une fois par carte, quand main.js la trouve dans la page.
        this.element = element; // La carte (l'<article>), reçue de main.js.
        this.mandat = element.querySelector('.carte-comite__mandat'); // Le bloc du mandat, qu'on replie.
        this.texte = element.querySelector('.carte-comite__points'); // La liste ou le paragraphe du mandat, qui porte le repli de trois lignes.
        this.bouton = element.querySelector('.carte-comite__bouton'); // Le bouton « Afficher plus ».
        this.libelle = element.querySelector('.carte-comite__libelle'); // Le texte du bouton.

        this.init(); // Branche le comportement.
    }

    /**
     * Replie le mandat et montre le bouton seulement si le texte dépasse trois lignes
     */
    init() {
        if (!this.texte || !this.bouton) return; // Pas de mandat ou pas de bouton : rien à faire.

        this.mandat.classList.add('est-replie'); // Replie le mandat (le Sass le coupe à trois lignes).

        if (this.texte.scrollHeight <= this.texte.clientHeight + 1) { // Vérifie si tout le texte tient déjà dans les trois lignes (1 px de marge pour l'arrondi).
            this.mandat.classList.remove('est-replie'); // Texte court : on le laisse déplié.
            return; // Le bouton reste caché : il ne servirait à rien.
        }

        this.bouton.hidden = false; // Montre le bouton.
        this.bouton.setAttribute('aria-expanded', 'false'); // Dit au lecteur d'écran que le mandat est replié.
        this.bouton.addEventListener('click', () => this.basculer()); // Clic (ou Entrée, ou Espace) sur le bouton : déplie ou replie.
    }

    /**
     * Déplie le mandat s'il est replié, le replie s'il est déplié
     */
    basculer() {
        const estReplie = this.mandat.classList.toggle('est-replie'); // Ajoute ou retire la classe ; renvoie true si le mandat est maintenant replié.

        this.bouton.setAttribute('aria-expanded', String(!estReplie)); // Met à jour l'état annoncé par le lecteur d'écran.
        this.libelle.textContent = estReplie ? 'Afficher plus' : 'Afficher moins'; // Change le texte du bouton selon l'état.
    }
}
