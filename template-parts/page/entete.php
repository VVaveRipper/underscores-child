<?php
/**
 * Pages intérieures · En-tête de page
 *
 * Commun à tous les gabarits de pages intérieures (Texte, Documents, Vie syndicale, 404).
 * Même langage que le héro de l'accueil : photo, hachures rouges, formes orange et jaune, titre.
 * Maquettes : Figma, page « Wireframes groupe webec » (ex. : Desktop - À propos — Régie interne)
 * et page « Design 2 » (Design: Mobile-infolettre) pour les couleurs.
 *
 * - Page rangée dans un sous-menu (ex. : Régie interne sous À propos) : grand titre de la rubrique,
 *   nom de la page en dessous, puis les onglets de la rubrique.
 * - Autre page (ex. : Contact) : titre de la page, puis son extrait comme introduction.
 * - Photo : l'image mise en avant de la page ; sans image, une photo du thème.
 *
 * Arguments facultatifs ($args), pour une page qui n'est pas une page WordPress (ex. : 404) :
 * 'titre' et 'introduction'.
 *
 * Styles : sass/pages/_entete-page.scss
 */

$id_page      = get_queried_object_id();                                          // Numéro de la page affichée ; 0 sur la page 404.
$rubrique     = $id_page ? sppcm_rubrique_de_la_page( $id_page ) : null;          // Rubrique et onglets lus dans le menu (inc/gabarits.php) ; null sans sous-menu.
$titre        = $args['titre'] ?? get_the_title( $id_page );                     // Titre reçu en argument, sinon le titre de la page.
$introduction = $args['introduction'] ?? ( has_excerpt( $id_page ) ? get_the_excerpt( $id_page ) : '' ); // Introduction reçue, sinon l'extrait de la page s'il est rempli.
$id_image     = $id_page ? get_post_thumbnail_id( $id_page ) : 0;                // Image mise en avant de la page ; 0 s'il n'y en a pas.
?>
<header class="entete-page<?php echo $rubrique ? ' entete-page--onglets' : ''; ?>"><?php // L'en-tête ; la variante --onglets laisse la place aux onglets en bas. ?>

	<?php if ( $id_image ) : // Vérifie que la page a une image mise en avant. ?>
		<?php echo wp_get_attachment_image( $id_image, 'full', false, [ 'class' => 'entete-page__photo', 'alt' => '', 'sizes' => '100vw' ] ); // Photo de la page, avec srcset ; alt vide, car elle est décorative. ?>
	<?php else : // Pas d'image mise en avant. ?>
		<img class="entete-page__photo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/images-SPPCM/classe-1.jpg' ); ?>" alt=""><?php // Photo du thème utilisée par défaut ; alt vide, car elle est décorative. ?>
	<?php endif; // Fin du choix de la photo. ?>

	<div class="entete-page__forme entete-page__forme--hachures"></div><?php // Hachures rouges en haut à droite, comme dans le héro. ?>
	<div class="entete-page__forme entete-page__forme--jaune"></div><?php // Bande jaune au-dessus de la forme orange. ?>
	<div class="entete-page__forme entete-page__forme--orange"></div><?php // Forme orange sous le titre. ?>

	<div class="entete-page__texte"><?php // Le titre et l'introduction, posés par-dessus la photo et les formes. ?>
		<h1 class="entete-page__titre"><?php // Le seul h1 de la page. ?>
			<?php if ( $rubrique ) : // La page est rangée dans une rubrique du menu. ?>
				<span class="entete-page__rubrique"><?php echo esc_html( $rubrique['titre'] ); ?></span><?php // Grand titre : la rubrique (ex. : À propos). ?>
				<span class="entete-page__nom"><?php echo esc_html( $titre ); ?></span><?php // Petit titre : la page (ex. : Régie interne). ?>
			<?php else : // La page n'a pas de rubrique. ?>
				<?php echo esc_html( $titre ); // Le titre de la page. ?>
			<?php endif; // Fin du choix du titre. ?>
		</h1>
		<?php if ( $introduction ) : // Vérifie qu'il y a une introduction à afficher. ?>
			<p class="entete-page__introduction"><?php echo esc_html( $introduction ); ?></p><?php // Introduction soulignée, comme « Description supplémentaire » dans les maquettes. ?>
		<?php endif; // Fin de l'introduction. ?>
	</div><?php // Fin du titre et de l'introduction. ?>

	<?php if ( $rubrique ) : // La page a des onglets. ?>
		<?php get_template_part( 'template-parts/page/onglets', null, $rubrique ); // Onglets de la rubrique, collés au bas de l'en-tête. ?>
	<?php endif; // Fin des onglets. ?>

</header><?php // Fin de l'en-tête de page. ?>
