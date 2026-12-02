<?php
/**
 * Pages intérieures · Onglets de rubrique
 *
 * Une rangée d'onglets en bas de l'en-tête : une sous-page de la rubrique par onglet,
 * dans l'ordre du menu principal. L'onglet de la page affichée a la couleur du panneau du dessous.
 * Maquette : Figma, « Desktop - À propos — Régie interne » (onglets Comité exécutif, Régie interne, Le syndicat).
 *
 * Arguments ($args), préparés par sppcm_rubrique_de_la_page() dans inc/gabarits.php :
 * 'titre' (la rubrique) et 'onglets' (liste de [ 'titre', 'url', 'actif' ]).
 *
 * Appelé par template-parts/page/entete.php.
 * Styles : sass/pages/_entete-page.scss
 */
?>
<nav class="onglets" aria-label="<?php echo esc_attr( 'Pages de la rubrique ' . wp_strip_all_tags( $args['titre'] ) ); ?>"><?php // Navigation entre les pages de la rubrique ; aria-label la distingue du menu principal au lecteur d'écran. ?>
	<ul class="onglets__liste"><?php // La rangée d'onglets. ?>
		<?php foreach ( $args['onglets'] as $onglet ) : // Une fois par sous-page de la rubrique. ?>
			<li class="onglets__element"><?php // Un onglet. ?>
				<a class="onglets__lien<?php echo $onglet['actif'] ? ' est-actif' : ''; ?>" href="<?php echo esc_url( $onglet['url'] ); ?>"<?php echo $onglet['actif'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $onglet['titre'] ); ?></a><?php // Lien vers la sous-page ; aria-current annonce l'onglet de la page affichée. ?>
			</li><?php // Fin de l'onglet. ?>
		<?php endforeach; // Fin de la liste des sous-pages. ?>
	</ul><?php // Fin de la rangée d'onglets. ?>
</nav><?php // Fin de la navigation de la rubrique. ?>
