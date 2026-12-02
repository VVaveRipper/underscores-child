<?php
/**
 * Fonctions du gabarit Documents.
 *
 * Un document (menu « Documents » de l'admin) s'affiche sur la page dont le slug
 * est celui de sa rubrique. Ex. : rubrique « regie-interne » -> page Régie interne.
 * Champs ACF : document_fichier, document_lien, document_date,
 * document_description, document_section, document_vedette.
 */

/**
 * Retourne les documents d'une page :
 * 'vedettes' (mis en avant) et 'sections' (titre de section => documents).
 */
function sppcm_documents_de_la_page( $id_page ) {
	$requete = new WP_Query( array(
		'post_type'      => 'document',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'tax_query'      => array(
			array(
				'taxonomy' => 'rubrique',
				'field'    => 'slug',
				'terms'    => get_post_field( 'post_name', $id_page ),
			),
		),
	) );

	$vedettes     = array();
	$sans_section = array();
	$sections     = array();

	foreach ( $requete->posts as $document ) {
		$section = trim( (string) get_field( 'document_section', $document->ID ) );

		if ( get_field( 'document_vedette', $document->ID ) ) {
			$vedettes[] = $document;
		} elseif ( $section == '' ) {
			$sans_section[] = $document;
		} else {
			$sections[ $section ][] = $document;
		}
	}

	// Les documents sans section passent en premier.
	if ( $sans_section ) {
		$titre    = $vedettes ? 'Autres documents' : 'Documents';
		$sections = array_merge( array( $titre => $sans_section ), $sections );
	}

	return array(
		'vedettes' => $vedettes,
		'sections' => $sections,
	);
}

/**
 * Adresse d'un document : son fichier, sinon son lien.
 * 'externe' est vrai quand le lien mène vers un autre site.
 */
function sppcm_adresse_document( $id_document ) {
	$fichier = get_field( 'document_fichier', $id_document );
	if ( $fichier ) {
		return array( 'url' => $fichier['url'], 'externe' => false );
	}

	$lien    = get_field( 'document_lien', $id_document );
	$externe = $lien && strpos( $lien, home_url() ) !== 0;

	return array( 'url' => $lien, 'externe' => $externe );
}

/**
 * Date de mise à jour d'un document, ou null.
 * ACF la donne au format 20250304 (Ymd).
 */
function sppcm_date_document( $id_document ) {
	$valeur = get_field( 'document_date', $id_document );
	if ( ! $valeur ) {
		return null;
	}

	$temps = strtotime( $valeur );
	return array(
		'iso'   => date( 'Y-m-d', $temps ),
		'texte' => date_i18n( 'j F Y', $temps ),
	);
}

/**
 * Dans l'admin, refuse un document qui n'a ni fichier ni lien.
 */
function sppcm_valider_fichier_ou_lien( $valide, $lien ) {
	if ( $valide !== true || trim( (string) $lien ) != '' ) {
		return $valide;
	}

	$champ_fichier = acf_get_field( 'document_fichier' );
	$fichier       = '';
	if ( $champ_fichier && isset( $_POST['acf'][ $champ_fichier['key'] ] ) ) {
		$fichier = $_POST['acf'][ $champ_fichier['key'] ];
	}

	if ( $fichier == '' ) {
		return 'Ajoutez un fichier ou un lien vers le document.';
	}
	return true;
}
add_filter( 'acf/validate_value/name=document_lien', 'sppcm_valider_fichier_ou_lien', 10, 2 );
