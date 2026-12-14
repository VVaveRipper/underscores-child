<?php
/**
 * Template Name: Texte
 *
 * Gabarit des pages surtout faites de texte (ex. : Contact, Avantages sociaux).
 * Le texte de l'éditeur s'affiche sur une feuille blanche, sur le panneau rouge.
 * Styles : sass/pages/_panneau.scss
 */

get_header();
?>
<main id="primary" class="site-main page-interieure">
	<?php while ( have_posts() ) : the_post(); ?>

		<?php get_template_part( 'template-parts/page/entete' ); ?>

		<div class="panneau fond-dominant">
			<article class="panneau__contenu feuille texte-page">
				<?php the_content(); ?>
			</article>
		</div>

	<?php endwhile; ?>
</main>
<?php
get_footer();
