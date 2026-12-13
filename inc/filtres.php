<?php
/**
 * Filtres des pages Actualités et Infolettres : lit les choix dans l'adresse
 * (?mot=…&source=…&annee=…) et filtre la requête principale avant l'affichage.
 * Panneaux : template-parts/filtres/ — Script : js/Filtre.js
 */

// Slug de la catégorie parent des actualités (la même que l'item « Actualités » du menu) ; un seul endroit à changer.
function sppcm_slug_actualites() {
	return 'nouvelles';
}

// Traduit les choix de l'adresse (?source=…&annee=…&mot=…) en arguments de requête.
// Sert à la requête principale (archive) et au WP_Query du gabarit de page Actualités.
function sppcm_arguments_du_filtre() {
	$arguments = array();

	$source = sppcm_choix_du_filtre( 'source' );
	if ( $source && term_exists( $source, 'category' ) ) { // term_exists() ignore une source inventée dans l'adresse.
		$arguments['tax_query'] = array(
			array(
				'taxonomy' => 'category',
				'field'    => 'slug',
				'terms'    => $source,
			),
		);
	}

	$annee = absint( sppcm_choix_du_filtre( 'annee' ) );
	if ( $annee ) {
		$arguments['year'] = $annee;
	}

	$mot = sppcm_choix_du_filtre( 'mot' );
	if ( $mot ) {
		$arguments['s']       = $mot;
		$arguments['orderby'] = 'date'; // Garde l'ordre par date, pas par pertinence.
	}

	return $arguments;
}

// Filtre la requête principale des pages Actualités et Infolettres.
function sppcm_filtrer_archives( $requete ) {
	// Seulement la requête principale du site public, pas l'admin ni les WP_Query des sections.
	if ( is_admin() || ! $requete->is_main_query() ) {
		return;
	}

	// Page Actualités : la catégorie parent des actualités.
	if ( $requete->is_category( sppcm_slug_actualites() ) ) {
		$requete->set( 'posts_per_page', 10 ); // Dix cartes par page.
		foreach ( sppcm_arguments_du_filtre() as $cle => $valeur ) {
			$requete->set( $cle, $valeur );
		}
	}

	// Page Infolettres : à compléter à l'étape 2.
}
add_action( 'pre_get_posts', 'sppcm_filtrer_archives' );

// Lit un choix du filtre dans l'adresse, nettoyé ; chaîne vide s'il n'y est pas.
function sppcm_choix_du_filtre( $nom ) {
	if ( ! isset( $_GET[ $nom ] ) ) {
		return '';
	}
	return sanitize_text_field( wp_unslash( $_GET[ $nom ] ) );
}

// Les années qui ont au moins un article, de la plus récente à la plus ancienne.
function sppcm_annees_des_articles( $args ) {
	$articles = get_posts( array_merge( $args, array( 'posts_per_page' => -1 ) ) );
	$annees   = array();
	foreach ( $articles as $article ) {
		$annees[ get_the_date( 'Y', $article ) ] = true;
	}
	return array_keys( $annees );
}
