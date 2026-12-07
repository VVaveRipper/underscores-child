<?php
/**
 * Onglets d'une rubrique, sous l'en-tête de page.
 * $args vient de sppcm_rubrique_de_la_page() : 'titre' et 'onglets'.
 * Styles : sass/pages/_entete-page.scss
 */
?>
<nav class="onglets" aria-label="Pages de la rubrique <?php echo esc_attr( $args['titre'] ); ?>">
	<ul class="onglets__liste">
		<?php foreach ( $args['onglets'] as $onglet ) : ?>
			<li class="onglets__element">
				<?php if ( $onglet['actif'] ) : ?>
					<a class="onglets__lien est-actif" href="<?php echo esc_url( $onglet['url'] ); ?>" aria-current="page"><?php echo esc_html( $onglet['titre'] ); ?></a>
				<?php else : ?>
					<a class="onglets__lien" href="<?php echo esc_url( $onglet['url'] ); ?>"><?php echo esc_html( $onglet['titre'] ); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
