<?php
/**
 * Accueil · Infolettres
 *
 * Maquette mobile (Figma, page Design 2) : titre, courte description, carte de la dernière
 * infolettre (date, liste des sujets, bouton « Voir la page »), bouton « Infolettres précédentes ».
 * Source de la dernière infolettre à confirmer en équipe (pages « Infolettres 20XX-20XX »).
 *
 * Styles : sass/accueil/_infolettres.scss
 */
?>
<section class="accueil-infolettres" aria-labelledby="accueil-infolettres-titre">
    <h2 id="accueil-infolettres-titre" class="accueil-infolettres__titre">Infolettres</h2>

<p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien </p>

<?php
$requete_actualites = new WP_Query( [
    'category_name'  => 'actualite',
    'posts_per_page' => 1,
] );

if ( $requete_actualites->have_posts() ) : ?>
    <ul class="accueil-actualites__liste">
        <?php while ( $requete_actualites->have_posts() ) : $requete_actualites->the_post(); ?>
            <?php get_template_part( 'template-parts/content', 'carte' ); ?>
        <?php endwhile; ?>
    </ul>
    <?php wp_reset_postdata();
endif; ?>

<div id="vec-orange"></div>
<div id="vec-jaune"></div>

</section>