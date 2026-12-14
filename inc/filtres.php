<?php
/**
 * Filtre de la page Actualités : lit les choix dans l'adresse
 * (?mot=…&source=…&annee=…) et filtre la requête avant l'affichage.
 *
 * La source d'une actualité n'est pas une catégorie : elle se déduit du champ personnalisé
 * feedzy_item_url, l'adresse d'origine que Feedzy garde pour chaque article importé.
 * - adresse de fneeq.qc.ca → FNEEQ ;
 * - adresse de csn.qc.ca   → CSN ;
 * - pas de champ           → SPPCM (article écrit à la main).
 *
 * Gabarit : category-nouvelles.php — Boutons et formulaire : template-parts/filtres/
 */

// Slug de la catégorie parent des actualités ; un seul endroit à changer.
function sppcm_slug_actualites() {
	return 'nouvelles';
}

// Les trois sources : clé dans l'adresse (?source=…), nom du bouton et adresse d'origine attendue.
function sppcm_sources_actualites() {
	return array(
		'sppcm' => array( 'nom' => 'SPPCM', 'domaine' => '' ), // Pas d'adresse d'origine : écrit au SPPCM.
		'fneeq' => array( 'nom' => 'FNEEQ', 'domaine' => 'fneeq\.qc\.ca' ),
		'csn'   => array( 'nom' => 'CSN', 'domaine' => 'csn\.qc\.ca' ),
	);
}

// Lit un choix du filtre dans l'adresse, nettoyé ; chaîne vide s'il n'y est pas.
function sppcm_choix_du_filtre( $nom ) {
	if ( ! isset( $_GET[ $nom ] ) ) {
		return '';
	}
	return sanitize_text_field( wp_unslash( $_GET[ $nom ] ) );
}

// Traduit les choix de l'adresse (?source=…&annee=…&mot=…) en arguments de requête.
// Sert à la requête principale de l'archive et au WP_Query du gabarit de page Actualités.
function sppcm_arguments_du_filtre() {
	$arguments = array();
	$sources   = sppcm_sources_actualites();

	// Source : seulement une des trois clés connues ; toute autre valeur dans l'adresse est ignorée.
	$source = sppcm_choix_du_filtre( 'source' );
	if ( isset( $sources[ $source ] ) ) {
		if ( '' === $sources[ $source ]['domaine'] ) {
			// SPPCM : les articles sans adresse d'origine Feedzy.
			$arguments['meta_query'] = array(
				array(
					'key'     => 'feedzy_item_url',
					'compare' => 'NOT EXISTS',
				),
			);
		} else {
			// FNEEQ ou CSN : l'adresse d'origine commence par ce domaine (avec ou sans « www. »).
			$arguments['meta_query'] = array(
				array(
					'key'     => 'feedzy_item_url',
					'value'   => '^https?://(www\.)?' . $sources[ $source ]['domaine'],
					'compare' => 'REGEXP',
				),
			);
		}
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

// Filtre la requête principale de la page Actualités.
function sppcm_filtrer_archives( $requete ) {
	// Seulement la requête principale du site public, pas l'admin ni les WP_Query des sections.
	if ( is_admin() || ! $requete->is_main_query() ) {
		return;
	}

	// Page Actualités : la catégorie parent des actualités.
	if ( ! $requete->is_category( sppcm_slug_actualites() ) ) {
		return;
	}

	$requete->set( 'posts_per_page', 9 ); // Neuf cartes par page.
	foreach ( sppcm_arguments_du_filtre() as $cle => $valeur ) {
		$requete->set( $cle, $valeur );
	}
}
add_action( 'pre_get_posts', 'sppcm_filtrer_archives' );

// Vrai si la source (sppcm, fneeq ou csn) a au moins une actualité ; sert à cacher un bouton qui mènerait à une liste vide.
function sppcm_source_a_des_actualites( $cle ) {
	$source = sppcm_sources_actualites()[ $cle ];
	if ( '' === $source['domaine'] ) {
		$condition = array( 'key' => 'feedzy_item_url', 'compare' => 'NOT EXISTS' );
	} else {
		$condition = array( 'key' => 'feedzy_item_url', 'value' => '^https?://(www\.)?' . $source['domaine'], 'compare' => 'REGEXP' );
	}

	$requete = new WP_Query( array(
		'category_name'  => sppcm_slug_actualites(),
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_query'     => array( $condition ),
	) );
	return $requete->have_posts();
}

// Nom de la source d'une actualité, affiché sur sa carte : SPPCM, FNEEQ, CSN ou le site du média d'origine.
function sppcm_source_de_l_actualite( $id ) {
	$adresse = get_post_meta( $id, 'feedzy_item_url', true );
	if ( ! $adresse ) {
		return 'SPPCM'; // Pas d'adresse d'origine : écrit au SPPCM.
	}
	foreach ( sppcm_sources_actualites() as $source ) {
		if ( $source['domaine'] && preg_match( '#^https?://(www\.)?' . $source['domaine'] . '#', $adresse ) ) {
			return $source['nom'];
		}
	}
	return preg_replace( '/^www\./', '', wp_parse_url( $adresse, PHP_URL_HOST ) ); // Un média : son nom de domaine (ex. ledevoir.com).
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
