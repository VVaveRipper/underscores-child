<?php 
/** 
 * Template Name: Comité exécutif 
 * 
 * Les membres du comité exécutif en cartes, dans l'ordre choisi dans l'admin. 
 * Les membres se gèrent dans l'admin, menu « Comité exécutif ». 
 * Styles : sass/pages/_comite-executif.scss 
 */ 
 
get_header(); 
 
$membres = new WP_Query( array( 
	'post_type'      => 'membre', 
	'posts_per_page' => -1, 
	'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 
	'no_found_rows'  => true, 
) ); 
?> 
<main id="primary" class="site-main page-interieure"> 
	<?php while ( have_posts() ) : the_post(); ?> 
 
		<?php get_template_part( 'template-parts/page/entete' ); ?> 
 
		<div class="panneau fond-dominant"> 
			<div class="panneau__contenu comite-executif"> 
				<h2 class="panneau__titre">Les membres du comité exécutif</h2> 
 
				<?php if ( $membres->have_posts() ) : ?> 
					<ul class="comite-executif__grille"> 
						<?php while ( $membres->have_posts() ) : $membres->the_post(); ?> 
							<li class="comite-executif__element">
								<div class="vec-comiteExecutif-1"></div>
								<div class="vec-comiteExecutif-2"></div>
								<?php get_template_part( 'template-parts/page/carte-membre' ); ?> 
							</li> 
						<?php endwhile; ?> 
					</ul> 
					<?php wp_reset_postdata(); ?> 
				<?php else : ?> 
					<p class="comite-executif__vide">Aucun membre pour le moment.</p> 
				<?php endif; ?> 
			</div> 
		</div> 
 
	<?php endwhile; ?> 
</main> 
<?php 
get_footer(); 