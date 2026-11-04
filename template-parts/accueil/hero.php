<?php

/**
 * Accueil · Héro
 *
 * Maquette mobile (Figma, page Design 2) : carrousel d'images avec points de navigation,
 * titre SPPCM, nom complet du syndicat, boutons « Contact » et « À propos », décor en polygones.
 * C'est le seul h1 de la page.
 *
 * Styles : sass/accueil/_hero.scss
 */
?>
<script defer src="../../js/Carrousel.js"></script>
<section class="accueil-hero">
    <div class="vec-1"></div>
    <div class="vec-2"></div>
    <div class="vec-3"></div>
    <div class="accueil-hero__carrousel" data-js-component="Carrousel">
        <h1 class="accueil-hero__titre">SPPCM</h1>
        <p class="accueil-hero__sous-titre">Le Syndicat des professeures et professeurs du Collège Maisonneuve</p>
        <div class="les-boutons">
            <button class="accueil-hero__boutons">Contact</button>
            <button class="accueil-hero__boutons">À propos</button>
        </div>
        <div class="slide-dots">
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
    </div>
</section>