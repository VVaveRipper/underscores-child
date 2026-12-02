<?php
/**
 * Pages intérieures · Icône d'un document : flèche de téléchargement, ou flèche vers un autre site.
 *
 * Argument ($args) : 'externe', vrai si le document est sur un autre site.
 * Appelé par template-parts/page/document-vedette.php et document-ligne.php.
 * Styles : sass/pages/_documents.scss (.icone-document)
 */
?>
<svg class="icone-document" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><?php // Icône décorative : aria-hidden la cache au lecteur d'écran, qui lit déjà le texte du lien. ?>
	<?php if ( ! empty( $args['externe'] ) ) : // Le document est sur un autre site. ?>
		<path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/><?php // Boîte avec une flèche qui en sort : lien vers un autre site. ?>
	<?php else : // Le document est un fichier du site. ?>
		<path d="M12 4v11M7 10l5 5 5-5M5 20h14"/><?php // Flèche vers le bas au-dessus d'un trait : télécharger. ?>
	<?php endif; // Fin du choix de l'icône. ?>
</svg>
