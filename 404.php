<?php
/**
 * Page 404 : affichée automatiquement quand une adresse n'existe pas.
 * Styles : sass/pages/_entete-page.scss et sass/pages/_erreur-404.scss
 */

get_header();
?>
<main id="primary" class="site-main page-erreur">
	<?php
	get_template_part( 'template-parts/page/entete', null, array(
		'titre'        => 'Erreur 404',
		'introduction' => 'Page introuvable. Son adresse a peut-être changé avec le nouveau site.',
		'bouton'       => array(
			'url'   => home_url( '/' ),
			'texte' => 'Retour à la page d’accueil',
		),
	) );
	?>
</main>
<?php
get_footer();
