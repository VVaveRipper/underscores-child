<?php
/**
 * Trois boutons de la page Actualités : SPPCM, FNEEQ et CSN.
 * Chaque bouton est un lien vers /category/nouvelles/?source=… ; inc/filtres.php applique le choix.
 * Un clic sur le bouton déjà actif retire le filtre. Le mot et l'année choisis sont conservés.
 * Styles : sass/composants/_boutons-sources.scss
 */

$categorie = get_category_by_slug( sppcm_slug_actualites() );
if ( ! $categorie ) { // La catégorie n'existe pas dans cette base de données : pas de boutons.
	return;
}

$adresse        = is_category() ? get_category_link( $categorie ) : get_permalink(); // Sur l'archive : l'adresse de la catégorie ; sur une Page qui utilise le gabarit Actualités : l'adresse de cette page.
$sources        = get_categories( array( 'parent' => $categorie->term_id, 'hide_empty' => false ) ); // Sous-catégories SPPCM, FNEEQ et CSN ; hide_empty = false : les trois boutons restent visibles même sans article.
$source_choisie = sppcm_choix_du_filtre( 'source' );
$mot_choisi     = sppcm_choix_du_filtre( 'mot' );
$annee_choisie  = absint( sppcm_choix_du_filtre( 'annee' ) );
?>
<nav class="boutons-sources" aria-label="Filtrer les actualités par source">
	<?php foreach ( $sources as $source ) : ?>
		<?php
		$est_active = ( $source_choisie === $source->slug ); // Ce bouton est-il la source choisie ?
		$lien       = add_query_arg( // Garde le mot et l'année ; change seulement la source.
			array_filter( array(
				'mot'    => $mot_choisi,
				'source' => $est_active ? '' : $source->slug, // Clic sur le bouton actif : retire le filtre.
				'annee'  => $annee_choisie ? $annee_choisie : '',
			) ),
			$adresse
		);
		?>
		<a class="boutons-sources__bouton<?php echo $est_active ? ' est-active' : ''; ?>" href="<?php echo esc_url( $lien ); ?>"<?php echo $est_active ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $source->name ); ?></a>
	<?php endforeach; ?>
</nav>
