<?php
/**
 * Filtre des actualités : la source (boutons), un mot et l'année.
 * Les choix partent dans l'adresse (?mot=…&source=…&annee=…) ; inc/filtres.php les applique.
 * Sert à category-nouvelles.php et à template-actualites.php.
 * Styles : sass/composants/_filtre.scss
 */

$adresse        = sppcm_adresse_actualites();
$annees         = sppcm_annees_des_articles( array( 'category_name' => sppcm_slug_actualites() ) );
$source_choisie = sppcm_choix_du_filtre( 'source' );
$annee_choisie  = absint( sppcm_choix_du_filtre( 'annee' ) );
$filtre_actif   = $source_choisie || $annee_choisie || sppcm_choix_du_filtre( 'mot' ); // Un choix est fait : on peut l'effacer.
?>
<form class="filtre<?php echo $filtre_actif ? ' est-actif' : ''; ?>" method="get" action="<?php echo esc_url( $adresse ); ?>" role="search">
	<?php get_template_part( 'template-parts/filtres/boutons-sources' ); ?>

	<?php if ( $source_choisie ) : // Garde la source choisie quand on applique le mot ou l'année. ?>
		<input type="hidden" name="source" value="<?php echo esc_attr( $source_choisie ); ?>">
	<?php endif; ?>

	<label class="screen-reader-text" for="filtre-mot">Rechercher dans les actualités</label>
	<input class="filtre__mot" id="filtre-mot" type="search" name="mot" value="<?php echo esc_attr( sppcm_choix_du_filtre( 'mot' ) ); ?>" placeholder="Rechercher">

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
