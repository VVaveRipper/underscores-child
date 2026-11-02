<?php
/**
 * Accueil · Nos associés
 *
 * Maquette mobile (Figma, page Design 2) : titre, trait, grille de 2 colonnes.
 * Chaque associé : son nom au-dessus de son bandeau, le tout cliquable vers son site.
 *
 * Contenu géré dans l'admin : menu « Associés » (type de contenu ACF « associe »).
 * Champs : associe_logo (image, tableau) et associe_lien (URL). Définitions dans acf-json/.
 * Ordre : glisser-déposer dans la liste des Associés (Simple Custom Post Order → menu_order).
 *
 * Styles : sass/accueil/_associes.scss
 */

// Va chercher tous les associés publiés, dans l'ordre choisi dans l'admin.
$requete_associes = new WP_Query( [
	'post_type'      => 'associe',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true, // Pas de pagination ici : évite une requête SQL inutile.
] );

// Aucun associé publié : la section ne s'affiche pas du tout.
if ( ! $requete_associes->have_posts() ) {
	return;
}
?>
<section class="accueil-associes" aria-labelledby="accueil-associes-titre">
	<h2 id="accueil-associes-titre" class="accueil-associes__titre">Nos associés</h2>

	<ul class="accueil-associes__liste">
		<?php
		while ( $requete_associes->have_posts() ) :
			$requete_associes->the_post();
			$champs = get_fields(); // Tous les champs ACF de l'associé, en une seule requête.
			$logo   = $champs['associe_logo'] ?? null;
			$lien   = $champs['associe_lien'] ?? '';

			// Associé incomplet (sans logo ou sans lien) : on le saute plutôt que d'afficher un lien vide.
			if ( ! $logo || ! $lien ) {
				continue;
			}
			?>
			<li class="accueil-associes__element">
				<a class="accueil-associes__lien" href="<?php echo esc_url( $lien ); ?>">
					<span class="accueil-associes__nom"><?php echo esc_html( get_the_title() ); ?></span>
					<?php
					// wp_get_attachment_image() écrit width, height, srcset et loading="lazy" à notre place.
					// alt vide : le nom de l'associé est déjà écrit dans le lien, juste au-dessus.
					echo wp_get_attachment_image(
						$logo['ID'],
						'medium_large',
						false,
						[
							'class' => 'accueil-associes__logo',
							'alt'   => '',
						]
					);
					?>
				</a>
			</li>
		<?php endwhile; ?>
	</ul>
</section>
<?php
wp_reset_postdata(); // Remet l'accueil dans son état normal après la boucle.
