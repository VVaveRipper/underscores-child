<?php
/**
 * Accueil · Héro
 *
 * À compléter : suivre les étapes numérotées.
 * Avant : créer le type « diapositive » et son champ diapositive_image dans ACF (README, cas A).
 */

// 1. WP_Query : type « diapositive », 5 au maximum, triées par menu_order (ASC).

// 2. $nombre_photos (post_count de la requête) et $index_photo qui commence à 0.
?>
<section class="accueil-hero"><?php // 3. Ajouter data-js-component="Diaporama". ?>

	<?php
	// 4. Si la requête a des photos : <ul class="accueil-hero__diapositives">, puis une boucle while avec the_post() et get_fields().
	// 5. Pour chaque photo : <li class="accueil-hero__diapositive">, avec est-active seulement sur la première.
	// 6. Dans le <li> : wp_get_attachment_image() avec l'ID de diapositive_image, taille full, classe accueil-hero__photo, alt = titre.
	// 7. Fermer la boucle et la liste, puis wp_reset_postdata().
	?>

	<div class="vec-1"></div>
	<div class="vec-2"></div>
	<div class="vec-3"></div>

	<div class="accueil-hero__carrousel" data-js-component="Carrousel"><?php // 8. Retirer data-js-component ici : Carrousel est le JS des actualités. ?>
		<h1 class="accueil-hero__titre">SPPCM</h1>
		<p class="accueil-hero__sous-titre">Le Syndicat des professeures et professeurs du Collège Maisonneuve</p>
		<div class="les-boutons">
			<?php // 9. Ces boutons changent de page : les remplacer par des liens <a> vers /contact/ et /a-propos-du-sppcm/ (home_url et esc_url). ?>
			<button class="accueil-hero__boutons">Contact</button>
			<button class="accueil-hero__boutons">À propos</button>
		</div>

		<?php // 10. Points et flèches seulement s'il y a plus d'une photo. ?>
		<div class="slide-dots">
			<?php // 11. Remplacer les 5 points par une boucle for : un point par photo, est-active sur le premier. ?>
			<span class="dot"></span>
			<span class="dot"></span>
			<span class="dot"></span>
			<span class="dot"></span>
			<span class="dot"></span>
		</div>
		<?php // 12. Deux <button type="button"> : flèche gauche (accueil-hero__fleche--precedente) et flèche droite (accueil-hero__fleche--suivante), avec un aria-label et une icône SVG de chevron (classe accueil-hero__icone, aria-hidden). ?>
	</div>

</section>
