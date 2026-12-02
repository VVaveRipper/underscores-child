<?php
/**
 * Pages intérieures · Document mis en avant (gabarit Documents)
 *
 * Grande carte : étiquette, titre et date de mise à jour en haut, description et bouton en bas.
 * Maquette : Figma, « Desktop - À propos — Régie interne » (carte « Statuts et règlements »).
 *
 * Argument ($args) : 'document', l'entrée du type « document » à afficher.
 * Appelé par page-templates/documents.php.
 * Styles : sass/pages/_documents.scss
 */

$document    = $args['document'];                                      // Le document à afficher.
$adresse     = sppcm_adresse_document( $document->ID );                // Adresse du fichier ou du lien, et si elle mène hors du site.
$date        = sppcm_date_document( $document->ID );                   // Date de mise à jour, ou null.
$description = get_field( 'document_description', $document->ID );    // Description écrite dans l'admin, ou vide.
$titre       = get_the_title( $document );                             // Titre du document.
?>
<article class="document-vedette"><?php // La grande carte. ?>
	<div class="document-vedette__haut"><?php // Partie blanche du haut. ?>
		<p class="document-vedette__etiquette">Document en vigueur</p><?php // Petite étiquette au-dessus du titre. ?>
		<h3 class="document-vedette__titre"><?php echo esc_html( $titre ); ?></h3><?php // Titre du document. ?>
		<?php if ( $date ) : // Vérifie qu'une date de mise à jour est remplie. ?>
			<p class="document-vedette__date">Mise à jour : <time datetime="<?php echo esc_attr( $date['iso'] ); ?>"><?php echo esc_html( $date['texte'] ); ?></time></p><?php // Date lisible ; <time> la donne aussi en format machine. ?>
		<?php endif; // Fin de la date. ?>
	</div><?php // Fin de la partie du haut. ?>

	<div class="document-vedette__bas"><?php // Partie crème du bas. ?>
		<?php if ( $description ) : // Vérifie qu'une description est remplie. ?>
			<p class="document-vedette__description"><?php echo esc_html( $description ); ?></p><?php // Description du document. ?>
		<?php endif; // Fin de la description. ?>
		<?php if ( $adresse['url'] ) : // Vérifie que le document a un fichier ou un lien. ?>
			<a class="bouton-document" href="<?php echo esc_url( $adresse['url'] ); ?>" target="_blank" rel="noopener"><?php // Bouton : ouvre le document dans un nouvel onglet, comme le demandent les critères d'acceptation des archives (US133, US142). ?>
				Consulter<?php // Texte du bouton : le document s'ouvre, on peut ensuite le télécharger depuis l'onglet. ?>
				<span class="screen-reader-text"><?php echo esc_html( ' : ' . $titre . ' (s’ouvre dans un nouvel onglet)' ); ?></span><?php // Complète le bouton pour le lecteur d'écran : quel document, et qu'il s'ouvre dans un nouvel onglet. ?>
				<?php get_template_part( 'template-parts/page/icone-document', null, [ 'externe' => $adresse['externe'] ] ); // Icône : flèche de téléchargement ou flèche vers un autre site. ?>
			</a>
		<?php endif; // Fin du bouton. ?>
	</div><?php // Fin de la partie du bas. ?>
</article><?php // Fin de la grande carte. ?>
