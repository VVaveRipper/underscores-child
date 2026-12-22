<?php
/**
 * Accueil · Héro
 *
 * Maquette mobile : Figma, page Design 2.
 * Contenu : diaporama de photos, titre SPPCM, nom complet du syndicat et décor en polygones.
 * Contrôles : points qui montrent la photo affichée, et flèches gauche et droite qui apparaissent au survol.
 * C'est le seul h1 de la page.
 *
 * Photos : type de contenu ACF « diapositive », champ diapositive_image.
 * Ordre des photos : celui choisi dans l'admin avec Simple Custom Post Order.
 * Sans diapositive, l'image de fond définie dans _hero.scss reste affichée.
 *
 * Comportement : js/Diaporama.js
 * Styles : sass/accueil/_hero.scss
 */

// Prépare la liste des photos du diaporama.
$requete_diapositives = new WP_Query( [
	'post_type'      => 'diapositive', // Seulement les entrées du type de contenu « Diapositive ».
	'posts_per_page' => 5,             // 5 photos au maximum, comme les 5 points de la maquette.
	'orderby'        => 'menu_order',  // Trie les photos selon l'ordre glissé dans l'admin (Simple Custom Post Order).
	'order'          => 'ASC',         // Sens du tri : croissant, donc de la première photo de la liste à la dernière.
	'no_found_rows'  => true,          // Pas de pagination ici : WordPress n'a pas besoin de compter le total.
] );

$nombre_photos = $requete_diapositives->post_count; // Nombre de photos gardées par la requête : 5 au maximum, même si l'admin en contient plus (sert pour les points).
$index_photo   = 0;                                  // Numéro de la photo en cours dans la boucle (0 = la première).
?>
<section class="accueil-hero" data-js-component="Diaporama"><?php // Le héro ; data-js-component dit à main.js de lui brancher le JavaScript Diaporama. ?>

	<?php if ( $requete_diapositives->have_posts() ) : // Vérifie qu'il y a au moins une photo avant d'afficher la liste. ?>
		<ul class="accueil-hero__diapositives"><?php // Liste des photos, empilées l'une sur l'autre derrière le texte. ?>
			<?php while ( $requete_diapositives->have_posts() ) : // Début de la boucle : une fois par photo. ?>
				<?php $requete_diapositives->the_post(); // Rend la diapositive « courante » : get_fields() et get_the_title() parlent maintenant d'elle. ?>
				<?php $champs = get_fields(); // Va chercher tous ses champs ACF d'un coup, dans un tableau. ?>
				<li class="accueil-hero__diapositive<?php echo 0 === $index_photo ? ' est-active' : ''; ?>"><?php // Une photo ; la première reçoit « est-active » pour être visible au départ. ?>
					<?php
					echo wp_get_attachment_image(                                 // Écrit la balise <img> complète de la photo, avec src, srcset, width et height.
						$champs['diapositive_image']['ID'],                        // Numéro de la photo dans la médiathèque : c'est elle qu'on affiche.
						'full',                                                    // Taille de départ : la photo originale ; srcset ajoute aussi les tailles réduites.
						false,                                                     // Indique que ce n'est pas une icône.
						[                                                          // Début de la liste des attributs ajoutés à la balise <img>.
							'class'   => 'accueil-hero__photo',                    // Classe CSS de la photo, utilisée par le Sass.
							'alt'     => get_the_title(),                          // Texte alternatif : le titre de la diapositive, qui décrit la photo.
							'sizes'   => '100vw',                                  // Indique que la photo occupe toute la largeur de l'écran ; le navigateur télécharge la taille qui convient.
							'loading' => 0 === $index_photo ? 'eager' : 'lazy',   // Charge la première photo tout de suite et les suivantes seulement au besoin.
						]                                                          // Fin de la liste des attributs.
					);                                                             // Fin de l'appel à wp_get_attachment_image().
					?>
				</li><?php // Fin de la photo. ?>
				<?php $index_photo++; // On passe au numéro de photo suivant. ?>
			<?php endwhile; // Fin de la boucle : on repart au début avec la photo suivante. ?>
		</ul><?php // Fin de la liste des photos. ?>
		<?php wp_reset_postdata(); // Remet la page dans son état normal après la boucle. ?>
	<?php endif; // Fin du « s'il y a au moins une photo ». ?>

	<div class="vec-hero-1"></div><?php // Forme décorative orange (polygone). ?>
	<div class="vec-hero-2"></div><?php // Forme décorative jaune. ?>
	<div class="vec-hero-3"></div><?php // Forme décorative rouge. ?>

	<div class="accueil-hero__carrousel"><?php // Le texte, les boutons, les points et les flèches, posés par-dessus les photos. ?>
		<h1 class="accueil-hero__titre">SPPCM</h1><?php // Le seul h1 de la page. ?>
		<p class="accueil-hero__sous-titre">Le Syndicat des professeures et professeurs du Collège Maisonneuve</p><?php // Le nom complet du syndicat. ?>

		<div class="les-boutons"><?php // Les deux boutons côte à côte. ?>
			<a class="accueil-hero__boutons" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a><?php // Lien vers la page Contact (un lien, car il mène à une autre page). ?>
			<a class="accueil-hero__boutons" href="<?php echo esc_url( home_url( '/a-propos/' ) ); ?>">À propos</a><?php // Lien vers la nouvelle page À propos, qui ouvre son premier onglet. ?>
		</div><?php // Fin des boutons. ?>

		<?php if ( $nombre_photos > 1 ) : // Affiche les points et les flèches seulement s'il y a au moins 2 photos à faire défiler. ?>
			<div class="slide-dots"><?php // Conteneur des points. ?>
				<?php for ( $i = 0; $i < $nombre_photos; $i++ ) : // Répète la ligne suivante une fois par photo : $i vaut 0, puis 1, puis 2, et ainsi de suite. ?>
					<button type="button" class="dot<?php echo 0 === $i ? ' est-active' : ''; ?>" aria-label="Afficher la photo <?php echo $i + 1; ?>"></button><?php // Un point cliquable par photo ; le premier est actif au départ. ?>
				<?php endfor; // Fin de la répétition des points. ?>
			</div><?php // Fin du conteneur des points. ?>

			<button type="button" class="accueil-hero__fleche accueil-hero__fleche--precedente" aria-label="Photo précédente"><?php // Flèche gauche, placée par le Sass au milieu du bord gauche du héro ; aria-label donne son nom au lecteur d'écran, car le bouton n'a pas de texte visible. ?>
				<svg class="accueil-hero__icone" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg><?php // Dessin d'un chevron vers la gauche ; aria-hidden le cache au lecteur d'écran, qui lit déjà l'aria-label. ?>
			</button><?php // Fin de la flèche gauche. ?>
			<button type="button" class="accueil-hero__fleche accueil-hero__fleche--suivante" aria-label="Photo suivante"><?php // Flèche droite, placée par le Sass au milieu du bord droit du héro. ?>
				<svg class="accueil-hero__icone" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 6l6 6-6 6"/></svg><?php // Dessin d'un chevron vers la droite. ?>
			</button><?php // Fin de la flèche droite. ?>
		<?php endif; // Fin du « au moins 2 photos ». ?>
	</div><?php // Fin du texte, des boutons, des points et des flèches. ?>

</section><?php // Fin du héro. ?>
