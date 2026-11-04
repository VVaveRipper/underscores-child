<?php
/**
 * Accueil · Actualités
 *
 * À compléter : suivre les étapes numérotées.
 * Carte (wireframe) : titre, image, paragraphe, puis la date à gauche et le bouton à droite.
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

    <?php // 1. Si la requête a des nouvelles : <div class="accueil-actualites__liste" data-js-component="Carrousel">, puis la boucle while avec the_post(). ?>
    <article><?php // 2. Ajouter la classe carte. ?>

    <!-- 3. L'image mise en avant (has_post_thumbnail, the_post_thumbnail, classe carte__image) ; sinon le logo SPPCM avec un alt vide. -->
    <img> <?php ?> 

        <h3 class="carte__titre"><?php the_title(); ?></h3>

        
        <!-- <?php // 4. S'il y a un extrait (has_excerpt) : <p class="carte__texte"> avec l'extrait coupé à 15 mots (wp_trim_words). ?> -->

        <?php // 5. Mettre la date et le bouton dans <div class="carte__bas">. ?>
        <p class="carte__date"><?php echo esc_html( get_the_date() ); ?></p><?php // 6. Date au format de la maquette : 9 / 9 / 2026. ?>
        <button><?php // 7. Un lien <a class="bouton carte__bouton"> vers the_permalink(), texte « Voir page » et le titre en texte caché (screen-reader-text). ?></button>

        
    </article>
    <?php // 8. Fermer la boucle, le div de la liste et le if (wp_reset_postdata() avant la fin du if). ?>
    <?php wp_reset_postdata(); ?>

</section>
