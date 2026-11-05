import { Test } from './Test.js';
import { Navigation } from './Navigation.js';
//import { Carrousel } from './Carrousel.js';
// À ajouter : l'import de Diaporama, et son entrée dans classesMapping.
import { Diaporama } from './Carrousel.js';

export const classesMapping = {
    'Test': Test,
    'Navigation': Navigation,
    //'Carrousel': Carrousel
    'Diaporama': Diaporama
};
