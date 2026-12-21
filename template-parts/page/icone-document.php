<?php
/**
 * Icône d'un document : flèche de téléchargement, ou flèche vers un autre site
 * quand $args['externe'] est vrai.
 */
?>
<svg class="icone-document" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
	<?php if ( ! empty( $args['externe'] ) ) : ?>
		<path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>
	<?php else : ?>
		<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>
	<?php endif; ?>
</svg>
