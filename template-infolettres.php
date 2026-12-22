<?php
/*
Template Name: template-infolettres
Template Post Type: post, page, article, infolettre
 * Styles : sass/template-infolettres.scss
*/

// Votre code ici

get_header();
?>

<main id="template-infolettres" class="infolettres">  
	<?php
	$page_infolettres = get_query_var( 'paged' );
if ( ! $page_infolettres ) {
	$page_infolettres = 1;
}
 get_template_part( 'template-parts/page/entete' );
	// while ( have_posts() ) :
	// 	the_post();
		
	// 	// the_title( '<h1 class="entry-title">', '</h1>' );
	// 	// the_content();
	// endwhile;

    $arguments_infolettres = [
	'post_type'      => 'infolettre',
	'posts_per_page' => 9,
	'paged'          => $page_infolettres,
];

// Filtre : l'année de publication et un mot cherché dans les sujets.
$annee_choisie = absint( sppcm_choix_du_filtre( 'annee' ) );
if ( $annee_choisie ) {
	$arguments_infolettres['year'] = $annee_choisie;
}
$mot_choisi = sppcm_choix_du_filtre( 'mot' );
if ( $mot_choisi ) {
	$arguments_infolettres['meta_query'] = [
		[
			'key'     => 'infolettre_sujets',
			'value'   => $mot_choisi,
			'compare' => 'LIKE',
		],
	];
}

$requete_infolettres = new WP_Query( $arguments_infolettres );

$lien_toutes_infolettres = get_post_type_archive_link( 'infolettre' ); // Adresse de la page qui liste toutes les infolettres ; vaut false si l'archive n'est pas activée dans ACF.
$intro_infolettres       = sppcm_champs_accueil()['infolettres_intro'] ?? ''; // Texte d'intro écrit dans l'admin (page d'accueil, champ infolettres_intro) ; vide s'il n'est pas rempli.
	?>

<section class="accueil-infolettres" aria-labelledby="accueil-infolettres-titre"><?php // La section ; les lecteurs d'écran l'annoncent avec le titre h2. ?>

<div class="accueil-infolettres__intro">
	<h2 id="accueil-infolettres-titre" class="accueil-infolettres__titre">Infolettres</h2><?php // Titre de la section. ?>
	<?php if ( $intro_infolettres ) : // Vérifie que le texte d'intro a été rempli dans l'admin. ?>
		<p id="accueil-infolettres-texte"><?php echo esc_html( $intro_infolettres ); ?></p><?php // Texte d'intro ; esc_html() neutralise le HTML tapé. ?>
	<?php endif; // Fin du « si le texte d'intro est rempli ». ?>
</div>

<?php get_template_part( 'template-parts/filtres/filtre-infolettres' ); ?>

	<?php if ( $requete_infolettres->have_posts() ) : // Vérifie qu'il y a au moins une infolettre avant d'afficher la carte. ?>
		
		<div id="accueil-infolettres-carte-liste">
		<?php while ( $requete_infolettres->have_posts() ) : // Début de la boucle : un seul tour, puisque la requête garde une seule infolettre. ?>
			<?php $requete_infolettres->the_post(); // Rend l'infolettre « courante » : get_fields() et get_the_date() parlent maintenant d'elle. ?>
			<?php $champs = get_fields(); // Va chercher tous ses champs ACF d'un coup, dans un tableau. ?>
			<?php $sujets = explode( "\n", $champs['infolettre_sujets'] ); // Coupe le texte des sujets à chaque retour de ligne : on obtient un tableau avec un sujet par case. ?>

					
				<article class="accueil-infolettres__carte"><?php // La carte de la dernière infolettre. ?>
				<a href="<?php echo esc_url( $champs['infolettre_lien'] ); ?>">
				<h2 class="accueil-infolettres__date"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></h2><?php // La date sert de titre à la carte (ex. 4 juin 2026) ; <time> donne aussi la date en format machine (2026-06-04). ?>
			
				<ul class="accueil-infolettres__sujets"><?php // Liste à puces des sujets de l'infolettre.Montrer seulement trois sujets. ?>
					<?php $sujets_conte = 0; ?>
					<?php foreach ( $sujets as $sujet ) : // Début de la boucle : une fois par case du tableau des sujets. ?>
						<?php $sujet = trim( $sujet ); // Retire les espaces et le caractère invisible de fin de ligne (\r) au début et à la fin du sujet. ?>
						<?php if ( '' === $sujet ) continue; // Ligne vide : on passe directement au sujet suivant, pour ne pas afficher de puce vide. ?>
						<?php if ( $sujets_conte >= 3 ) : // Il reste des sujets : trois points, puis on arrête. ?>
							<li class="accueil-infolettres__suite">…</li>
							<?php break; ?>
						<?php endif; ?>
						<li><?php echo esc_html( $sujet ); ?></li><?php // Un sujet. ?>
						<?php $sujets_conte++; ?>
					<?php endforeach; // Fin de la boucle des sujets. ?>
				</ul><?php // Fin de la liste des sujets. ?>

				<p id="voir-page">Consulter</p>
				<a class="bouton accueil-infolettres__bouton carte__bouton" href="<?php echo esc_url( $champs['infolettre_lien'] ); ?>">Consulter
				<span class="screen-reader-text"> : infolettre du <?php echo esc_html( get_the_date( 'j F Y' ) ); ?></span></a><?php // Lien vers l'infolettre complète sur Sway ; le texte caché dit au lecteur d'écran quelle infolettre il ouvre. ?>
				</a>
			</article><?php // Fin de la carte. ?>
				

		<?php endwhile; // Fin de la boucle. ?>
			
		</div>
		
		<?php
$pagination = paginate_links( array(
	'total'     => $requete_infolettres->max_num_pages,
	'current'   => $page_infolettres,
	'prev_text' => 'Précédent',
	'next_text' => 'Prochain',
	'type'      => 'list',
) );
?>
<?php if ( $pagination ) : ?>
<nav class="pagination" aria-label="Pages des infolettres"><?php echo $pagination; ?></nav>
<?php endif; ?>
				
		<?php wp_reset_postdata(); // Remet la page dans son état normal après la boucle. ?>
	<?php else : ?>
		<div class="accueil-actualites__erreur">
			<p class="accueil-actualites__erreur-titre">Aucun résultat</p>
			<p class="accueil-actualites__erreur-texte">Aucune infolettre ne correspond à votre recherche.</p>
			<a class="bouton accueil-actualites__erreur-bouton" href="<?php the_permalink(); ?>">Voir toutes les infolettres</a>
		</div>
	<?php endif; // Fin du « s'il y a au moins une infolettre ». ?>

</section><?php // Fin de la section Infolettres. ?>
</main>

<?php
get_footer();
