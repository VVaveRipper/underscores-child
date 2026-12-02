<?php
/**
 * Page sans modèle choisi : même affichage que le thème parent.
 * Si la page est un onglet d'une rubrique (ex. : Comité exécutif sous À propos),
 * l'en-tête et les onglets s'affichent au-dessus.
 */

get_header();

$rubrique = sppcm_rubrique_de_la_page( get_queried_object_id() );
?>
<main id="primary" class="site-main<?php if ( $rubrique ) { echo ' page-sans-gabarit'; } ?>">
	<?php while ( have_posts() ) : the_post(); ?>

		<?php
		if ( $rubrique ) {
			get_template_part( 'template-parts/page/entete' );
		}

		get_template_part( 'template-parts/content', 'page' );

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>

	<?php endwhile; ?>
</main>
<?php
get_sidebar();
get_footer();
