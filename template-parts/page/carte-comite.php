<?php
/**
 * Carte d'un comité (gabarit Vie syndicale), dans la boucle des comités.
 * Le mandat est écrit dans l'admin, un point par ligne.
 * Le bouton « Afficher plus » est géré par js/AfficherPlus.js.
 */

$responsable = get_field( 'comite_responsable' );
$image       = get_field( 'comite_image' );
$mandat      = get_field( 'comite_description' );
$id_mandat   = 'mandat-comite-' . get_the_ID();

// Un point du mandat par ligne non vide.
$points = array();
foreach ( explode( "\n", (string) $mandat ) as $ligne ) {
	if ( trim( $ligne ) != '' ) {
		$points[] = trim( $ligne );
	}
}
?>
<article class="carte-comite" data-js-component="AfficherPlus">
	<div class="carte-comite__haut">
		<?php if ( $image ) : ?>
			<?php echo wp_get_attachment_image( $image['ID'], 'medium_large', false, array( 'class' => 'carte-comite__image' ) ); ?>
		<?php endif; ?>
		<h3 class="carte-comite__titre"><?php the_title(); ?></h3>
		<?php if ( $responsable ) : ?>
			<p class="carte-comite__responsable">Responsable : <?php echo esc_html( $responsable ); ?></p>
		<?php endif; ?>
	</div>

	<div class="carte-comite__bas">
		<div class="carte-comite__mandat" id="<?php echo $id_mandat; ?>">
			<ul class="carte-comite__points">
				<?php foreach ( $points as $point ) : ?>
					<li><?php echo esc_html( $point ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<!-- Caché tant que le script n'a pas vérifié que le mandat dépasse 3 lignes. -->
		<button class="carte-comite__bouton" type="button" aria-expanded="true" aria-controls="<?php echo $id_mandat; ?>" hidden>
			<span class="carte-comite__libelle">Afficher plus</span>
			<svg class="carte-comite__chevron" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg>
		</button>
	</div>
</article>
