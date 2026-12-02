<?php
/**
 * Template Name: Vie syndicale
 *
 * Les comités syndicaux en cartes, 6 par page, puis les documents de la page.
 * Les comités se gèrent dans l'admin, menu « Comités ».
 * Styles : sass/pages/_vie-syndicale.scss — Script : js/AfficherPlus.js
 */

get_header();

$page_comites = get_query_var( 'paged' );
if ( ! $page_comites ) {
	$page_comites = 1;
}

$comites = new WP_Query( array(
	'post_type'      => 'comite',
	'posts_per_page' => 6,
	'paged'          => $page_comites,
	'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
) );
?>
<main id="primary" class="site-main page-interieure">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php $documents = sppcm_documents_de_la_page( get_the_ID() ); ?>

		<?php get_template_part( 'template-parts/page/entete' ); ?>

		<div class="panneau fond-dominant">
			<div class="panneau__contenu vie-syndicale">

				<section class="vie-syndicale__comites">
					<h2 class="panneau__titre">Les comités syndicaux</h2>

					<?php if ( $comites->have_posts() ) : ?>
						<ul class="vie-syndicale__grille">
							<?php while ( $comites->have_posts() ) : $comites->the_post(); ?>
								<li class="vie-syndicale__element">
									<?php get_template_part( 'template-parts/page/carte-comite' ); ?>
								</li>
							<?php endwhile; ?>
						</ul>
						<?php wp_reset_postdata(); ?>

						<?php
						$pagination = paginate_links( array(
							'total'     => $comites->max_num_pages,
							'current'   => $page_comites,
							'prev_text' => 'Précédent',
							'next_text' => 'Prochain',
							'type'      => 'list',
						) );
						?>
						<?php if ( $pagination ) : ?>
							<nav class="pagination" aria-label="Pages des comités"><?php echo $pagination; ?></nav>
						<?php endif; ?>

					<?php else : ?>
						<p class="vie-syndicale__vide">Aucun comité pour le moment.</p>
					<?php endif; ?>
				</section>

				<?php foreach ( $documents['sections'] as $titre_section => $liste ) : ?>
					<section class="vie-syndicale__documents">
						<h2 class="panneau__titre"><?php echo esc_html( $titre_section ); ?></h2>
						<ul class="documents__liste">
							<?php foreach ( $liste as $document ) : ?>
								<?php get_template_part( 'template-parts/page/document-ligne', null, array( 'document' => $document ) ); ?>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endforeach; ?>

			</div>
		</div>

	<?php endwhile; ?>
</main>
<?php
get_footer();
