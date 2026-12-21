<?php
/**
 * Accueil · Nos affiliations (type de contenu « associé »)
 *
 * Maquette mobile (Figma, page Design 2) : titre, trait, grille de 2 colonnes.
 * Chaque associé : son nom au-dessus de son bandeau, le tout cliquable vers son site.
 *
 * Contenu géré dans l'admin : menu « Associés » (type de contenu ACF « associe »).
 * Champs : associe_logo (image, tableau) et associe_lien (URL). Définitions dans acf-json/.
 * Ordre : glisser-déposer dans la liste des Associés (Simple Custom Post Order → menu_order).
 *
 * Styles : sass/accueil/_associes.scss
 */

// Prépare la liste des associés à afficher.
$requete_associes = new WP_Query( [
	'post_type'      => 'associe',    // Seulement les entrées du type de contenu « Associé ».
	'posts_per_page' => -1,           // -1 = tous les associés, sans limite.
	'orderby'        => 'menu_order', // Trie les associés selon l'ordre glissé dans l'admin (Simple Custom Post Order).
	'order'          => 'ASC',        // Sens du tri : croissant, donc du premier associé de la liste au dernier.
	'no_found_rows'  => true,         // Pas de pagination ici : WordPress n'a pas besoin de compter le total.
] );

// Aucun associé publié ?
if ( ! $requete_associes->have_posts() ) {
	return; // On arrête ici : la section ne s'affiche pas du tout (pas de titre seul sur la page).
}
?>
<section class="accueil-associes" aria-labelledby="accueil-associes-titre"><?php // La section ; les lecteurs d'écran l'annoncent avec le titre h2. ?>
	<h2 id="accueil-associes-titre" class="accueil-associes__titre">Nos affiliations</h2><?php // Titre de la section. ?>

	<ul class="accueil-associes__liste"><?php // Liste des associés (la grille de 2 colonnes). ?>
		<?php
		while ( $requete_associes->have_posts() ) : // Début de la boucle : une fois par associé.
			$requete_associes->the_post();          // Rend l'associé « courant » : get_fields() et get_the_title() parlent maintenant de lui.
			$champs = get_fields();                 // Va chercher tous ses champs ACF d'un coup, dans un tableau.
			$logo   = $champs['associe_logo'] ?? null; // Son logo (tableau d'image) ; null s'il n'y en a pas.
			$lien   = $champs['associe_lien'] ?? '';   // L'adresse de son site ; texte vide s'il n'y en a pas.

			// Associé incomplet (sans logo ou sans lien) ?
			if ( ! $logo || ! $lien ) {
				continue; // On le saute et on passe au suivant, plutôt que d'afficher un lien vide.
			}
			?>
			<li class="accueil-associes__element"><?php // Une case de la grille = un associé. ?>
				<a class="accueil-associes__lien" href="<?php echo esc_url( $lien ); ?>" target="_blank" rel="noopener"><?php // Tout le bloc est un seul lien vers le site de l'associé, dans un nouvel onglet ; esc_url() nettoie l'adresse. ?>
					<span class="accueil-associes__nom"><?php echo esc_html( get_the_title() ); ?></span><?php // Le nom de l'associé (titre de l'entrée) ; esc_html() empêche tout code d'y passer. ?>
					<?php
					echo wp_get_attachment_image( // Écrit la balise <img> complète, avec width, height, srcset et loading="lazy".
						$logo['ID'],              // L'image à afficher : son numéro dans la médiathèque.
						'medium_large',           // La taille préparée par WordPress (768 px de large).
						false,                    // Ce n'est pas une icône.
						[
							'class' => 'accueil-associes__logo', // La classe pour le Sass.
							'alt'   => '',                       // Alt vide : le nom est déjà écrit dans le lien, juste au-dessus.
						]
					);
					?>
					<span class="screen-reader-text">(nouvel onglet)</span>
				</a><?php // Fin du lien. ?>
			</li><?php // Fin de la case. ?>
		<?php endwhile; // Fin de la boucle : on repart au début avec l'associé suivant. ?>
	</ul><?php // Fin de la liste. ?>
</section><?php // Fin de la section Nos affiliations. ?>
<?php
wp_reset_postdata(); // Remet la page dans son état normal après la boucle.
