<?php
/**
 * Page Actualités : l'archive de la catégorie de slug « nouvelles ».
 *
 * WordPress choisit ce gabarit tout seul pour /category/nouvelles/ (category-{slug}.php).
 * La requête principale est déjà filtrée par inc/filtres.php (?mot=…&source=…&annee=…) :
 * la boucle ci-dessous n'a rien à savoir du filtre.
 *
 * Filtre : template-parts/filtres/filtre-actualites.php
 * Styles : sass/pages/template-actualites.scss
 */

get_header(); // Affiche l'en-tête du site (header.php).

$intro_actualites = sppcm_champs_accueil()['actualites_intro'] ?? ''; // Texte d'intro écrit dans l'admin (page d'accueil, champ actualites_intro) ; vide s'il n'est pas rempli.
$lien_actualites  = get_category_link( get_queried_object() ); // Adresse de base de la page, sans filtre ni numéro de page.
?>

<main id="template-actualites" class="actualites"><?php // L'id garde les styles de sass/pages/template-actualites.scss. ?>
	<?php get_template_part( 'template-parts/accueil/hero' ); // Héro de la page. ?>

	<section class="accueil-actualites" aria-labelledby="accueil-actualites-titre"><?php // La section ; les lecteurs d'écran l'annoncent avec le titre h2. ?>
		<h2 id="accueil-actualites-titre" class="accueil-actualites__titre">Actualités</h2><?php // Titre de la section. ?>
		<?php if ( $intro_actualites ) : // Vérifie que le texte d'intro a été rempli dans l'admin. ?>
			<p><?php echo esc_html( $intro_actualites ); ?></p><?php // Texte d'intro ; esc_html() neutralise le HTML tapé. ?>
		<?php endif; // Fin du « si le texte d'intro est rempli ». ?>

		<?php get_template_part( 'template-parts/filtres/boutons-sources' ); // Trois boutons : SPPCM, FNEEQ, CSN. ?>

		<?php get_template_part( 'template-parts/filtres/filtre-actualites' ); // Bouton « Filtrer » et panneau : mot, source, année. ?>

		<?php if ( have_posts() ) : // Il reste au moins une nouvelle après le filtre : on affiche les cartes. ?>
			<div class="accueil-actualites__liste"><?php // Rangée de cartes. ?>
				<?php while ( have_posts() ) : // Début de la boucle : une fois par nouvelle de cette page. ?>
					<?php the_post(); // Rend la nouvelle « courante » : the_title() et get_the_date() parlent maintenant d'elle. ?>
					<article class="carte"><?php // Une carte = une nouvelle. ?>
						<span class="carte__source"><?php echo esc_html( sppcm_source_de_l_actualite( get_the_ID() ) ); ?></span><?php // Filigrane : d'où vient l'actualité. ?>
						<?php if ( has_post_thumbnail() ) : // Vérifie si la nouvelle a une image mise en avant. ?>
							<?php the_post_thumbnail( 'medium', [ 'class' => 'carte__image' ] ); // Si oui, affiche son image en taille moyenne. ?>
						<?php else : // Pas d'image (cas des nouvelles importées de la FNEEQ). ?>
							<img class="carte__image carte__image--logo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/cropped-sppcm_logo_rgb.png' ); ?>" alt=""><?php // Logo SPPCM en image de remplacement ; alt vide car elle est décorative. ?>
						<?php endif; // Fin du choix de l'image. ?>
						<h3 class="carte__titre"><?php the_title(); ?></h3><?php // Titre de la nouvelle. ?>
						<p class="carte__date"><?php echo esc_html( get_the_date( 'j / n / Y' ) ); ?></p><?php // Date au format de la maquette (ex. 9 / 9 / 2026). ?>
						<a class="bouton carte__bouton" href="<?php the_permalink(); ?>">Consulter<span class="screen-reader-text"> : <?php the_title(); ?></span></a><?php // Lien vers la page complète ; le texte caché dit au lecteur d'écran quelle nouvelle il ouvre. ?>
					</article><?php // Fin de la carte. ?>
				<?php endwhile; // Fin de la boucle. ?>
			</div><?php // Fin de la rangée de cartes. ?>

			<?php
			the_posts_pagination( // Liens vers les autres pages ; WordPress recopie ?mot=…&source=…&annee=… sur chaque lien.
				array(
					'mid_size'           => 1,                    // Un numéro de page de chaque côté de la page actuelle.
					'prev_text'          => 'Précédent',          // Texte du lien vers la page précédente.
					'next_text'          => 'Suivant',            // Texte du lien vers la page suivante.
					'screen_reader_text' => 'Pages d\'actualités', // Titre caché de la pagination, pour le lecteur d'écran.
				)
			);
			?>
		<?php else : // Aucune nouvelle ne correspond aux choix du filtre. ?>
			<div class="accueil-actualites__erreur"><?php // Bloc d'erreur, à la place des cartes. ?>
				<p class="accueil-actualites__erreur-titre">Aucun résultat</p><?php // Titre quand le filtre ne trouve rien. ?>
				<p class="accueil-actualites__erreur-texte">Aucune actualité ne correspond à votre recherche.</p><?php // Explique pourquoi la liste est vide. ?>
				<a class="bouton accueil-actualites__erreur-bouton" href="<?php echo esc_url( $lien_actualites ); ?>">Voir toutes les actualités</a><?php // Retire tous les filtres. ?>
			</div><?php // Fin du bloc d'erreur. ?>
		<?php endif; // Fin du choix : les cartes ou le message. ?>
	</section><?php // Fin de la section Actualités. ?>
</main>

<?php
get_footer(); // Affiche le pied de page du site (footer.php).
