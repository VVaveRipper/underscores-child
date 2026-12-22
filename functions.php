<?php

/**
 * Charge les styles du thème parent et du thème enfant.
 */
function underscores_child_assets() {

    // Style du thème parent
    wp_enqueue_style(
        'underscores-style',
        get_template_directory_uri() . '/style.css'
    );

    // style.css du thème enfant
    wp_enqueue_style(
        'underscores-child-style',
        get_stylesheet_uri(),
        array( 'underscores-style' )
    );

    // CSS compilé depuis Sass
    wp_enqueue_style(
        'underscores-child-main',
        get_stylesheet_directory_uri() . '/css/main.css',
        array( 'underscores-child-style' ),
        // Version = date de la dernière compilation : le navigateur recharge le CSS à chaque changement
        filemtime( get_stylesheet_directory() . '/css/main.css' )
    );
}
add_action( 'wp_enqueue_scripts', 'underscores_child_assets' );


/**
 * Enregistre et charge le script JS principal du thème enfant en tant que module ES natif.
 *
 * Utilise wp_enqueue_script_module() (disponible depuis WordPress 6.5), qui permet
 * d'utiliser directement la syntaxe import/export dans main.js sans bundler (webpack, etc.).
 */
function underscores_child_scripts() {

    wp_enqueue_script_module(
        'underscores-child-main',
        get_stylesheet_directory_uri() . '/js/main.js',
        array(),                // Dépendances de modules (autres modules requis avant celui-ci, si besoin).
        filemtime( get_stylesheet_directory() . '/js/main.js' ) // Version = date de modification : pas de vieux JS en cache
    );
}
add_action( 'wp_enqueue_scripts', 'underscores_child_scripts' );


/**
 * Donne les champs ACF de la page d'accueil.
 *
 * La page d'accueil est celle choisie dans Réglages › Lecture (« Une page statique »).
 * Les sections de template-parts/accueil/ y lisent leurs textes, images et liens.
 *
 * @return array Les champs, ou un tableau vide si aucune page d'accueil n'est choisie.
 */
function sppcm_champs_accueil() {
    $id_accueil = (int) get_option( 'page_on_front' ); // Numéro de la page choisie comme accueil ; 0 si l'accueil affiche les derniers articles.

    if ( ! $id_accueil || ! function_exists( 'get_fields' ) ) { // Vérifie qu'une page d'accueil est choisie et que l'extension ACF est active.
        return [];                                              // Sinon, aucun champ : chaque section affiche son contenu de remplacement.
    }

    return get_fields( $id_accueil ) ?: []; // Tous les champs ACF de la page d'accueil ; tableau vide si elle n'en a aucun.
}


/**
 * Le menu est affiché deux fois dans header.php (barre desktop et panneau mobile).
 * WordPress donne le même id (menu-item-12…) aux éléments des deux listes : on le retire
 * dans le panneau mobile pour éviter les id en double.
 */
function underscores_child_retirer_id_menu_mobile( $id, $item, $args ) {
    if ( isset( $args->menu_id ) && 'primary-menu-mobile' === $args->menu_id ) {
        return '';
    }
    return $id;
}
add_filter( 'nav_menu_item_id', 'underscores_child_retirer_id_menu_mobile', 10, 3 );


/**
 * Un élément du menu qui a un sous-menu n'est plus un lien : il sert seulement à ouvrir son sous-menu.
 */
function sppcm_retirer_lien_parent( $attributs, $element, $args ) {
    if ( 'menu-1' === $args->theme_location && in_array( 'menu-item-has-children', $element->classes, true ) ) {
        unset( $attributs['href'] );
        if ( 'primary-menu' === $args->menu_id ) {
            $attributs['tabindex'] = '0'; // Barre desktop : le sous-menu s'ouvre encore au clavier avec Tab.
        }
    }
    return $attributs;
}
add_filter( 'nav_menu_link_attributes', 'sppcm_retirer_lien_parent', 10, 3 );

require get_stylesheet_directory() . '/inc/filtres.php'; // Filtres des pages Actualités et Infolettres.


require get_stylesheet_directory() . '/inc/gabarits.php'; // Fonctions des gabarits des pages intérieures : extrait des pages, rubriques et onglets.
require get_stylesheet_directory() . '/inc/gabarits-documents.php'; // Fonctions du gabarit Documents : documents d'une page, adresse, date, validation.
require get_stylesheet_directory() . '/inc/comite-executif.php'; // Comité exécutif : taille des photos, titre des membres, colonne Rôle. 

// Zone de widgets du pied de page : l'admin y gère les réseaux sociaux dans Apparence > Widgets.
function sppcm_zones_de_widgets() {
	register_sidebar( array(
		'name'          => 'Pied de page · Réseaux sociaux',
		'id'            => 'pied-de-page-reseaux',
		'description'   => 'Ajoutez le bloc « Icônes de réseaux sociaux » avec les liens du SPPCM.',
		'before_widget' => '<div class="pied-de-page__widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="screen-reader-text">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'sppcm_zones_de_widgets' );


/**
 * [ALTERNATIVE — désactivée] Enregistre et charge main.js via l'API classique wp_enqueue_script().
 *
 * À utiliser pour les équipes qui écrivent leur JS en procédural plutôt qu'en orienté objet
 * (voir l'alternative correspondante dans main.js).
 *
 * Si le projet grandit et que d'autres fichiers JS s'ajoutent, ceux-ci peuvent être enregistrés
 * séparément et déclarés comme dépendances dans le tableau ci-dessous pour garantir leur ordre
 * de chargement avant main.js.
 */
/*
function underscores_child_scripts() {

    wp_enqueue_script(
        'main',
        get_stylesheet_directory_uri() . '/js/main.js',
        array(),
        '1.0.0',
        array( 'strategy' => 'defer' )
    );
}
add_action( 'wp_enqueue_scripts', 'underscores_child_scripts' );
*/

?>