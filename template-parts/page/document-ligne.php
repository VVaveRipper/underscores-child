<?php
/**
 * Une ligne de document (gabarit Documents). Toute la ligne est un lien.
 * $args['document'] : le document à afficher.
 */

$document = $args['document'];
$adresse  = sppcm_adresse_document( $document->ID );
$date     = sppcm_date_document( $document->ID );

// Sans fichier ni lien, la ligne ne mènerait nulle part.
if ( ! $adresse['url'] ) {
	return;
}
?>
<li class="document-ligne">
	<a class="document-ligne__lien" href="<?php echo esc_url( $adresse['url'] ); ?>" target="_blank" rel="noopener">
		<span class="document-ligne__titre"><?php echo esc_html( get_the_title( $document ) ); ?></span>
		<?php if ( $date ) : ?>
			<time class="document-ligne__date" datetime="<?php echo $date['iso']; ?>"><?php echo $date['texte']; ?></time>
		<?php endif; ?>
		<span class="screen-reader-text">(s’ouvre dans un nouvel onglet)</span>
		<?php get_template_part( 'template-parts/page/icone-document', null, array( 'externe' => $adresse['externe'] ) ); ?>
	</a>
</li>
