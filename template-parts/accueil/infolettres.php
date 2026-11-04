<?php
/**
 * Accueil · Infolettres
 *
 * À compléter : suivre les étapes numérotées.
 * Avant : type infolettre, champs infolettre_sujets et infolettre_lien, Archive activée dans ACF (README, cas A).
 *
 * Styles : sass/accueil/_infolettres.scss
 */

// 1. WP_Query : type « infolettre », une seule (la plus récente).

// 2. $lien_toutes_infolettres : l'adresse de la page de toutes les infolettres (get_post_type_archive_link).
?>
<section class="accueil-infolettres" aria-labelledby="accueil-infolettres-titre">
    <h2 id="accueil-infolettres-titre" class="accueil-infolettres__titre">Infolettres</h2>

<p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien </p>

<?php
// 3. Si la requête a une infolettre : boucle while, the_post() et get_fields().
// 4. <article class="accueil-infolettres__carte"> avec la date en titre : <h3> et <time> (ex. 4 juin 2026).
// 5. Les sujets : couper infolettre_sujets à chaque ligne (explode), puis un <li> par sujet non vide (trim) dans <ul class="accueil-infolettres__sujets">.
// 6. Un lien « Voir page » vers infolettre_lien (esc_url), avec la date en texte caché (screen-reader-text).
// 7. Fermer l'article, la boucle et le if, avec wp_reset_postdata().
// 8. Si $lien_toutes_infolettres existe : un lien « Voir plus » (classe accueil-infolettres__voir-plus).
?>

<div id="vec-orange"></div>
<div id="vec-jaune"></div>

</section>