<?php
/**
 * Page des résultats de recherche
 *
 * Affichée quand on cherche avec la loupe du header (adresse /?s=mot).
 * Remplace le gabarit search.php du thème parent : titre en français, résultats en liste,
 * formulaire pour chercher d'autres mots et message clair quand rien n'est trouvé.
 *
 * Styles : sass/pages/_recherche.scss
 */

get_header(); // Affiche l'en-tête du site (header.php).

$terme_recherche  = get_search_query();                       // Mots tapés dans le champ de recherche, déjà nettoyés par WordPress.
$nombre_resultats = (int) $GLOBALS['wp_query']->found_posts;  // Nombre total de résultats, toutes les pages de résultats confondues.
?>
<main id="primary" class="site-main recherche-page"><?php // Contenu principal ; id="primary" garde fonctionnel le lien « Aller au contenu » du thème parent. ?>
	<header class="recherche-page__entete"><?php // Haut de la page : titre, résumé et formulaire. ?>
		<h1 class="recherche-page__titre">Résultats de recherche</h1><?php // Le seul h1 de la page. ?>
		<p class="recherche-page__resume" role="status"><?php // Résumé de la recherche ; role="status" le fait annoncer par le lecteur d'écran. ?>
			<?php
			printf( // Écrit la phrase en remplaçant %1$s et %2$s par les valeurs qui suivent.
				esc_html( $nombre_resultats > 1 ? '%1$s résultats pour « %2$s »' : '%1$s résultat pour « %2$s »' ), // Pluriel à partir de 2 seulement : en français, on écrit « 0 résultat » et « 1 résultat ».
				esc_html( number_format_i18n( $nombre_resultats ) ), // Nombre de résultats, avec l'espace des milliers à la française.
				esc_html( $terme_recherche )                         // Mots cherchés, affichés sans HTML.
			);
			?>
		</p>
		<form role="search" method="get" class="recherche-page__formulaire" action="<?php echo esc_url( home_url( '/' ) ); ?>"><?php // Formulaire pour chercher d'autres mots ; il renvoie à l'accueil avec ?s=. ?>
			<label class="screen-reader-text" for="recherche-page-champ">Rechercher dans le site</label><?php // Étiquette du champ, lue seulement par le lecteur d'écran. ?>
			<input type="search" id="recherche-page-champ" class="recherche-page__champ" name="s" value="<?php echo esc_attr( $terme_recherche ); ?>" placeholder="Rechercher"><?php // Champ prérempli avec les mots déjà cherchés. ?>
			<button type="submit" class="recherche-page__bouton">Rechercher</button><?php // Bouton d'envoi, pour la souris et le tactile (la touche Entrée marche aussi). ?>
		</form>
	</header>

	<?php if ( have_posts() ) : // Au moins un résultat : on affiche la liste. ?>
		<ul class="recherche-page__liste"><?php // Liste des résultats de cette page. ?>
			<?php while ( have_posts() ) : // Début de la boucle : une fois par résultat. ?>
				<?php the_post(); // Rend le résultat « courant » : the_title() et the_permalink() parlent maintenant de lui. ?>
				<?php $type_resultat = get_post_type_object( get_post_type() ); // Informations sur le type du résultat (page, article, infolettre…). ?>
				<li class="recherche-resultat"><?php // Un résultat. ?>
					<?php if ( $type_resultat ) : // Vérifie que le type est connu avant d'afficher son nom. ?>
						<p class="recherche-resultat__type"><?php echo esc_html( $type_resultat->labels->singular_name ); ?></p><?php // Type du résultat (Page, Article, Infolettre…) : on sait où on va arriver. ?>
					<?php endif; // Fin du « si le type est connu ». ?>
					<?php $origine = sppcm_adresse_origine( get_the_ID() ); // Article d'origine ou infolettre Sway ; vide si le contenu est dans le site. ?>
					<h2 class="recherche-resultat__titre"><a href="<?php echo esc_url( $origine ? $origine : get_permalink() ); ?>"<?php echo $origine ? ' target="_blank" rel="noopener"' : ''; ?>><?php the_title(); ?><?php if ( $origine ) : ?><span class="screen-reader-text"> (nouvel onglet)</span><?php endif; ?></a></h2><?php // Titre cliquable : il mène au résultat. ?>
					<p class="recherche-resultat__extrait"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p><?php // Début du texte, coupé à 30 mots et affiché sans HTML. ?>
					<p class="recherche-resultat__date"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></p><?php // Date de publication ; <time> la donne aussi en format machine. ?>
				</li><?php // Fin du résultat. ?>
			<?php endwhile; // Fin de la boucle : on repart avec le résultat suivant. ?>
		</ul><?php // Fin de la liste. ?>
		<?php
		the_posts_pagination( // Liens vers les autres pages de résultats (10 résultats par page).
			array(
				'mid_size'           => 1,                    // Un numéro de page de chaque côté de la page actuelle.
				'prev_text'          => 'Précédent',          // Texte du lien vers la page précédente.
				'next_text'          => 'Suivant',            // Texte du lien vers la page suivante.
				'screen_reader_text' => 'Pages de résultats', // Titre caché de la pagination, pour le lecteur d'écran.
			)
		);
		?>
	<?php else : // Aucun résultat : on explique quoi faire. ?>
		<div class="recherche-page__vide"><?php // Bloc du message « aucun résultat ». ?>
			<p class="recherche-page__vide-titre">Aucun résultat</p><?php // Message principal, en gros. ?>
			<p class="recherche-page__vide-texte">Vérifiez l'orthographe ou essayez avec d'autres mots. Vous pouvez aussi passer par le menu en haut de la page.</p><?php // Conseils pour une nouvelle recherche. ?>
			<a class="carte__bouton" href="<?php echo esc_url( home_url( '/' ) ); ?>">Retour à l'accueil</a><?php // Bouton jaune « Consulter » du site, réutilisé pour revenir à l'accueil. ?>
		</div><?php // Fin du bloc « aucun résultat ». ?>
	<?php endif; // Fin du choix : la liste ou le message. ?>
</main><?php // Fin du contenu principal. ?>
<?php
get_footer(); // Affiche le pied de page du site (footer.php).
