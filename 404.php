<?php
/**
 * Page 404 : WordPress l'affiche tout seul quand une adresse n'existe pas.
 * Ce n'est pas un modèle à choisir dans l'admin : son nom de fichier suffit (hiérarchie des modèles).
 *
 * Même en-tête que les pages intérieures, avec un titre, une phrase et un bouton vers l'accueil.
 * Les liens de l'ancien site qui ont changé d'adresse mènent ici : le bouton évite un cul-de-sac.
 *
 * Maquette : Figma, « Desktop - 404 ».
 * Pièce : template-parts/page/entete.php (arguments titre, introduction et bouton)
 * Styles : sass/pages/_entete-page.scss et sass/pages/_erreur-404.scss (pas de panneau : la photo descend jusqu'au pied de page)
 */

get_header(); // Affiche l'en-tête du site (header.php).
?>
<main id="primary" class="site-main page-erreur"><?php // Contenu principal ; id="primary" garde le lien « Aller au contenu » du thème parent. ?>
	<?php
	get_template_part( 'template-parts/page/entete', null, [         // En-tête de page commun, avec des textes propres à la 404.
		'titre'        => 'Erreur 404',                               // Grand titre, comme dans la maquette.
		'introduction' => 'Page introuvable. Son adresse a peut-être changé avec le nouveau site.', // Explique pourquoi la page n'est pas là.
		'bouton'       => [                                           // Bouton sous l'introduction.
			'url'   => home_url( '/' ),                              // Adresse de la page d'accueil.
			'texte' => 'Retour à la page d’accueil',                  // Texte du bouton, comme dans la maquette.
		],
	] );
	?>
</main><?php // Fin du contenu principal. ?>

<?php
get_footer(); // Affiche le pied de page (footer.php).
