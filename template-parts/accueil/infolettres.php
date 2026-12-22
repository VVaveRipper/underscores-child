<?php
/**
 * Accueil · Infolettres
 *
 * Maquette mobile : Figma, page Design 2.
 * Contenu : titre, courte description et carte de la dernière infolettre.
 * Carte : date, liste des sujets et bouton « Consulter » qui ouvre l'infolettre sur Sway.
 * Sous la carte : bouton « Voir plus » qui mène à la liste de toutes les infolettres.
 *
 * Infolettres : type de contenu ACF « infolettre », champs infolettre_sujets et infolettre_lien.
 * La dernière infolettre est celle qui a la date de publication la plus récente.
 *
 * Styles : sass/accueil/_infolettres.scss
 */

// Prépare la dernière infolettre à afficher.
$requete_infolettres = new WP_Query( [
	'post_type'      => 'infolettre', // Seulement les entrées du type de contenu « Infolettre ».
	'posts_per_page' => 3,            // Trois infolettres : les plus récentes, car WordPress trie par date de publication, de la plus récente à la plus ancienne.
	'no_found_rows'  => true,         // Pas de pagination ici : WordPress n'a pas besoin de compter le total.
] );

$pages_infolettres       = get_pages( [ 'meta_key' => '_wp_page_template', 'meta_value' => 'template-infolettres.php' ] ); // Pages qui utilisent le gabarit Infolettres.
$lien_toutes_infolettres = $pages_infolettres ? get_permalink( $pages_infolettres[0] ) : get_post_type_archive_link( 'infolettre' ); // Le bouton mène à la page Infolettres ; sans cette page, à l'archive des infolettres.
$intro_infolettres       = sppcm_champs_accueil()['infolettres_intro'] ?? ''; // Texte d'intro écrit dans l'admin (page d'accueil, champ infolettres_intro) ; vide s'il n'est pas rempli.
?>
<section class="accueil-infolettres" aria-labelledby="accueil-infolettres-titre"><?php // La section ; les lecteurs d'écran l'annoncent avec le titre h2. ?>
<div class="accueil-infolettres__intro">
	<h2 id="accueil-infolettres-titre" class="accueil-infolettres__titre">Infolettres</h2><?php // Titre de la section. ?>
	<?php if ( $intro_infolettres ) : // Vérifie que le texte d'intro a été rempli dans l'admin. ?>
		<p id="accueil-infolettres-texte"><?php echo esc_html( $intro_infolettres ); ?></p><?php // Texte d'intro ; esc_html() neutralise le HTML tapé. ?>
	<?php endif; // Fin du « si le texte d'intro est rempli ». ?>
</div>
	<?php if ( $requete_infolettres->have_posts() ) : // Vérifie qu'il y a au moins une infolettre avant d'afficher la carte. ?>
		<div id="accueil-infolettres-carte-liste">
		<?php while ( $requete_infolettres->have_posts() ) : // Début de la boucle : un seul tour, puisque la requête garde une seule infolettre. ?>
			<?php $requete_infolettres->the_post(); // Rend l'infolettre « courante » : get_fields() et get_the_date() parlent maintenant d'elle. ?>
			<?php $champs = get_fields(); // Va chercher tous ses champs ACF d'un coup, dans un tableau. ?>
			<?php $sujets = explode( "\n", $champs['infolettre_sujets'] ); // Coupe le texte des sujets à chaque retour de ligne : on obtient un tableau avec un sujet par case. ?>
		
			
				
					<a href="<?php echo esc_url( $champs['infolettre_lien'] ); ?>" target="_blank" rel="noopener">
					
				<article class="accueil-infolettres__carte"><?php // La carte de la dernière infolettre. ?>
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
				<a class="bouton accueil-infolettres__bouton carte__bouton" href="<?php echo esc_url( $champs['infolettre_lien'] ); ?>" target="_blank" rel="noopener">Consulter
				<span class="screen-reader-text"> : infolettre du <?php echo esc_html( get_the_date( 'j F Y' ) ); ?> (nouvel onglet)</span></a><?php // Lien vers l'infolettre complète sur Sway ; le texte caché dit au lecteur d'écran quelle infolettre il ouvre. ?>
			</article><?php // Fin de la carte. ?>
		
				<span class="screen-reader-text">(nouvel onglet)</span></a>
		<?php endwhile; // Fin de la boucle. ?>
			
		</div>
				
			
		<?php wp_reset_postdata(); // Remet la page dans son état normal après la boucle. ?>
	<?php endif; // Fin du « s'il y a au moins une infolettre ». ?>

	<?php if ( $lien_toutes_infolettres ) : // Affiche le bouton seulement si la page de toutes les infolettres existe. ?>
		<a class="bouton accueil-infolettres__voir-plus" href="<?php echo esc_url( $lien_toutes_infolettres ); ?>">Voir plus<span class="screen-reader-text"> d'infolettres</span></a><?php // Lien vers la liste de toutes les infolettres ; le lecteur d'écran entend « Voir plus d'infolettres ». ?>
	<?php endif; // Fin du « si la page de toutes les infolettres existe ». ?>

	<div id="vec-orange"></div><?php // Forme décorative orange. ?>
	<div id="vec-jaune"></div><?php // Forme décorative jaune. ?>
</section><?php // Fin de la section Infolettres. ?>
