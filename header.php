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
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>


<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'underscores' ); ?></a>
	<div class="header-background"></div>
	<header id="masthead" class="site-header">
	
				<div class="header-contenu">
					<div class="site-branding">
						
						<!-- Le logo est le lien vers l'accueil : son alt est le nom du lien (le .site-title est caché en CSS). -->
						<a class="site-logo-lien" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<img class="site-logo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/cropped-sppcm_logo_rgb.png' ); ?>" alt="SPPCM, retour à l'accueil">
						</a>
						<div class="header-actions">
							
							<button type="button" class="search-toggle" aria-label="Rechercher">
								<img class="search-icon" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/loupe.svg' ); ?>" alt="" width="29" height="30">
							</button>
							<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="Menu principal">
								<img class="burger-menu" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/burger-menu-right-svgrepo-com.svg' ); ?>" alt="" width="32" height="32">
							</button>
						</div>

						<!-- menu navigation visible seulement au format mobile lorsqu'on clique sur le bouton burger. -->
					<!-- <nav class="header-navigation-menu" aria-label="Navigation secondaire">					
						<ul>
							<li><a href="#">Actualités</a></li>
							<li><a href="#">Infolettres</a></li>
							<li><a href="#">Vie Syndicale</a></li>
							<li><a class="a-sous-menu" href="#">Conditions de travail</a></li>
							<li><a class="a-sous-menu" href="#">À propos</a></li>
							<li><a href="#">Contact</a></li>
						</ul>
					</nav> -->

						<?php
						the_custom_logo();
						// Le nom du site est toujours un <p> : le seul h1 de la page est dans le contenu (le héro sur l'accueil).
						?>
						<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
						<?php
						$underscores_description = get_bloginfo( 'description', 'display' );
						if ( $underscores_description || is_customize_preview() ) :
							?>
							<p class="site-description"><?php echo $underscores_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
						<?php endif; ?>
					</div><!-- .site-branding -->


					<nav id="site-navigation" class="main-navigation">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-1',
								'menu_id'        => 'primary-menu',
							)
						);
						?>
					</nav><!-- #site-navigation -->


					</nav>

					<!-- Navigation visible seulement au format desktop. -->
					<nav class="header-navigation-right" aria-label="Navigation secondaire">
						<ul>
							<li><a href="#">Actualités</a></li>
							<li><a href="#">Infolettres</a></li>
							<li><a href="#">Vie Syndicale</a></li>
							<li><a class="a-sous-menu" href="#">Conditions de travail</a></li>
							<li><a class="a-sous-menu" href="#">À propos</a></li>
							<li><a href="#">Contact</a></li>
						</ul>
					</nav>
				</div>

	</header><!-- #masthead -->

