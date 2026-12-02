<?php
/**
 * Template Name: Texte
 *
 * Gabarit réutilisable des pages surtout faites de texte (ex. : Contact, Avantages sociaux, Élections AG).
 * L'administrateur le choisit dans le panneau « Modèle » de l'éditeur de la page.
 * Une page sans modèle choisi garde l'affichage d'origine du thème parent (underscores/page.php) :
 * c'est voulu pour les pages qui auront leur propre design (Infolettres, Comité exécutif).
 * - En haut : l'en-tête de page commun, avec les onglets de la rubrique s'il y en a.
 * - Dessous : le texte écrit dans l'éditeur de WordPress, sur une feuille blanche posée sur le panneau rouge,
 *   en deux colonnes en desktop.
 * L'administrateur change le titre, l'introduction (extrait) et le texte sans programmer.
 *
 * Maquettes : Figma, « Desktop - Conditions de travail » (Avantages sociaux) et « Desktop - À propos — Le syndicat ».
 * Styles : sass/pages/_panneau.scss
 */

get_header(); // Affiche l'en-tête du site (header.php).
?>
<main id="primary" class="site-main page-interieure"><?php // Contenu principal ; id="primary" garde le lien « Aller au contenu » du thème parent. ?>
	<?php while ( have_posts() ) : // La boucle WordPress, qui ne tourne qu'une fois sur une page. ?>
		<?php the_post(); // Rend la page « courante » : the_title() et the_content() parlent maintenant d'elle. ?>

		<?php get_template_part( 'template-parts/page/entete' ); // En-tête de page : photo, formes, titre et onglets. ?>

		<div class="panneau fond-dominant"><?php // Panneau rouge sous l'en-tête ; fond-dominant donne les couleurs du système de design. ?>
			<article class="panneau__contenu feuille texte-page"><?php // La feuille blanche qui porte le texte de la page. ?>
				<?php the_content(); // Le texte écrit dans l'éditeur de WordPress. ?>
			</article><?php // Fin de la feuille. ?>
		</div><?php // Fin du panneau. ?>

	<?php endwhile; // Fin de la boucle. ?>
</main><?php // Fin du contenu principal. ?>

<?php
get_footer(); // Affiche le pied de page (footer.php).
