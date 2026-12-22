import { Test } from './Test.js'; // Importe la classe Test.
import { Navigation } from './Navigation.js?v=2'; // Importe la classe du menu de l'en-tête.
import { Carrousel } from './Carrousel.js?v=2'; // Importe la classe qui fait défiler les cartes d'actualités.
import { Diaporama } from './Diaporama.js?v=2'; // Importe la classe qui fait défiler les photos du héro.
import { RechercheInstantanee } from './RechercheInstantanee.js?v=2'; // Importe la classe qui affiche des suggestions pendant qu'on tape une recherche.
import { AfficherPlus } from './AfficherPlus.js'; // Importe la classe qui déplie le mandat d'une carte de comité.


export const classesMapping = { // Associe le nom écrit dans data-js-component à la classe JavaScript.
    'Test': Test, // data-js-component="Test" lance la classe Test.
    'Navigation': Navigation, // data-js-component="Navigation" lance la classe Navigation.
    'Carrousel': Carrousel, // data-js-component="Carrousel" lance la classe Carrousel.
    'Diaporama': Diaporama, // data-js-component="Diaporama" lance la classe Diaporama.
    'RechercheInstantanee': RechercheInstantanee, // data-js-component="RechercheInstantanee" lance la classe RechercheInstantanee.
    'AfficherPlus': AfficherPlus // data-js-component="AfficherPlus" lance la classe AfficherPlus (cartes de comités).
};
