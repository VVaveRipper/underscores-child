import { Test } from './Test.js'; // Importe la classe Test.
import { Navigation } from './Navigation.js'; // Importe la classe du menu de l'en-tête.
import { Carrousel } from './Carrousel.js'; // Importe la classe qui fait défiler les cartes d'actualités.
import { Diaporama } from './Diaporama.js'; // Importe la classe qui fait défiler les photos du héro.


export const classesMapping = { // Associe le nom écrit dans data-js-component à la classe JavaScript.
    'Test': Test, // data-js-component="Test" lance la classe Test.
    'Navigation': Navigation, // data-js-component="Navigation" lance la classe Navigation.
    'Carrousel': Carrousel, // data-js-component="Carrousel" lance la classe Carrousel.
    'Diaporama': Diaporama // data-js-component="Diaporama" lance la classe Diaporama.
};
