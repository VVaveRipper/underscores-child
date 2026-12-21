<?php
/**
 * Accueil · Actualités
 *
 * Maquette mobile : Figma, page Design 2.
 * Section : titre, courte description et carrousel horizontal de cartes.
 * Carte : image, titre, puis la date à gauche et le bouton « Consulter » à droite.
 * Les cartes viennent des 10 derniers articles de la catégorie « Actualités » (slug nouvelles).
 *
 * Styles : sass/accueil/_actualites.scss et sass/composants/_cartes.scss
 */

// Prépare la liste des nouvelles à afficher.
$requete_actualites = new WP_Query( [
	'category_name'  => 'nouvelles', // Slug de la catégorie « Actualités » (pas son nom affiché).
	'posts_per_page' => 10,          // 10 cartes au maximum.
	'no_found_rows'  => true,        // Pas de pagination ici : WordPress n'a pas besoin de compter le total.
] );

$intro_actualites = sppcm_champs_accueil()['actualites_intro'] ?? ''; // Texte d'intro écrit dans l'admin (page d'accueil, champ actualites_intro) ; vide s'il n'est pas rempli.

$categorie_actualites = get_category_by_slug( 'nouvelles' ); // Catégorie « Actualités » (slug nouvelles), la même que l'item « Actualités » du menu ; trouvée par son slug, qui ne change pas d'une BD à l'autre.
$lien_actualites      = $categorie_actualites ? get_category_link( $categorie_actualites ) : home_url( '/' ); // Adresse de la page des actualités ; l'accueil si la catégorie n'existe pas.

$pages_actualites = get_pages( [ 'meta_key' => '_wp_page_template', 'meta_value' => 'template-actualites.php' ] ); // Pages qui utilisent le gabarit Actualités.
if ( $pages_actualites ) {
	$lien_actualites = get_permalink( $pages_actualites[0] ); // Le bouton mène à cette page plutôt qu'à la liste de la catégorie.
}
?>
<section class="accueil-actualites" aria-labelledby="accueil-actualites-titre"><?php // La section ; les lecteurs d'écran l'annoncent avec le titre h2. ?>
	<h2 id="accueil-actualites-titre" class="accueil-actualites__titre">Actualités</h2><?php // Titre de la section. ?>
	<?php if ( $intro_actualites ) : // Vérifie que le texte d'intro a été rempli dans l'admin. ?>
		<p><?php echo esc_html( $intro_actualites ); ?></p><?php // Texte d'intro ; esc_html() neutralise le HTML tapé. ?>
	<?php endif; // Fin du « si le texte d'intro est rempli ». ?>
	
	<?php if ( $requete_actualites->have_posts() ) : // Vérifie qu'il y a au moins une nouvelle avant d'afficher les cartes. ?>
		<div class="accueil-actualites__liste" data-js-component="Carrousel" tabindex="0" aria-label="Carrousel des actualités"><?php // Rangée de cartes ; le JavaScript Carrousel la fera défiler. ?>
			<div class="accueil-actualites__liste__inner">
			<?php while ( $requete_actualites->have_posts() ) : // Début de la boucle : une fois par nouvelle. ?>
				<?php $requete_actualites->the_post(); // Rend la nouvelle « courante » : the_title() et get_the_date() parlent maintenant d'elle. ?>
				<article class="carte" ><?php // Une carte = une nouvelle. ?>
					<span class="carte__source"><?php echo esc_html( sppcm_source_de_l_actualite( get_the_ID() ) ); ?></span><?php // Filigrane : d'où vient l'actualité. ?>
					<?php if ( has_post_thumbnail() ) : // Vérifie si la nouvelle a une image mise en avant. ?>
						<?php the_post_thumbnail( 'medium', [ 'class' => 'carte__image' ] ); // Si oui, affiche son image en taille moyenne, en haut de la carte. ?>
					<?php else : // Cas contraire : la nouvelle n'a pas d'image (c'est le cas des nouvelles importées de la FNEEQ). ?>
						<img class="carte__image carte__image--logo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/cropped-sppcm_logo_rgb.png' ); ?>" alt=""><?php // Affiche le logo SPPCM en image de remplacement ; alt vide car elle est décorative. ?>
					<?php endif; // Fin du choix de l'image. ?>
					<h3 class="carte__titre"><?php the_title(); ?></h3><?php // Titre de la nouvelle, sous l'image. ?>
					<div class="carte__bas"><?php // Ligne du bas de la carte : le Sass y place la date à gauche et le bouton à droite. ?>
						<p class="carte__date"><?php echo esc_html( get_the_date( 'j / n / Y' ) ); ?></p><?php // Date de publication au format de la maquette (ex. 9 / 9 / 2026). ?>
						<a class="bouton carte__bouton" href="<?php the_permalink(); ?>">Consulter<span class="screen-reader-text"> : <?php the_title(); ?></span></a><?php // Lien vers la page complète ; le texte caché dit au lecteur d'écran quelle nouvelle il ouvre. ?>
					</div><?php // Fin de la ligne du bas. ?>
				</article><?php // Fin de la carte. ?>
				
				
			<?php endwhile; // Fin de la boucle : on repart au début avec la nouvelle suivante. ?>
			<a class="bouton accueil-actualite__bouton" href="<?php echo esc_url( $lien_actualites ); ?>">Voir plus<span class="screen-reader-text"> d'actualités</span></a><?php // Bouton au bout du carrousel : mène à la page des actualités ; le texte caché précise la destination au lecteur d'écran. ?>
			</div>
		</div><?php // Fin de la rangée de cartes. ?>
		<?php wp_reset_postdata(); // Remet la page dans son état normal après la boucle. ?>
	<?php else : // Aucune nouvelle trouvée (catégorie vide, renommée ou supprimée) : on affiche l'état d'erreur 404 de la maquette. ?>
		<div class="accueil-actualites__erreur"><?php // Bloc d'erreur, à la place du carrousel. ?>
			<p class="accueil-actualites__erreur-titre">Erreur 404&nbsp;:</p><?php // Grand titre de la maquette ; le Sass le met en majuscules ; l'espace insécable garde le deux-points collé au 404. ?>
			<p class="accueil-actualites__erreur-texte">Aucune actualité à afficher pour le moment.</p><?php // Phrase courte qui explique au visiteur pourquoi la section est vide. ?>
			<a class="bouton accueil-actualites__erreur-bouton" href="<?php echo esc_url( $lien_actualites ); ?>">Voir toutes les actualités</a><?php // Mène à la page des actualités, comme l'item « Actualités » du menu. ?>
		</div><?php // Fin du bloc d'erreur. ?>
	<?php endif; // Fin du choix : les cartes ou le message d'erreur. ?>

</section><?php // Fin de la section Actualités. ?>
