<?php
/**
 * Pages intérieures · Carte d'un comité (gabarit Vie syndicale)
 *
 * Haut blanc : image facultative, nom du comité, responsable.
 * Bas crème : le mandat ; le bouton « Afficher plus » déplie la suite (js/AfficherPlus.js).
 * Sans JavaScript, tout le mandat reste visible et le bouton reste caché.
 * Maquette : Figma, « Desktop - Vie syndicale » (cartes « Comité de mobilisation », etc.).
 *
 * S'utilise dans la boucle des comités : le comité « courant » est celui de la carte.
 * Appelé par page-templates/vie-syndicale.php.
 * Styles : sass/pages/_vie-syndicale.scss
 */

$id_comite   = get_the_ID();                                              // Numéro du comité affiché.
$responsable = get_field( 'comite_responsable', $id_comite );            // Nom de la personne responsable ; vide s'il n'est pas rempli.
$image       = get_field( 'comite_image', $id_comite );                  // Image facultative (tableau ACF) ; vide s'il n'y en a pas.
$mandat      = (string) get_field( 'comite_description', $id_comite, false ); // Mandat tel qu'écrit dans l'admin, sans mise en forme.
$points      = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $mandat ) ) ) ); // Un point par ligne ; les lignes vides sont retirées.
$id_mandat   = 'mandat-comite-' . $id_comite;                            // Identifiant unique du mandat, pour relier le bouton au texte qu'il déplie.
?>
<article class="carte-comite" data-js-component="AfficherPlus"><?php // La carte ; main.js y lance la classe AfficherPlus. ?>
	<div class="carte-comite__haut"><?php // Partie blanche du haut. ?>
		<?php if ( $image ) : // Vérifie qu'une image est choisie. ?>
			<?php echo wp_get_attachment_image( $image['ID'], 'medium_large', false, [ 'class' => 'carte-comite__image' ] ); // Image, avec le texte de remplacement écrit dans la médiathèque. ?>
		<?php endif; // Fin de l'image. ?>
		<h3 class="carte-comite__titre"><?php echo esc_html( get_the_title() ); ?></h3><?php // Nom du comité. ?>
		<?php if ( $responsable ) : // Vérifie que le responsable est rempli. ?>
			<p class="carte-comite__responsable">Responsable : <?php echo esc_html( $responsable ); ?></p><?php // Responsable, en petit sous le nom. ?>
		<?php endif; // Fin du responsable. ?>
	</div><?php // Fin du haut. ?>

	<div class="carte-comite__bas"><?php // Partie crème du bas. ?>
		<div class="carte-comite__mandat" id="<?php echo esc_attr( $id_mandat ); ?>"><?php // Le mandat ; le script le replie sur trois lignes. ?>
			<?php if ( count( $points ) > 1 ) : // Le mandat a plusieurs points. ?>
				<ul class="carte-comite__points"><?php // Les points du mandat, en liste à puces. ?>
					<?php foreach ( $points as $point ) : // Une fois par point du mandat. ?>
						<li><?php echo esc_html( $point ); ?></li><?php // Un point du mandat. ?>
					<?php endforeach; // Fin des points. ?>
				</ul><?php // Fin de la liste. ?>
			<?php elseif ( $points ) : // Le mandat tient en un seul point. ?>
				<p class="carte-comite__points"><?php echo esc_html( $points[0] ); ?></p><?php // Le mandat, en paragraphe. ?>
			<?php endif; // Fin du mandat. ?>
		</div><?php // Fin du mandat. ?>

		<button class="carte-comite__bouton" type="button" aria-expanded="true" aria-controls="<?php echo esc_attr( $id_mandat ); ?>" hidden><?php // Bouton caché tant que le script n'a pas vérifié que le mandat dépasse ; aria-expanded dit au lecteur d'écran s'il est déplié. ?>
			<span class="carte-comite__libelle">Afficher plus</span><?php // Texte du bouton ; le script le change en « Afficher moins ». ?>
			<svg class="carte-comite__chevron" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg><?php // Chevron vers le bas ; décoratif, caché au lecteur d'écran. ?>
		</button>
	</div><?php // Fin du bas. ?>
</article><?php // Fin de la carte. ?>
