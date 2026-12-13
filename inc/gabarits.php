<?php
/**
 * Fonctions communes aux gabarits des pages intérieures.
 *
 * - Les pages ont un extrait : il sert d'introduction sous le titre.
 * - Les onglets d'une page sont lus dans le menu principal (Apparence > Menus).
 * - Une page parent vide (ex. : Conditions de travail) renvoie vers son premier onglet.
 */

// Active la boîte « Extrait » dans l'éditeur des pages.
function sppcm_extrait_des_pages() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'sppcm_extrait_des_pages' );

/**
 * Trouve la rubrique d'une page dans le menu principal, avec ses onglets.
 * Retourne null si la page n'est pas dans un sous-menu.
 */
function sppcm_rubrique_de_la_page( $id_page ) {
	$emplacements = get_nav_menu_locations();
	if ( empty( $emplacements['menu-1'] ) ) {
		return null;
	}

	$liens = wp_get_nav_menu_items( $emplacements['menu-1'] );
	if ( ! $liens ) {
		return null;
	}

	// Cherche le lien du menu qui mène à la page.
	$lien_page = null;
	foreach ( $liens as $lien ) {
		if ( $lien->object == 'page' && $lien->object_id == $id_page ) {
			$lien_page = $lien;
			break;
		}
	}
	if ( ! $lien_page ) {
		return null;
	}

	// La rubrique est le lien parent. Une page du premier niveau est sa propre rubrique.
	$id_rubrique = $lien_page->menu_item_parent;
	if ( $id_rubrique == 0 ) {
		$id_rubrique = $lien_page->ID;
	}

	$titre   = '';
	$onglets = array();
	foreach ( $liens as $lien ) {
		if ( $lien->ID == $id_rubrique ) {
			$titre = $lien->title;
		}
		if ( $lien->menu_item_parent == $id_rubrique ) {
			$onglets[] = array(
				'titre' => $lien->title,
				'url'   => $lien->url,
				'actif' => ( $lien->object_id == $id_page ),
			);
		}
	}

	if ( ! $titre || ! $onglets ) {
		return null;
	}

	return array(
		'titre'   => $titre,
		'onglets' => $onglets,
	);
}

/**
 * Une page parent sans contenu n'a rien à montrer :
 * on envoie le visiteur vers le premier onglet de sa rubrique.
 */
function sppcm_rediriger_page_parent() {
	if ( ! is_page() || is_front_page() ) {
		return;
	}

	$page = get_queried_object();
	if ( trim( $page->post_content ) != '' ) {
		return;
	}

	$rubrique = sppcm_rubrique_de_la_page( $page->ID );
	if ( ! $rubrique ) {
		return;
	}

	// Si la page est elle-même un onglet, ce n'est pas une page parent.
	foreach ( $rubrique['onglets'] as $onglet ) {
		if ( $onglet['actif'] ) {
			return;
		}
	}

	// 302 (temporaire), parce que le menu peut changer.
	wp_safe_redirect( $rubrique['onglets'][0]['url'], 302 );
	exit;
}
add_action( 'template_redirect', 'sppcm_rediriger_page_parent' );

/**
 * Gabarit Texte : nettoie le texte venu de l'ancien site avant de l'afficher.
 * Styles : sass/pages/_panneau.scss
 */
function sppcm_nettoyer_texte( $contenu ) {
	if ( ! is_page_template( 'page-templates/texte.php' ) ) {
		return $contenu;
	}

	// Retire les styles écrits dans le HTML de l'ancien site (police, taille, couleur, soulignement) : le thème s'en occupe.
	$contenu = preg_replace( '# style="[^"]*"#', '', $contenu );

	// Retire les petites icônes de l'ancien site (PDF, Excel, globe) : elles sont brisées.
	// Le lien qui ne contenait que l'icône devient vide : la ligne suivante le retire.
	$contenu = preg_replace( '#<img [^>]*_mini\.png[^>]*>#', '', $contenu );

	// Retire les liens vides (sans texte) en gardant leur saut de ligne.
	$contenu = preg_replace( '#<a [^>]*>((\s|&nbsp;|\xc2\xa0|<br\s*/?>)*)</a>#', '$1', $contenu );

	// Retire les paragraphes vides, faits seulement d'espaces ou de sauts de ligne.
	$contenu = preg_replace( '#<p>(\s|&nbsp;|\xc2\xa0|<br\s*/?>)*</p>#', '', $contenu );

	// Un paragraphe fait seulement d'un texte en gras devient un intertitre.
	$contenu = preg_replace( '#<p><strong>([^<]+)</strong></p>#', '<p class="texte-page__intertitre"><strong>$1</strong></p>', $contenu );

	// Un numéro de téléphone devient un lien : sur un cellulaire, un toucher lance l'appel.
	$contenu = preg_replace_callback( '/(1 )?\(?(\d{3})\)?[ -](\d{3})-(\d{4})/', 'sppcm_lien_telephone', $contenu );

	return $contenu;
}
add_filter( 'the_content', 'sppcm_nettoyer_texte', 20 );

// Lien tel: d'un numéro trouvé dans le texte : +1, puis les 10 chiffres.
function sppcm_lien_telephone( $numero ) {
	return '<a class="lien-telephone" href="tel:+1' . $numero[2] . $numero[3] . $numero[4] . '">' . $numero[0] . '</a>';
}
