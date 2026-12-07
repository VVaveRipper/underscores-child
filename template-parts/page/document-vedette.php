<?php
/**
 * Grande carte d'un document mis en avant (gabarit Documents).
 * $args['document'] : le document à afficher.
 */

$document    = $args['document'];
$adresse     = sppcm_adresse_document( $document->ID );
$date        = sppcm_date_document( $document->ID );
$description = get_field( 'document_description', $document->ID );
?>
<article class="document-vedette">
	<div class="document-vedette__haut">
		<p class="document-vedette__etiquette">Document en vigueur</p>
		<h3 class="document-vedette__titre"><?php echo esc_html( get_the_title( $document ) ); ?></h3>
		<?php if ( $date ) : ?>
			<p class="document-vedette__date">Mise à jour : <time datetime="<?php echo $date['iso']; ?>"><?php echo $date['texte']; ?></time></p>
		<?php endif; ?>
	</div>

	<div class="document-vedette__bas">
		<?php if ( $description ) : ?>
			<p class="document-vedette__description"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>

		<?php if ( $adresse['url'] ) : ?>
			<a class="bouton-document" href="<?php echo esc_url( $adresse['url'] ); ?>" target="_blank" rel="noopener">
				Consulter
				<span class="screen-reader-text"><?php echo esc_html( get_the_title( $document ) ); ?> (s’ouvre dans un nouvel onglet)</span>
				<?php get_template_part( 'template-parts/page/icone-document', null, array( 'externe' => $adresse['externe'] ) ); ?>
			</a>
		<?php endif; ?>
	</div>
</article>
