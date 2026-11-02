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

    /* while*/
    <article>
    
        <img>
        <h3 class="carte__titre"><?php the_title(); ?></h3>

        <p class="carte__date"><?php echo esc_html( get_the_date() ); ?></p>
    
        
        <button>
    
    </article>
    /*fin du while */
<?php wp_reset_postdata(); ?>

</section>/* section actualite */

   
