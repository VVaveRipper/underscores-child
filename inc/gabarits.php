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
