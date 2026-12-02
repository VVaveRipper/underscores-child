<?php
/**
 * Pages intérieures · Ligne de document (gabarit Documents)
 *
 * Toute la ligne est un lien : titre, date de mise à jour s'il y en a une, icône à droite.
 * Maquette : Figma, « Desktop - À propos — Régie interne » (liste « Autres documents »).
 *
 * Argument ($args) : 'document', l'entrée du type « document » à afficher.
 * Appelé par page-templates/documents.php.
 * Styles : sass/pages/_documents.scss
 */

$document = $args['document'];                                         // Le document à afficher.
$adresse  = sppcm_adresse_document( $document->ID );                   // Adresse du fichier ou du lien, et si elle mène hors du site.
$date     = sppcm_date_document( $document->ID );                      // Date de mise à jour, ou null.
$titre    = get_the_title( $document );                                // Titre du document.

if ( ! $adresse['url'] ) {                                             // Vérifie que le document a un fichier ou un lien.
	return;                                                            // Sans adresse, la ligne ne mènerait nulle part : on ne l'affiche pas.
}
?>
<li class="document-ligne"><?php // Une ligne de la liste. ?>
	<a class="document-ligne__lien" href="<?php echo esc_url( $adresse['url'] ); ?>" target="_blank" rel="noopener"><?php // Ouvre le document dans un nouvel onglet, comme le demandent les critères d'acceptation des archives (US133, US142). ?>
		<span class="document-ligne__titre"><?php echo esc_html( $titre ); ?></span><?php // Titre du document. ?>
		<?php if ( $date ) : // Vérifie qu'une date de mise à jour est remplie. ?>
			<time class="document-ligne__date" datetime="<?php echo esc_attr( $date['iso'] ); ?>"><?php echo esc_html( $date['texte'] ); ?></time><?php // Date, en petit. ?>
		<?php endif; // Fin de la date. ?>
		<span class="screen-reader-text"><?php echo $adresse['externe'] ? '(ouvre un autre site dans un nouvel onglet)' : '(ouvre le document dans un nouvel onglet)'; ?></span><?php // Dit au lecteur d'écran ce que fait le lien. ?>
		<?php get_template_part( 'template-parts/page/icone-document', null, [ 'externe' => $adresse['externe'] ] ); // Icône à droite de la ligne. ?>
	</a>
</li><?php // Fin de la ligne. ?>
