<?php
/**
 * Template Name: Comité exécutif
 */
get_header();
$membres = new WP_Query( array(
    'post_type'      => 'membre',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
) );
?>
<main id="primary" class="site-main page-interieure">
    <?php get_template_part( 'template-parts/page/entete' ); ?>
    <div class="panneau fond-dominant">
        <ul class="comite-executif__grille">
            <?php while ( $membres->have_posts() ) : $membres->the_post(); ?>
                <?php get_template_part( 'template-parts/page/carte-membre' ); ?>
            <?php endwhile; ?>
        </ul>
        <?php wp_reset_postdata(); ?>
    </div>
</main>
<?php 
get_footer();
?>

<?php 
/** 
 * Comité exécutif : taille des photos, titre des membres et colonne Rôle dans l'admin. 
 */ 
 
// Photos des membres au format portrait 3:4, recadrées (US006). 
add_image_size( 'photo-membre', 600, 800, true ); 
 
// Le titre d'un membre = son prénom et son nom. 
function sppcm_titre_membre( $id_membre ) { 
	if ( get_post_type( $id_membre ) != 'membre' ) { 
		return; 
	} 
	$titre = trim( get_field( 'membre_prenom', $id_membre ) . ' ' . get_field( 'membre_nom', $id_membre ) ); 
	// Titre déjà à jour (ex. : on a seulement changé le rôle) : rien à enregistrer. 
	if ( $titre == get_post_field( 'post_title', $id_membre ) ) { 
		return; 
	} 
	wp_update_post( array( 'ID' => $id_membre, 'post_title' => $titre ) ); 
} 
add_action( 'acf/save_post', 'sppcm_titre_membre', 20 ); 
 
// Colonne « Rôle » dans la liste des membres. 
function sppcm_colonnes_membre( $colonnes ) { 
	$colonnes['role'] = 'Rôle'; 
	return $colonnes; 
} 
add_filter( 'manage_membre_posts_columns', 'sppcm_colonnes_membre' ); 
 
function sppcm_colonne_role( $colonne, $id_membre ) { 
	if ( $colonne == 'role' ) { 
		echo esc_html( get_field( 'membre_role', $id_membre ) ); 
	} 
} 
add_action( 'manage_membre_posts_custom_column', 'sppcm_colonne_role', 10, 2 ); 