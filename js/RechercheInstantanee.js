/**
 * RechercheInstantanee — suggestions de recherche pendant qu'on tape.
 *
 * Se branche sur un formulaire de recherche (data-js-component="RechercheInstantanee").
 * Dès 2 lettres, demande à l'API REST de WordPress (/wp/v2/search) les pages et articles
 * qui correspondent, et affiche jusqu'à 6 suggestions sous le champ.
 * Clavier : flèches haut et bas pour parcourir, Entrée pour ouvrir la ligne choisie,
 * Échap pour fermer la liste. Sans ligne choisie, Entrée lance la recherche complète.
 *
 * Styles : sass/composants/_recherche-instantanee.scss
 */
export class RechercheInstantanee {
    /**
     * @param {HTMLFormElement} element Le formulaire de recherche.
     */
    constructor(element) {
        this.formulaire = element;                                             // Le formulaire de recherche.
        this.champ = element.querySelector('input[name="s"]');                 // Le champ où l'on tape.
        if (!this.champ) return;                                               // Pas de champ : rien à faire.

        this.nombreMaximum = 6;                                                // Nombre de suggestions affichées au plus.
        this.lettresMinimum = 2;                                               // Nombre de lettres à taper avant de chercher.
        this.delai = 250;                                                      // Attente, en millisecondes, après la dernière touche avant de chercher.
        this.minuterie = null;                                                 // Minuterie du délai, remise à zéro à chaque touche.
        this.requeteEnCours = null;                                            // Permet d'annuler une recherche devenue inutile.
        this.memoire = new Map();                                              // Résultats déjà reçus, rangés par mots cherchés.
        this.suggestions = [];                                                 // Suggestions affichées en ce moment.
        this.indexActif = -1;                                                  // Ligne choisie au clavier (-1 : aucune).
        this.typesLisibles = { page: 'Page', post: 'Article', infolettre: 'Infolettre', tribe_events: 'Événement' }; // Nom lisible de chaque type de contenu.

        this.creerListe();                                                     // Ajoute la liste et la zone d'annonce sous le champ.
        this.ecouter();                                                        // Branche les événements du clavier et de la souris.
    }

    /**
     * Crée la liste des suggestions et relie le champ à cette liste (ARIA)
     */
    creerListe() {
        const idListe = `${this.champ.id || 'recherche'}-suggestions`;          // Identifiant unique de la liste, tiré de celui du champ.

        this.liste = document.createElement('ul');                             // Liste des suggestions.
        this.liste.id = idListe;                                               // Identifiant, pour relier le champ à la liste.
        this.liste.className = 'recherche-instantanee';                        // Classe lue par le Sass.
        this.liste.setAttribute('role', 'listbox');                            // Pour le lecteur d'écran : une liste de choix.
        this.liste.setAttribute('aria-label', 'Suggestions de recherche');     // Nom de la liste, lu par le lecteur d'écran.
        this.liste.hidden = true;                                              // Cachée tant qu'il n'y a rien à montrer.

        this.annonce = document.createElement('p');                            // Zone qui annonce le nombre de suggestions.
        this.annonce.className = 'screen-reader-text';                         // Invisible à l'écran, lue par le lecteur d'écran.
        this.annonce.setAttribute('aria-live', 'polite');                      // Lue dès que son texte change, sans couper la lecture en cours.

        this.champ.insertAdjacentElement('afterend', this.liste);              // Place la liste juste sous le champ.
        this.liste.insertAdjacentElement('afterend', this.annonce);            // Place la zone d'annonce après la liste.

        this.champ.setAttribute('role', 'combobox');                           // Le champ devient une zone de saisie avec suggestions.
        this.champ.setAttribute('aria-autocomplete', 'list');                  // Les suggestions s'affichent dans une liste.
        this.champ.setAttribute('aria-controls', idListe);                     // Relie le champ à sa liste.
        this.champ.setAttribute('aria-expanded', 'false');                     // La liste est fermée au départ.
        this.champ.setAttribute('autocomplete', 'off');                        // Retire les suggestions du navigateur, qui cacheraient les nôtres.
    }

    /**
     * Branche les événements du champ et de la liste
     */
    ecouter() {
        this.champ.addEventListener('input', () => this.programmerRecherche());              // Chaque lettre tapée relance le délai d'attente.
        this.champ.addEventListener('keydown', (evenement) => this.gererClavier(evenement)); // Flèches, Entrée et Échap.
        this.champ.addEventListener('blur', () => setTimeout(() => this.fermer(), 150));    // Ferme la liste quand on quitte le champ ; le délai laisse le temps au clic.
        this.liste.addEventListener('mousedown', (evenement) => evenement.preventDefault()); // Garde le focus dans le champ pendant le clic sur une ligne.
        this.liste.addEventListener('click', (evenement) => {                                // Clic dans la liste.
            const option = evenement.target.closest('[role="option"]');                       // Ligne cliquée.
            if (option) this.ouvrir(Number(option.dataset.index));                            // Ouvre la page de cette ligne.
        });
    }

    /**
     * Attend la fin de la frappe avant de chercher
     */
    programmerRecherche() {
        clearTimeout(this.minuterie);                                          // Annule l'attente précédente.
        const mots = this.champ.value.trim();                                  // Mots tapés, sans espaces autour.
        if (mots.length < this.lettresMinimum) {                               // Pas encore assez de lettres.
            this.fermer();                                                     // Ferme la liste.
            return;                                                            // Et attend la suite.
        }
        this.minuterie = setTimeout(() => this.chercher(mots), this.delai);    // Cherche quand on arrête de taper.
    }

    /**
     * Demande les résultats à WordPress
     * @param {string} mots Mots cherchés.
     */
    async chercher(mots) {
        if (this.memoire.has(mots)) {                                          // Mots déjà cherchés.
            this.afficher(this.memoire.get(mots), mots);                       // On réutilise les résultats gardés.
            return;                                                            // Pas besoin de redemander au serveur.
        }
        if (this.requeteEnCours) this.requeteEnCours.abort();                  // Annule la recherche précédente, devenue inutile.
        this.requeteEnCours = new AbortController();                           // Nouvelle recherche, annulable.

        const adresse = new URL(this.formulaire.action);                       // Adresse de l'accueil, tirée du formulaire.
        adresse.searchParams.set('rest_route', '/wp/v2/search');               // Point d'accès de recherche de l'API REST ; rest_route marche même sans les adresses simplifiées.
        adresse.searchParams.set('search', mots);                              // Mots cherchés.
        adresse.searchParams.set('per_page', this.nombreMaximum);              // Nombre de résultats demandés.
        adresse.searchParams.set('_fields', 'id,type,title,url,subtype,origine'); // Seulement les champs utiles : réponse plus légère.

        try {
            const reponse = await fetch(adresse, { signal: this.requeteEnCours.signal }); // Envoie la demande à WordPress.
            if (!reponse.ok) throw new Error(`Erreur ${reponse.status}`);      // Erreur du serveur : on passe au bloc catch.
            const resultats = await reponse.json();                            // Liste des résultats, en JSON.
            this.memoire.set(mots, resultats);                                 // Garde les résultats pour la prochaine fois.
            if (this.champ.value.trim() === mots) this.afficher(resultats, mots); // Affiche seulement si les mots n'ont pas changé entre-temps.
        } catch (erreur) {
            if (erreur.name !== 'AbortError') this.fermer();                   // Vraie erreur (pas une annulation) : on ferme la liste ; Entrée marche toujours.
        }
    }

    /**
     * Affiche les suggestions sous le champ
     * @param {Array} resultats Résultats reçus de WordPress.
     * @param {string} mots Mots cherchés.
     */
    afficher(resultats, mots) {
        this.suggestions = resultats;                                          // Retient les suggestions affichées.
        this.indexActif = -1;                                                  // Aucune ligne choisie au départ.
        this.liste.replaceChildren();                                          // Vide la liste.

        resultats.forEach((resultat, index) => {                               // Une ligne par résultat.
            const option = this.creerLigne(index);                             // Ligne vide, avec ses attributs.
            const titre = document.createElement('span');                       // Titre de la page.
            titre.className = 'recherche-instantanee__titre';                  // Classe lue par le Sass.
            titre.textContent = this.decoder(resultat.title);                  // Titre sans entités HTML ; textContent empêche d'injecter du HTML.
            const type = document.createElement('span');                        // Type de contenu.
            type.className = 'recherche-instantanee__type';                    // Classe lue par le Sass.
            type.textContent = this.typesLisibles[resultat.subtype] || '';     // Page, Article, Infolettre… ou rien si le type est inconnu.
            option.append(titre, type);                                        // Met le titre et le type dans la ligne.
            this.liste.append(option);                                         // Ajoute la ligne à la liste.
        });

        const toutVoir = this.creerLigne(resultats.length);                    // Dernière ligne : la page de tous les résultats.
        toutVoir.classList.add('recherche-instantanee__option--tout');         // Classe lue par le Sass pour la distinguer.
        toutVoir.textContent = resultats.length ? `Voir tous les résultats pour « ${mots} »` : `Aucune suggestion : chercher « ${mots} »`; // Texte selon qu'il y a des suggestions ou non.
        this.liste.append(toutVoir);                                           // Ajoute la ligne à la fin.

        this.liste.hidden = false;                                             // Montre la liste.
        this.champ.setAttribute('aria-expanded', 'true');                      // Indique au lecteur d'écran que la liste est ouverte.
        this.champ.removeAttribute('aria-activedescendant');                   // Aucune ligne active pour l'instant.
        this.annonce.textContent = resultats.length ? `${resultats.length} suggestion${resultats.length > 1 ? 's' : ''}. Flèches haut et bas pour parcourir.` : 'Aucune suggestion.'; // Annonce le nombre de suggestions.
    }

    /**
     * Crée une ligne vide de la liste
     * @param {number} index Numéro de la ligne.
     * @returns {HTMLLIElement} La ligne.
     */
    creerLigne(index) {
        const option = document.createElement('li');                           // La ligne.
        option.id = `${this.liste.id}-${index}`;                               // Identifiant, pour aria-activedescendant.
        option.className = 'recherche-instantanee__option';                    // Classe lue par le Sass.
        option.setAttribute('role', 'option');                                 // Pour le lecteur d'écran : un choix de la liste.
        option.setAttribute('aria-selected', 'false');                         // Pas choisie au départ.
        option.dataset.index = index;                                          // Numéro de la ligne, lu au clic.
        return option;                                                         // Renvoie la ligne, prête à remplir.
    }

    /**
     * Flèches, Entrée et Échap quand la liste est ouverte
     * @param {KeyboardEvent} evenement Touche appuyée.
     */
    gererClavier(evenement) {
        if (this.liste.hidden) {                                               // Liste fermée (par exemple après Échap).
            const mots = this.champ.value.trim();                              // Mots déjà tapés.
            if (evenement.key === 'ArrowDown' && mots.length >= this.lettresMinimum) { // Flèche vers le bas avec assez de lettres…
                evenement.preventDefault();                                    // …empêche le curseur de bouger…
                this.chercher(mots);                                           // …et rouvre la liste (résultats gardés en mémoire, donc sans attendre).
            }
            return;                                                            // Les autres touches gardent leur effet normal.
        }
        const total = this.suggestions.length + 1;                             // Nombre de lignes, avec « Voir tous les résultats ».

        if (evenement.key === 'ArrowDown') {                                   // Flèche vers le bas.
            evenement.preventDefault();                                        // Empêche le curseur d'aller au bout du champ.
            this.activer((this.indexActif + 1) % total);                       // Ligne suivante ; après la dernière, retour à la première.
        } else if (evenement.key === 'ArrowUp') {                              // Flèche vers le haut.
            evenement.preventDefault();                                        // Empêche le curseur d'aller au début du champ.
            this.activer((this.indexActif - 1 + total) % total);               // Ligne précédente ; avant la première, la dernière.
        } else if (evenement.key === 'Enter' && this.indexActif >= 0) {        // Entrée avec une ligne choisie.
            evenement.preventDefault();                                        // Empêche l'envoi normal du formulaire.
            this.ouvrir(this.indexActif);                                      // Ouvre la ligne choisie.
        } else if (evenement.key === 'Escape') {                               // Touche Échap.
            evenement.preventDefault();                                        // Garde le texte tapé : sans ça, le navigateur vide le champ de recherche.
            evenement.stopPropagation();                                       // Ferme seulement la liste, pas le panneau du menu.
            this.fermer();                                                     // Ferme la liste.
        }
    }

    /**
     * Marque une ligne comme choisie au clavier
     * @param {number} index Numéro de la ligne.
     */
    activer(index) {
        this.indexActif = index;                                               // Retient la ligne choisie.
        [...this.liste.children].forEach((option, position) => option.setAttribute('aria-selected', String(position === index))); // Marque seulement la ligne choisie.
        const option = this.liste.children[index];                             // Ligne choisie.
        this.champ.setAttribute('aria-activedescendant', option.id);           // Le lecteur d'écran lit cette ligne ; le focus reste dans le champ.
        option.scrollIntoView({ block: 'nearest' });                           // Garde la ligne visible si la liste défile.
    }

    /**
     * Ouvre la page d'une ligne
     * @param {number} index Numéro de la ligne.
     */
    ouvrir(index) {
        const resultat = this.suggestions[index];                              // Suggestion de cette ligne (absente pour « Voir tous les résultats »).
        if (resultat && resultat.origine) {                                    // Actualité importée ou infolettre : le contenu est sur un autre site.
            window.open(resultat.origine, '_blank', 'noopener');               // On l'ouvre dans un nouvel onglet.
            this.fermer();
            return;
        }
        if (resultat) {                                                        // C'est une suggestion.
            window.location.href = resultat.url;                               // On va à sa page.
            return;                                                            // Fin.
        }
        this.formulaire.requestSubmit();                                       // « Voir tous les résultats » : envoie le formulaire, comme avec Entrée.
    }

    /**
     * Ferme la liste des suggestions
     */
    fermer() {
        this.liste.hidden = true;                                              // Cache la liste.
        this.indexActif = -1;                                                  // Plus aucune ligne choisie.
        this.champ.setAttribute('aria-expanded', 'false');                     // Indique que la liste est fermée.
        this.champ.removeAttribute('aria-activedescendant');                   // Plus de ligne active pour le lecteur d'écran.
    }

    /**
     * Transforme les entités HTML d'un titre (&#8211;, &amp;…) en caractères
     * @param {string} texte Titre reçu de WordPress.
     * @returns {string} Titre lisible.
     */
    decoder(texte) {
        return new DOMParser().parseFromString(texte, 'text/html').documentElement.textContent; // Lit le texte sans exécuter de HTML ni de script.
    }
}
