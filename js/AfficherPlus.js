/**
 * Afficher plus : replie le mandat d'une carte de comité sur 3 lignes.
 * Le bouton n'apparaît que si le texte dépasse. Sans JavaScript, tout reste visible.
 */
export class AfficherPlus {
    constructor(element) {
        this.mandat = element.querySelector('.carte-comite__mandat');
        this.liste = element.querySelector('.carte-comite__points');
        this.bouton = element.querySelector('.carte-comite__bouton');
        this.libelle = element.querySelector('.carte-comite__libelle');

        this.init();
    }

    init() {
        this.mandat.classList.add('est-replie');

        // Le texte tient déjà dans les 3 lignes : pas besoin du bouton.
        if (this.liste.scrollHeight <= this.liste.clientHeight) {
            this.mandat.classList.remove('est-replie');
            return;
        }

        this.bouton.hidden = false;
        this.bouton.setAttribute('aria-expanded', 'false');
        this.bouton.addEventListener('click', () => this.basculer());
    }

    basculer() {
        const estReplie = this.mandat.classList.toggle('est-replie');

        this.bouton.setAttribute('aria-expanded', !estReplie);
        if (estReplie) {
            this.libelle.textContent = 'Afficher plus';
        } else {
            this.libelle.textContent = 'Afficher moins';
        }
    }
}
