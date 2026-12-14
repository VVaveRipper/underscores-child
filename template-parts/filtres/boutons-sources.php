<?php
/**
 * Les boutons de source de la page Actualités : SPPCM, FNEEQ et CSN.
 * Chaque bouton est un lien vers la page avec ?source=… ; inc/filtres.php applique le choix.
 * Un clic sur le bouton déjà actif retire le filtre. Le mot et l'année choisis sont conservés.
 * Les sources sont définies dans inc/filtres.php (sppcm_sources_actualites), pas dans l'admin.
 * Styles : sass/pages/_actualites.scss
 */

$categorie = get_category_by_slug( sppcm_slug_actualites() );
if ( is_category() && $categorie ) {
	$adresse = get_category_link( $categorie ); // Sur l'archive : l'adresse de la catégorie.
} else {
	$adresse = get_permalink(); // Sur une Page qui utilise le gabarit Actualités : l'adresse de cette page.
}

$source_choisie = sppcm_choix_du_filtre( 'source' );
$mot_choisi     = sppcm_choix_du_filtre( 'mot' );
$annee_choisie  = absint( sppcm_choix_du_filtre( 'annee' ) );
?>
<nav class="boutons-sources" aria-label="Filtrer les actualités par source">
	<?php foreach ( sppcm_sources_actualites() as $cle => $source ) : ?>
		<?php
		$est_active = ( $source_choisie === $cle ); // Ce bouton est-il la source choisie ?
		if ( ! $est_active && ! sppcm_source_a_des_actualites( $cle ) ) {
			continue; // Aucune actualité de cette source pour l'instant : pas de bouton.
		}
		$lien       = add_query_arg( // Garde le mot et l'année ; change seulement la source.
			array_filter( array(
				'mot'    => $mot_choisi,
				'source' => $est_active ? '' : $cle, // Clic sur le bouton actif : retire le filtre.
				'annee'  => $annee_choisie ? $annee_choisie : '',
			) ),
			$adresse
		);
		?>
		<a class="boutons-sources__bouton<?php echo $est_active ? ' est-active' : ''; ?>" href="<?php echo esc_url( $lien ); ?>"<?php echo $est_active ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $source['nom'] ); ?></a>
	<?php endforeach; ?>
</nav>
