<?php
/**
 * Gabarits des pages intérieures : fonctions communes.
 *
 * - Les pages reçoivent un extrait : il sert d'introduction dans l'en-tête de page.
 * - La rubrique d'une page et ses onglets sont lus dans le menu principal (Apparence › Menus) :
 *   ajouter une page au sous-menu « À propos » lui ajoute un onglet, sans rien coder.
 * - Une page parent vide du menu (ex. : Conditions de travail) mène à son premier onglet.
 *
 * Chargé par functions.php.
 */

add_action( 'init', 'sppcm_extrait_des_pages' ); // Au démarrage de WordPress, appelle la fonction qui active l'extrait des pages.

/**
 * Ajoute la boîte « Extrait » à l'éditeur des pages : l'administrateur y écrit l'introduction de la page.
 */
function sppcm_extrait_des_pages() {
	add_post_type_support( 'page', 'excerpt' ); // Les pages acceptent maintenant un extrait, comme les articles.
}

/**
 * Trouve la rubrique d'une page dans le menu principal et la liste de ses onglets.
 *
 * @param int $id_page Numéro de la page.
 * @return array|null [ 'titre' => titre de la rubrique, 'onglets' => liste de [ 'titre', 'url', 'actif' ] ],
 *                    ou null si la page n'est pas dans un sous-menu.
 */
function sppcm_rubrique_de_la_page( $id_page ) {
	$emplacements = get_nav_menu_locations();                     // Menu choisi pour chaque emplacement du thème (Apparence › Menus › Gérer les emplacements).
	if ( empty( $emplacements['menu-1'] ) ) {                        // Vérifie qu'un menu occupe l'emplacement principal, celui de header.php.
		return null;                                                 // Sans menu principal, aucune page n'a de rubrique.
	}

	$elements = wp_get_nav_menu_items( $emplacements['menu-1'] );   // Tous les liens du menu principal, dans l'ordre choisi dans l'admin.
	if ( ! $elements ) {                                             // Vérifie que le menu contient au moins un lien.
		return null;                                                 // Menu vide : aucune rubrique.
	}

	$element_page = null;                                            // Lien du menu qui mène à la page ; null tant qu'on ne l'a pas trouvé.
	foreach ( $elements as $element ) {                              // Parcourt les liens du menu un par un.
		if ( 'page' === $element->object && (int) $element->object_id === (int) $id_page ) { // Vérifie que ce lien mène bien à notre page.
			$element_page = $element;                                // Garde ce lien.
			break;                                                   // Inutile de chercher plus loin.
		}
	}
	if ( ! $element_page ) {                                         // Vérifie qu'un lien du menu mène à la page.
		return null;                                                 // Page absente du menu : pas de rubrique.
	}

	$id_parent = (int) $element_page->menu_item_parent;             // Lien parent dans le menu ; 0 si la page est au premier niveau.
	if ( 0 === $id_parent ) {                                        // La page est au premier niveau (ex. : Conditions de travail).
		$id_parent = (int) $element_page->ID;                        // Elle est sa propre rubrique : ses onglets sont ses sous-pages.
	}

	$parent  = null;                                                 // Lien de la rubrique ; null tant qu'on ne l'a pas trouvé.
	$onglets = [];                                                   // Liste des onglets à remplir.
	foreach ( $elements as $element ) {                              // Parcourt de nouveau les liens du menu.
		if ( (int) $element->ID === $id_parent ) {                   // Vérifie si ce lien est celui de la rubrique.
			$parent = $element;                                      // Garde le lien de la rubrique, pour son titre.
		}
		if ( (int) $element->menu_item_parent === $id_parent ) {     // Vérifie si ce lien est une sous-page de la rubrique.
			$onglets[] = [                                           // Ajoute un onglet à la liste.
				'titre' => $element->title,                          // Texte de l'onglet : celui du lien dans le menu.
				'url'   => $element->url,                            // Adresse de la sous-page.
				'actif' => 'page' === $element->object && (int) $element->object_id === (int) $id_page, // Vrai si l'onglet est celui de la page affichée.
			];
		}
	}

	if ( ! $parent || ! $onglets ) {                                 // Vérifie que la rubrique existe et qu'elle a au moins une sous-page.
		return null;                                                 // Page seule au premier niveau (ex. : Contact) : pas d'onglets.
	}

	return [                                                         // Renvoie la rubrique trouvée.
		'titre'   => $parent->title,                                 // Titre de la rubrique (ex. : À propos).
		'onglets' => $onglets,                                       // Ses onglets, dans l'ordre du menu.
	];
}

add_action( 'template_redirect', 'sppcm_rediriger_page_parent' ); // Juste avant d'afficher une page, appelle la fonction qui envoie les pages parents vides vers leur premier onglet.

/**
 * Une page parent du menu sans contenu (ex. : Conditions de travail) n'a rien à montrer :
 * on envoie le visiteur vers son premier onglet (ex. : Convention collective).
 * Une page parent qui a du texte dans l'éditeur reste affichée normalement.
 */
function sppcm_rediriger_page_parent() {
	if ( ! is_page() || is_front_page() ) {                          // Vérifie qu'on affiche une page intérieure, pas l'accueil ni un article.
		return;                                                      // Sinon, rien à faire.
	}

	$page = get_queried_object();                                    // La page demandée par le visiteur.
	if ( '' !== trim( $page->post_content ) ) {                      // Vérifie si la page a du contenu dans l'éditeur.
		return;                                                      // Elle a du contenu : on l'affiche.
	}

	$rubrique = sppcm_rubrique_de_la_page( $page->ID );              // Rubrique et onglets de la page, lus dans le menu.
	if ( ! $rubrique ) {                                             // Vérifie que la page a des sous-pages dans le menu.
		return;                                                      // Pas de sous-pages : on affiche la page telle quelle.
	}

	foreach ( $rubrique['onglets'] as $onglet ) {                    // Parcourt les onglets de la rubrique.
		if ( $onglet['actif'] ) {                                    // Vérifie si la page affichée est elle-même un onglet.
			return;                                                  // C'est une sous-page, pas une page parent : on l'affiche.
		}
	}

	wp_safe_redirect( $rubrique['onglets'][0]['url'], 302 );         // Envoie vers le premier onglet ; 302 = temporaire, car le menu peut changer.
	exit;                                                            // Arrête ici : WordPress ne doit rien afficher après la redirection.
}
