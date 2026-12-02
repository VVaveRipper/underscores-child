<?php
/**
 * Gabarit « Documents » : fonctions qui préparent les documents d'une page.
 *
 * Un document est une entrée du type de contenu ACF « document » (Documents dans l'admin).
 * Il apparaît sur la page dont le slug est celui de sa rubrique :
 * un document de la rubrique « Régie interne » (slug regie-interne) s'affiche sur la page Régie interne.
 *
 * Champs ACF du document (groupe « Document ») :
 * document_fichier (Fichier), document_lien (URL), document_date (Mise à jour),
 * document_description (Description), document_section (Section), document_vedette (Mettre en avant).
 *
 * Chargé par functions.php ; utilisé par page-templates/documents.php et template-parts/page/document-*.php.
 */

/**
 * Range les documents d'une page : ceux mis en avant d'un côté, les autres par section.
 *
 * @param int $id_page Numéro de la page.
 * @return array [ 'vedettes' => liste de documents, 'sections' => [ titre de la section => liste de documents ] ].
 */
function sppcm_documents_de_la_page( $id_page ) {
	$requete = new WP_Query( [                                       // Prépare la liste des documents de la page.
		'post_type'      => 'document',                              // Seulement les entrées du type « Document ».
		'posts_per_page' => -1,                                      // Tous les documents, sans limite.
		'orderby'        => [ 'menu_order' => 'ASC', 'title' => 'ASC' ], // Ordre choisi dans l'admin, puis ordre alphabétique.
		'no_found_rows'  => true,                                    // Pas de pagination : WordPress n'a pas besoin de compter le total.
		'tax_query'      => [                                        // Filtre par rubrique.
			[
				'taxonomy' => 'rubrique',                            // La taxonomie des rubriques de documents.
				'field'    => 'slug',                                // On compare le slug de la rubrique…
				'terms'    => get_post_field( 'post_name', $id_page ), // …à celui de la page (ex. : regie-interne).
			],
		],
	] );

	$vedettes = [];                                                  // Documents mis en avant (ex. : la convention en vigueur).
	$sections = [];                                                  // Autres documents, rangés par titre de section.
	foreach ( $requete->posts as $document ) {                       // Parcourt les documents un par un.
		if ( get_field( 'document_vedette', $document->ID ) ) {      // Vérifie si le document est mis en avant.
			$vedettes[] = $document;                                 // Il ira dans la grande carte, en haut de la page.
			continue;                                                // Passe au document suivant.
		}
		$titre_section                = trim( (string) get_field( 'document_section', $document->ID ) ); // Section écrite dans l'admin ; vide si aucune.
		$sections[ $titre_section ][] = $document;                   // Ajoute le document à sa section.
	}

	if ( isset( $sections[''] ) ) {                                  // Vérifie s'il y a des documents sans section.
		$sans_section = $sections[''];                               // Garde ces documents de côté.
		unset( $sections[''] );                                      // Retire la section sans titre.
		$titre_defaut = $vedettes ? 'Autres documents' : 'Documents'; // Titre donné à ces documents, selon qu'il y a une carte mise en avant ou non.
		$sections     = [ $titre_defaut => $sans_section ] + $sections; // Les place en premier, sous ce titre.
	}

	return [                                                         // Renvoie les documents rangés.
		'vedettes' => $vedettes,                                     // Documents de la grande carte.
		'sections' => $sections,                                     // Sections et leurs documents.
	];
}

/**
 * Adresse d'un document : son fichier téléversé, sinon son lien vers un autre site.
 *
 * @param int $id_document Numéro du document.
 * @return array [ 'url' => adresse ou chaîne vide, 'externe' => vrai si le document est sur un autre site ].
 */
function sppcm_adresse_document( $id_document ) {
	$fichier = get_field( 'document_fichier', $id_document );       // Fichier téléversé (tableau ACF), ou rien.
	if ( ! empty( $fichier['url'] ) ) {                              // Vérifie qu'un fichier est téléversé.
		return [ 'url' => $fichier['url'], 'externe' => false ];     // Le fichier du site.
	}

	$lien = (string) get_field( 'document_lien', $id_document );    // Lien écrit dans l'admin, ou chaîne vide.
	return [                                                         // Renvoie le lien.
		'url'     => $lien,                                          // Adresse du document.
		'externe' => '' !== $lien && ! str_starts_with( $lien, home_url() ), // Vrai si le lien mène hors du site (ex. : FNEEQ).
	];
}

/**
 * Date de mise à jour d'un document, prête à afficher.
 *
 * @param int $id_document Numéro du document.
 * @return array|null [ 'iso' => 2025-03-04, 'texte' => 4 mars 2025 ], ou null sans date.
 */
function sppcm_date_document( $id_document ) {
	$valeur = get_field( 'document_date', $id_document );           // Date choisie dans l'admin, au format 20250304 (Ymd).
	$date   = $valeur ? DateTime::createFromFormat( 'Ymd', $valeur ) : false; // Transforme le texte en date ; false s'il est vide ou mal formé.
	if ( ! $date ) {                                                 // Vérifie qu'une date est remplie.
		return null;                                                 // Pas de date à afficher.
	}

	return [                                                         // Renvoie la date sous deux formes.
		'iso'   => $date->format( 'Y-m-d' ),                         // Pour l'attribut datetime de <time>.
		'texte' => date_i18n( 'j F Y', $date->getTimestamp() ),      // En français, pour le lecteur (ex. : 4 mars 2025).
	];
}

add_filter( 'acf/validate_value/name=document_lien', 'sppcm_valider_fichier_ou_lien', 10, 2 ); // Quand l'admin enregistre un document, vérifie qu'il a un fichier ou un lien.

/**
 * Refuse un document qui n'a ni fichier ni lien : il n'y aurait rien à télécharger.
 *
 * @param bool|string $valide Résultat de la validation jusqu'ici.
 * @param mixed       $lien   Valeur du champ Lien.
 * @return bool|string true si tout va bien, sinon le message affiché à l'administrateur.
 */
function sppcm_valider_fichier_ou_lien( $valide, $lien ) {
	if ( true !== $valide || '' !== trim( (string) $lien ) ) {      // Vérifie si le champ a déjà une erreur ou si un lien est rempli.
		return $valide;                                              // Rien de plus à vérifier.
	}

	$champ_fichier = acf_get_field( 'document_fichier' );           // Réglages du champ Fichier, pour connaître sa clé.
	$fichier       = $champ_fichier ? wp_unslash( $_POST['acf'][ $champ_fichier['key'] ] ?? '' ) : ''; // Fichier choisi dans le formulaire ; ACF a déjà vérifié le jeton de sécurité.

	return '' === $fichier ? 'Ajoutez un fichier ou un lien vers le document.' : true; // Message si les deux sont vides.
}
