<?php
/**
 * En-tête des pages intérieures : photo, formes du héro, titre, introduction,
 * puis les onglets de la rubrique s'il y en a.
 *
 * Arguments facultatifs ($args), pour une page qui n'est pas une page WordPress (ex. : 404) :
 * 'titre', 'introduction' et 'bouton' (array avec 'url' et 'texte').
 * Styles : sass/pages/_entete-page.scss
 */

$id_page  = is_singular() ? get_queried_object_id() : 0; // 0 : la page n'est pas une page WordPress (ex. : catégorie, 404).
$rubrique = null;
if ( $id_page ) {
	$rubrique = sppcm_rubrique_de_la_page( $id_page );
}

$titre = get_the_title( $id_page );
if ( isset( $args['titre'] ) ) {
	$titre = $args['titre'];
}

$introduction = '';
if ( isset( $args['introduction'] ) ) {
	$introduction = $args['introduction'];
} elseif ( $id_page && has_excerpt( $id_page ) ) {
	$introduction = get_the_excerpt( $id_page );
}

$bouton = null;
if ( isset( $args['bouton'] ) ) {
	$bouton = $args['bouton'];
}
?>
<header class="entete-page">

	<?php if ( $id_page && has_post_thumbnail( $id_page ) ) : ?>
		<?php echo get_the_post_thumbnail( $id_page, 'full', array( 'class' => 'entete-page__photo', 'alt' => '' ) ); ?>
	<?php else : ?>
		<img class="entete-page__photo" src="<?php echo get_stylesheet_directory_uri(); ?>/images/images-SPPCM/classe-1.jpg" alt="">
	<?php endif; ?>

	<div class="entete-page__forme entete-page__forme--hachures"></div>
	<div class="entete-page__forme entete-page__forme--jaune"></div>
	<div class="entete-page__forme entete-page__forme--orange"></div>

	<div class="entete-page__texte">
		<h1 class="entete-page__titre">
			<?php if ( $rubrique ) : ?>
				<span class="entete-page__rubrique"><?php echo esc_html( $rubrique['titre'] ); ?></span>
				<span class="entete-page__nom"><?php echo esc_html( $titre ); ?></span>
			<?php else : ?>
				<?php echo esc_html( $titre ); ?>
			<?php endif; ?>
		</h1>

		<?php if ( $introduction ) : ?>
			<p class="entete-page__introduction"><?php echo esc_html( $introduction ); ?></p>
		<?php endif; ?>

		<?php if ( $bouton ) : ?>
			<a class="entete-page__bouton" href="<?php echo esc_url( $bouton['url'] ); ?>"><?php echo esc_html( $bouton['texte'] ); ?></a>
		<?php endif; ?>
	</div>

</header>

<?php
if ( $rubrique ) {
	get_template_part( 'template-parts/page/onglets', null, $rubrique );
}
