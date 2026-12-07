<?php
/**
 * Gabarit de la page d'accueil.
 *
 * WordPress utilise automatiquement ce fichier pour l'accueil du site.
 * Chaque section vit dans son propre fichier de template-parts/accueil/,
 * avec son propre partiel Sass dans sass/accueil/ : une personne par section,
 * pour que personne n'ait à modifier ce fichier pendant l'intégration.
 */

get_header();
?>

<main id="primary" class="site-main accueil">
    <?php
    get_template_part( 'template-parts/accueil/hero' );
    get_template_part( 'template-parts/accueil/actualites' );
    get_template_part( 'template-parts/accueil/infolettres' );
    get_template_part( 'template-parts/accueil/vie-syndicale' );
    get_template_part( 'template-parts/accueil/conditions-travail' );
    get_template_part( 'template-parts/accueil/qui-nous-representons' );
    get_template_part( 'template-parts/accueil/associes' );
    ?>
</main>

<?php
get_footer();
