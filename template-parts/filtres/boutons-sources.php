<?php
/**
 * Les boutons de source du filtre des actualités : Tout, SPPCM, FNEEQ et CSN.
 * Chaque bouton est un lien avec ?source=… ; le mot et l'année choisis sont conservés.
 * Les sources sont définies dans inc/filtres.php (sppcm_sources_actualites).
 * Styles : sass/composants/_boutons-sources.scss
 */

$source_choisie = sppcm_choix_du_filtre( 'source' );
$annee_choisie  = absint( sppcm_choix_du_filtre( 'annee' ) );

$boutons = array( '' => 'Tout' );
foreach ( sppcm_sources_actualites() as $cle => $source ) {
	$boutons[ $cle ] = $source['nom'];
}
if ( ! isset( $boutons[ $source_choisie ] ) ) {
	$source_choisie = ''; // Source inconnue dans l'adresse : on affiche tout.
}
?>
<nav class="boutons-sources" aria-label="Filtrer les actualités par source">
	<?php foreach ( $boutons as $cle => $nom ) : ?>
		<?php
		$est_active = ( $source_choisie === $cle );
		$lien       = add_query_arg(
			array_filter( array(
				'mot'    => rawurlencode( sppcm_choix_du_filtre( 'mot' ) ),
				'source' => $cle,
				'annee'  => $annee_choisie,
			) ),
			sppcm_adresse_actualites()
		);
		?>
		<a class="boutons-sources__bouton<?php echo $est_active ? ' est-active' : ''; ?>" href="<?php echo esc_url( $lien ); ?>"<?php echo $est_active ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $nom ); ?></a>
	<?php endforeach; ?>
</nav>
