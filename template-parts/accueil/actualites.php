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
    <!-- <h2 id="accueil-actualites-titre" class="accueil-actualites__titre">Actualités</h2> -->
    <!-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt </p> -->
    <div class="line"></div>
    <div class="accueil-actualites__liste" data-js-component="Carrousel"></div>

<?php
// Les 10 dernières nouvelles (catégorie « Nouvelles locales », slug nouvelles).
$requete_actualites = new WP_Query( [
    'category_name'  => 'nouvelles',
    'posts_per_page' => 10,
    'no_found_rows'  => true,
] );
?>
<section class="accueil-actualites" aria-labelledby="accueil-actualites-titre">
<h2 id="accueil-actualites-titre" class="accueil-actualites__titre">Actualités</h2>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt </p>
<div class="line"></div>
 
    <?php if ( $requete_actualites->have_posts() ) : ?>
<ul class="accueil-actualites__liste" data-js-component="Carrousel">
<?php while ( $requete_actualites->have_posts() ) : $requete_actualites->the_post(); ?>
<?php get_template_part( 'template-parts/content', 'carte' ); ?>
<?php endwhile; ?>
</ul>
<?php wp_reset_postdata(); ?>
<?php endif; ?>
</section>

   
