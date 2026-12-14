<?php
/*
Template Name: template-actualites
Template Post Type: post, page, article, infolettre
 * Styles : sass/template-actualites.scss
*/

// Votre code ici

get_header();
?>

<main id="template-actualites" class="actualites">  
    <?php
	$page_actualites = get_query_var( 'paged' );
if ( ! $page_actualites ) {
	$page_actualites = 1;
}
 get_template_part( 'template-parts/page/entete' );
    // while ( have_posts() ) :
    //     the_post();
    //     // the_title( '<h1 class="entry-title">', '</h1>' );
    //     // the_content();
    // endwhile;

    $requete_actualites = new WP_Query( array_merge( [
        'category_name'  => 'nouvelles', // Slug de la catégorie « Actualités », comme dans la liste de l'accueil.
        'posts_per_page' => 10,           // Dix articles les plus récents.
        'paged'          => $page_actualites,      // Page de la pagination, pour que les boutons « Précédent » et « Suivant » fonctionnent.
    ], sppcm_arguments_du_filtre() ) ); // Ajoute les choix du filtre lus dans l'adresse (source, année, mot).

$intro_actualites = sppcm_champs_accueil()['actualites_intro'] ?? ''; // Texte d'intro écrit dans l'admin (page d'accueil, champ actualites_intro) ; vide s'il n'est pas rempli.

$categorie_actualites = get_category_by_slug( 'nouvelles' ); // Catégorie « Actualités », la même que l'item « Actualités » du menu ; trouvée par son slug, qui ne change pas d'une BD à l'autre.
$lien_actualites      = $categorie_actualites ? get_category_link( $categorie_actualites ) : home_url( '/' ); // Adresse de la page des actualités ; l'accueil si la catégorie n'existe pas.
?>

<section class="accueil-actualites" aria-labelledby="accueil-actualites-titre"><?php // La section ; les lecteurs d'écran l'annoncent avec le titre h2. ?>
	<h2 id="accueil-actualites-titre" class="accueil-actualites__titre">Actualités</h2><?php // Titre de la section. ?>
	<?php if ( $intro_actualites ) : // Vérifie que le texte d'intro a été rempli dans l'admin. ?>
		<p><?php echo esc_html( $intro_actualites ); ?></p><?php // Texte d'intro ; esc_html() neutralise le HTML tapé. ?>
	<?php endif; // Fin du « si le texte d'intro est rempli ». ?>

	<?php get_template_part( 'template-parts/filtres/boutons-sources' ); // Trois boutons : SPPCM, FNEEQ, CSN. ?>

	
	<?php if ( $requete_actualites->have_posts() ) : // Vérifie qu'il y a au moins une nouvelle avant d'afficher les cartes. ?>
		<div class="accueil-actualites__liste"><?php // Rangée de cartes ; le JavaScript Carrousel la fera défiler. ?>

			<?php while ( $requete_actualites->have_posts() ) : // Début de la boucle : une fois par nouvelle. ?>
				<?php $requete_actualites->the_post(); // Rend la nouvelle « courante » : the_title() et get_the_date() parlent maintenant d'elle. ?>
				
				<article class="carte" ><?php // Une carte = une nouvelle. ?>
				<span class="carte__source"><?php echo esc_html( sppcm_source_de_l_actualite( get_the_ID() ) ); ?></span><?php // Filigrane : d'où vient l'actualité. ?>
				<a href="<?php the_permalink(); ?>"><span class="screen-reader-text"> : <?php the_title(); ?></span>
					<?php if ( has_post_thumbnail() ) : // Vérifie si la nouvelle a une image mise en avant. ?>
						<?php the_post_thumbnail( 'medium', [ 'class' => 'carte__image' ] ); // Si oui, affiche son image en taille moyenne, en haut de la carte. ?>
					<?php else : // Cas contraire : la nouvelle n'a pas d'image (c'est le cas des nouvelles importées de la FNEEQ). ?>
						<img class="carte__image carte__image--logo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/cropped-sppcm_logo_rgb.png' ); ?>" alt=""><?php // Affiche le logo SPPCM en image de remplacement ; alt vide car elle est décorative. ?>
					<?php endif; // Fin du choix de l'image. ?>
					<h3 class="carte__titre"><?php the_title(); ?></h3><?php // Titre de la nouvelle, sous l'image. ?> 
					
						<p class="carte__date"><?php echo esc_html( get_the_date( 'j / n / Y' ) ); ?></p><?php // Date de publication au format de la maquette (ex. 9 / 9 / 2026). ?>
						<p id="voir-page">Voir page</p>
						<a class="bouton carte__bouton" href="<?php the_permalink(); ?>">Voir page<span class="screen-reader-text"> : <?php the_title(); ?></span></a><?php // Lien vers la page complète ; le texte caché dit au lecteur d'écran quelle nouvelle il ouvre. ?>
				
				</a>
				</article><?php // Fin de la carte. ?>
				
				
			<?php endwhile; // Fin de la boucle : on repart au début avec la nouvelle suivante. ?>

		</div><?php // Fin de la rangée de cartes. ?>

				<?php
$pagination = paginate_links( array(
	'total'     => $requete_actualites->max_num_pages,
	'current'   => $page_actualites,
	'prev_text' => 'Précédent',
	'next_text' => 'Prochain',
	'type'      => 'list',
) );
?>
<?php if ( $pagination ) : ?>
<nav class="pagination" aria-label="Pages des actualités"><?php echo $pagination; ?></nav>

<?php endif; ?>
		<?php wp_reset_postdata(); // Remet la page dans son état normal après la boucle. ?>
	<?php else : // Aucune nouvelle trouvée (catégorie vide, renommée ou supprimée) : on affiche l'état d'erreur 404 de la maquette. ?>
		<div class="accueil-actualites__erreur"><?php // Bloc d'erreur, à la place du carrousel. ?>
			<p class="accueil-actualites__erreur-titre">Erreur 404&nbsp;:</p><?php // Grand titre de la maquette ; le Sass le met en majuscules ; l'espace insécable garde le deux-points collé au 404. ?>
			<p class="accueil-actualites__erreur-texte">Aucune actualité à afficher pour le moment.</p><?php // Phrase courte qui explique au visiteur pourquoi la section est vide. ?>
			<a class="bouton accueil-actualites__erreur-bouton" href="<?php echo esc_url( $lien_actualites ); ?>">Voir toutes les actualités</a><?php // Mène à la page des actualités, comme l'item « Actualités » du menu. ?>
		</div><?php // Fin du bloc d'erreur. ?>
	<?php endif; // Fin du choix : les cartes ou le message d'erreur. ?>

</section><?php // Fin de la section Actualités. ?>


</main>

<?php
get_footer();