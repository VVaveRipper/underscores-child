<?php
/**
 * Filtre de la page Actualités : lit les choix dans l'adresse
 * (?mot=…&source=…&annee=…) et filtre la requête avant l'affichage.
 *
 * La source d'une actualité n'est pas une catégorie : elle se déduit du fil RSS d'où Feedzy
 * l'a importée (champ feedzy_job, puis l'adresse du fil de cette importation).
 * - fil de fneeq.qc.ca → FNEEQ ;
 * - fil de csn.qc.ca   → CSN ;
 * - pas d'importation  → SPPCM (article écrit à la main).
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

// Adresse de la page d'actualités affichée, sans filtre : l'archive de la catégorie ou la page du gabarit Actualités.
function sppcm_adresse_actualites() {
	return is_category() ? get_category_link( get_queried_object() ) : get_permalink();
}

// Lit un choix du filtre dans l'adresse, nettoyé ; chaîne vide s'il n'y est pas.
function sppcm_choix_du_filtre( $nom ) {
	if ( ! isset( $_GET[ $nom ] ) ) {
		return '';
	}
	return sanitize_text_field( wp_unslash( $_GET[ $nom ] ) );
}

// Les importations Feedzy dont le fil RSS vient du domaine de la source (ex. fneeq.qc.ca).
function sppcm_importations_de_la_source( $domaine ) {
	$importations = get_posts( array( 'post_type' => 'feedzy_imports', 'posts_per_page' => -1, 'fields' => 'ids' ) );
	$trouvees     = array();
	foreach ( $importations as $importation ) {
		if ( preg_match( '#^https?://(www\.)?' . $domaine . '#', get_post_meta( $importation, 'source', true ) ) ) {
			$trouvees[] = $importation;
		}
	}
	return $trouvees;
}

// Condition de requête d'une source : SPPCM = articles écrits au site ; FNEEQ ou CSN = articles importés de son fil RSS.
function sppcm_condition_de_la_source( $cle ) {
	$source = sppcm_sources_actualites()[ $cle ];
	if ( '' === $source['domaine'] ) {
		return array( 'key' => 'feedzy_job', 'compare' => 'NOT EXISTS' );
	}
	$importations = sppcm_importations_de_la_source( $source['domaine'] );
	return array(
		'key'     => 'feedzy_job',
		'value'   => $importations ? $importations : array( 0 ), // Aucun fil pour cette source : aucun article.
		'compare' => 'IN',
	);
}

// Traduit les choix de l'adresse (?source=…&annee=…&mot=…) en arguments de requête.
// Sert à la requête principale de l'archive et au WP_Query du gabarit de page Actualités.
function sppcm_arguments_du_filtre() {
	$arguments = array();

	// Source : seulement une des trois clés connues ; toute autre valeur dans l'adresse est ignorée.
	$source = sppcm_choix_du_filtre( 'source' );
	if ( isset( sppcm_sources_actualites()[ $source ] ) ) {
		$arguments['meta_query'] = array( sppcm_condition_de_la_source( $source ) );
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

// Nom de la source d'une actualité, affiché sur sa carte : le fil RSS d'où elle vient (FNEEQ, CSN), ou SPPCM si elle a été écrite au site.
function sppcm_source_de_l_actualite( $id ) {
	$importation = get_post_meta( $id, 'feedzy_job', true );
	if ( ! $importation ) {
		return 'SPPCM';
	}
	$fil = get_post_meta( $importation, 'source', true ); // Adresse du fil RSS de cette importation.
	foreach ( sppcm_sources_actualites() as $source ) {
		if ( $source['domaine'] && preg_match( '#^https?://(www\.)?' . $source['domaine'] . '#', $fil ) ) {
			return $source['nom'];
		}
	}
	return 'Fil RSS';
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

// Adresse du vrai contenu quand il est hors du site : l'article de la FNEEQ ou de la CSN, ou l'infolettre sur Sway. Vide sinon.
function sppcm_adresse_origine( $id ) {
	$champ = 'infolettre' === get_post_type( $id ) ? 'infolettre_lien' : 'feedzy_item_url';
	return (string) get_post_meta( $id, $champ, true );
}

// Ajoute cette adresse aux suggestions de la recherche (js/RechercheInstantanee.js).
function sppcm_origine_dans_la_recherche() {
	register_rest_field( 'search-result', 'origine', array(
		'get_callback' => function ( $resultat ) {
			return 'post' === $resultat['type'] ? sppcm_adresse_origine( $resultat['id'] ) : '';
		},
	) );
}
add_action( 'rest_api_init', 'sppcm_origine_dans_la_recherche' );

// La page du site d'un contenu externe est vide : on envoie directement au vrai contenu.
function sppcm_rediriger_vers_origine() {
	if ( is_singular( array( 'post', 'infolettre' ) ) && ! is_preview() ) {
		$origine = sppcm_adresse_origine( get_queried_object_id() );
		if ( $origine ) {
			wp_redirect( esc_url_raw( $origine ) );
			exit;
		}
	}
}
add_action( 'template_redirect', 'sppcm_rediriger_vers_origine' );

// Bouton « Consulter » d'une actualité : l'article d'origine dans un nouvel onglet si elle est importée, sinon la page du site.
function sppcm_bouton_consulter( $id ) {
	$origine = sppcm_adresse_origine( $id );
	?>
	<a class="bouton carte__bouton" href="<?php echo esc_url( $origine ? $origine : get_permalink( $id ) ); ?>"<?php echo $origine ? ' target="_blank" rel="noopener"' : ''; ?>>Consulter<span class="screen-reader-text"> : <?php echo esc_html( get_the_title( $id ) ); ?><?php echo $origine ? ' (nouvel onglet)' : ''; ?></span></a>
	<?php
}
