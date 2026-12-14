<?php
/**
 * Bouton « Filtrer » et panneau des filtres de la page Actualités : mot, source et année.
 * Les choix partent dans l'adresse ; inc/filtres.php les applique.
 * Script : js/Filtre.js — Styles : sass/composants/_filtre.scss
 */

$categorie = get_category_by_slug( sppcm_slug_actualites() );
if ( ! $categorie ) { // La catégorie n'existe pas dans cette base de données : pas de filtre.
	return;
}

$adresse        = get_category_link( $categorie );
$sources        = get_categories( array( 'parent' => $categorie->term_id, 'hide_empty' => true ) );
$annees         = sppcm_annees_des_articles( array( 'category_name' => $categorie->slug ) );
$mot_choisi     = sppcm_choix_du_filtre( 'mot' );
$source_choisie = sppcm_choix_du_filtre( 'source' );
$annee_choisie  = absint( sppcm_choix_du_filtre( 'annee' ) );
?>
<form class="filtre" method="get" action="<?php echo esc_url( $adresse ); ?>" role="search" data-js-component="Filtre">
	<label class="screen-reader-text" for="filtre-mot">Rechercher dans les actualités</label>
	<input class="filtre__mot" id="filtre-mot" type="search" name="mot" value="<?php echo esc_attr( $mot_choisi ); ?>" placeholder="Rechercher">

	<button class="bouton filtre__bouton" type="button" aria-expanded="true" aria-controls="filtre-panneau">Filtrer</button>

	<div class="filtre__panneau" id="filtre-panneau">
		<fieldset class="filtre__groupe">
			<legend class="filtre__titre">Source</legend>
			<label class="filtre__option">
				<input type="radio" name="source" value="" <?php checked( $source_choisie, '' ); ?>> Toutes
			</label>
			<?php foreach ( $sources as $source ) : ?>
				<label class="filtre__option">
					<input type="radio" name="source" value="<?php echo esc_attr( $source->slug ); ?>" <?php checked( $source_choisie, $source->slug ); ?>> <?php echo esc_html( $source->name ); ?>
				</label>
			<?php endforeach; ?>
		</fieldset>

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
	</div>
</form>
