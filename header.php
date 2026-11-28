<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Underscores
 */

?>


<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>


	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'underscores'); ?></a>
		<!-- data-js-component="Navigation" : instancie la classe Navigation (voir js/classMapping.js). -->
		<header id="masthead" class="site-header" data-js-component="Navigation">
			<div class="header-background"></div>

			<div class="header-contenu">
				<div class="site-branding">

					<!-- Le logo est le lien vers l'accueil : son alt est le nom du lien (le .site-title est caché en CSS). -->
					<a class="site-logo-lien" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
						<img class="site-logo" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/cropped-sppcm_logo_rgb.png'); ?>" alt="SPPCM, retour à l'accueil">
					</a>

					<?php
					the_custom_logo();
					// Le nom du site est toujours un <p> : le seul h1 de la page est dans le contenu (le héro sur l'accueil).
					?>
					<p class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></p>
					<?php
					$underscores_description = get_bloginfo('description', 'display');
					if ($underscores_description || is_customize_preview()) :
					?>
						<p class="site-description"><?php echo $underscores_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
													?></p>
					<?php endif; ?>
				</div><!-- .site-branding -->


				<!-- Navigation de droite : les liens (desktop seulement) puis la loupe, visible à toutes les tailles. -->
				<!-- Pas d'id="site-navigation" : le js du thème parent (navigation.js) s'y accroche et prendrait la loupe pour son bouton de menu. -->
				<nav id="navigation-droite" class="header-navigation-right" aria-label="Navigation principale">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'primary-menu',
							'container'      => false,
						)
					);
					?>
					<button type="button" class="search-toggle" aria-controls="menu-panneau" aria-expanded="false" aria-label="Rechercher">
						<img class="search-icon" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/loupe2.svg'); ?>" alt="" width="29" height="30">
					</button>
				</nav>

				<!-- Burger (mobile et tablette) : à droite de la loupe. -->
				<div class="header-actions">
					<button type="button" class="menu-toggle" aria-controls="menu-panneau" aria-expanded="false" aria-label="Menu principal">
						<img class="burger-menu" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/burger-menu-right-svgrepo-com.svg'); ?>" alt="" width="32" height="32">
						<img class="burger-fermer" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/fermer-menu.svg'); ?>" alt="" width="32" height="32">
					</button>
				</div>
			</div><!-- .header-contenu -->

		<!-- Panneau du menu : glisse depuis le haut en mobile et tablette (ouvert par js/Navigation.js).
			 En desktop, il ne sert qu'à afficher le formulaire de recherche. -->
		<div id="menu-panneau" class="menu-panneau">
			<nav class="main-navigation" aria-label="Menu principal">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu-mobile',
						'container'      => false,
					)
				);
				?>
			</nav>

			<form role="search" method="get" class="recherche" action="<?php echo esc_url(home_url('/')); ?>" data-js-component="RechercheInstantanee"><!-- data-js-component : js/RechercheInstantanee.js affiche des suggestions pendant qu'on tape. -->
				<label class="screen-reader-text" for="recherche-champ"><?php esc_html_e('Rechercher', 'underscores'); ?></label>
				<input type="search" id="recherche-champ" class="recherche__champ" name="s" placeholder="Rechercher" value="<?php echo esc_attr(get_search_query()); ?>">
			</form>
		</div><!-- .menu-panneau -->

		</header><!-- #masthead -->