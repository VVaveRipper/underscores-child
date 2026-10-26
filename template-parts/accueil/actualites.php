<?php
/**
 * Accueil · Actualités
 *
 * Maquette mobile (Figma, page Design 2) : titre, courte description, carrousel horizontal
 * de cartes (image, titre, date, bouton « Voir la page »).
 * Les cartes viendront des derniers articles WordPress (catégorie à confirmer en équipe).
 *
 * Styles : sass/accueil/_actualites.scss et sass/composants/_cartes.scss
 */
?>
<section class="accueil-actualites" aria-labelledby="accueil-actualites-titre">
    <h2 id="accueil-actualites-titre" class="accueil-actualites__titre">Actualités</h2>
    <div class="accueil-actualites__liste" data-js-component="Carrousel"></div>
</section>
