<?php
/**
 * Filtre de la page Infolettres : un mot cherché dans les sujets, et l'année.
 * Les choix partent dans l'adresse (?mot=…&annee=…) ; template-infolettres.php les applique.
 * Styles : sass/composants/_filtre.scss
 */

$adresse       = get_permalink();
$annees        = sppcm_annees_des_articles( array( 'post_type' => 'infolettre' ) );
$mot_choisi    = sppcm_choix_du_filtre( 'mot' );
$annee_choisie = absint( sppcm_choix_du_filtre( 'annee' ) );
$filtre_actif  = $mot_choisi || $annee_choisie; // Un choix est fait : on peut l'effacer.
?>
<form class="filtre<?php echo $filtre_actif ? ' est-actif' : ''; ?>" method="get" action="<?php echo esc_url( $adresse ); ?>" role="search">
	<label class="screen-reader-text" for="filtre-mot">Rechercher dans les sujets des infolettres</label>
	<input class="filtre__mot" id="filtre-mot" type="search" name="mot" value="<?php echo esc_attr( $mot_choisi ); ?>" placeholder="Rechercher un sujet">

	<div class="filtre__groupe">
		<label class="filtre__titre" for="filtre-annee">Année</label>
		<select class="filtre__liste" id="filtre-annee" name="annee">
			<option value="">Toutes les années</option>
			<?php foreach ( $annees as $annee ) : ?>
				<option value="<?php echo esc_attr( $annee ); ?>" <?php selected( $annee_choisie, $annee ); ?>><?php echo esc_html( $annee ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>

	<div class="filtre__actions">
		<button class="bouton filtre__appliquer" type="submit">Appliquer</button>
		<a class="filtre__effacer" href="<?php echo esc_url( $adresse ); ?>">Effacer les filtres</a>
	</div>
</form>
