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