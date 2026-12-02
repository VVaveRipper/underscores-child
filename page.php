<?php
/**
 * Page sans modèle choisi (« Modèle par défaut » dans l'admin).
 *
 * Même affichage que page.php du thème parent : le contenu de la page, sans design.
 * C'est voulu pour les pages qui auront leur propre design (Infolettres, Comité exécutif).
 * Une seule différence : si la page est un onglet d'une rubrique du menu (ex. : Comité exécutif sous À propos),
 * l'en-tête de page et les onglets s'affichent au-dessus, pour garder la navigation entre les onglets.
 *
 * Pièces : template-parts/page/entete.php (en-tête et onglets), template-parts/content-page.php (thème parent)
 * Styles : sass/pages/_panneau.scss (.page-sans-gabarit)
 */

get_header(); // Affiche l'en-tête du site (header.php).

$rubrique = sppcm_rubrique_de_la_page( get_queried_object_id() ); // Rubrique et onglets lus dans le menu (inc/gabarits.php) ; null si la page n'est pas un onglet.
?>
<main id="primary" class="site-main<?php echo $rubrique ? ' page-sans-gabarit' : ''; ?>"><?php // Contenu principal ; la classe page-sans-gabarit donne la place de la pointe sous l'en-tête. ?>
	<?php while ( have_posts() ) : // La boucle WordPress, qui ne tourne qu'une fois sur une page. ?>
		<?php the_post(); // Rend la page « courante » : the_title() et the_content() parlent maintenant d'elle. ?>

		<?php if ( $rubrique ) : // La page est un onglet d'une rubrique. ?>
			<?php get_template_part( 'template-parts/page/entete' ); // En-tête de page et onglets de la rubrique, comme sur les autres onglets. ?>
		<?php endif; // Fin de l'en-tête. ?>

		<?php get_template_part( 'template-parts/content', 'page' ); // Le contenu de la page tel qu'avant, avec la pièce du thème parent. ?>

		<?php if ( comments_open() || get_comments_number() ) : // Vérifie si les commentaires sont ouverts ou s'il y en a déjà, comme dans le thème parent. ?>
			<?php comments_template(); // Affiche les commentaires. ?>
		<?php endif; // Fin des commentaires. ?>
	<?php endwhile; // Fin de la boucle. ?>
</main><?php // Fin du contenu principal. ?>

<?php
get_sidebar(); // Affiche la barre latérale, comme dans le thème parent.
get_footer(); // Affiche le pied de page (footer.php).
