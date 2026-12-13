<?php
/**
 * Template Name: Documents
 *
 * Gabarit des pages de documents (ex. : Régie interne, Convention collective).
 * Les documents se gèrent dans l'admin, menu « Documents » : leur rubrique
 * doit porter le même nom que la page.
 * Fonctions : inc/gabarits-documents.php — Styles : sass/pages/_documents.scss
 */

get_header();
?>
<main id="primary" class="site-main page-interieure">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$documents = sppcm_documents_de_la_page( get_the_ID() );

		// Sans document mis en avant, les lignes prennent toute la largeur.
		$classe = 'panneau__contenu documents';
		if ( ! $documents['vedettes'] ) {
			$classe .= ' documents--sans-vedette';
		}
		?>

		<?php get_template_part( 'template-parts/page/entete' ); ?>

		<div class="panneau fond-dominant">
			<div class="<?php echo $classe; ?>">

				<?php if ( $documents['vedettes'] ) : ?>
					<section class="documents__vedettes">
						<h2 class="panneau__titre"><?php the_title(); ?></h2>
						<?php foreach ( $documents['vedettes'] as $document ) : ?>
							<?php get_template_part( 'template-parts/page/document-vedette', null, array( 'document' => $document ) ); ?>
						<?php endforeach; ?>
					</section>
				<?php endif; ?>

				<?php if ( $documents['sections'] ) : ?>
					<div class="documents__sections">
						<?php foreach ( $documents['sections'] as $titre_section => $liste ) : ?>
							<section class="documents__section">
								<h2 class="panneau__titre"><?php echo esc_html( $titre_section ); ?></h2>
								<ul class="documents__liste">
									<?php foreach ( $liste as $document ) : ?>
										<?php get_template_part( 'template-parts/page/document-ligne', null, array( 'document' => $document ) ); ?>
									<?php endforeach; ?>
								</ul>
							</section>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! $documents['vedettes'] && ! $documents['sections'] ) : ?>
					<p class="documents__vide">Aucun document pour le moment.</p>
				<?php endif; ?>

			</div>
		</div>

	<?php endwhile; ?>
</main>
<?php
get_footer();
