<?php
/**
 * Template Name: Vie syndicale
 *
 * Gabarit spécifique de la page Vie syndicale : les comités syndicaux en cartes, six par page,
 * puis les documents de la page s'il y en a.
 * L'administrateur le choisit dans le panneau « Modèle » de l'éditeur de la page.
 *
 * - En haut : l'en-tête de page commun (titre de la page, puis son extrait comme introduction).
 * - Les comités se gèrent dans l'admin, menu « Comités » : nom, responsable, mandat (un point par ligne)
 *   et image facultative. Ordre d'affichage : le champ « Ordre » du comité, puis son nom.
 * - Les documents de la rubrique qui porte le même nom que la page (menu « Documents ») s'affichent sous les comités.
 * - Le texte écrit dans l'éditeur de la page n'est pas affiché : l'introduction vient de l'extrait.
 *
 * Maquette : Figma, « Desktop - Vie syndicale ».
 * Pièces : template-parts/page/carte-comite.php, template-parts/page/document-ligne.php
 * Script : js/AfficherPlus.js (bouton « Afficher plus » des cartes)
 * Styles : sass/pages/_vie-syndicale.scss
 */

get_header(); // Affiche l'en-tête du site (header.php).

$page_comites = max( 1, (int) get_query_var( 'paged' ) ); // Page de comités demandée (adresse …/page/2/) ; 1 par défaut.
$comites      = new WP_Query( [                             // Demande les comités à la base de données.
	'post_type'      => 'comite',                           // Seulement les entrées du type « comite » (menu Comités).
	'posts_per_page' => 6,                                  // Six cartes par page, comme dans la maquette (trois rangées de deux).
	'paged'          => $page_comites,                      // La page de comités demandée.
	'orderby'        => [ 'menu_order' => 'ASC', 'title' => 'ASC' ], // D'abord le champ « Ordre », puis l'ordre alphabétique.
] );
?>
<main id="primary" class="site-main page-interieure"><?php // Contenu principal ; id="primary" garde le lien « Aller au contenu » du thème parent. ?>
	<?php while ( have_posts() ) : // La boucle WordPress, qui ne tourne qu'une fois sur une page. ?>
		<?php the_post(); // Rend la page « courante » : the_title() parle maintenant d'elle. ?>
		<?php $documents = sppcm_documents_de_la_page( get_the_ID() ); // Documents de la page (inc/gabarits-documents.php), s'il y en a. ?>

		<?php get_template_part( 'template-parts/page/entete' ); // En-tête de page : photo, formes, titre et introduction. ?>

		<div class="panneau fond-dominant"><?php // Panneau rouge sous l'en-tête. ?>
			<div class="panneau__contenu vie-syndicale"><?php // Le contenu du gabarit, centré. ?>

				<section class="vie-syndicale__comites" aria-labelledby="vie-syndicale-titre-comites"><?php // Section des comités ; son nom pour le lecteur d'écran est son titre. ?>
					<h2 class="panneau__titre" id="vie-syndicale-titre-comites">Les comités syndicaux</h2><?php // Titre de la section, comme dans la maquette. ?>

					<?php if ( $comites->have_posts() ) : // Vérifie qu'il y a au moins un comité à montrer. ?>
						<ul class="vie-syndicale__grille"><?php // Les cartes, en liste : le lecteur d'écran annonce combien il y en a. ?>
							<?php while ( $comites->have_posts() ) : // Une fois par comité de la page. ?>
								<?php $comites->the_post(); // Rend le comité « courant » pour la carte. ?>
								<li class="vie-syndicale__element"><?php get_template_part( 'template-parts/page/carte-comite' ); // Carte du comité. ?></li>
							<?php endwhile; // Fin des comités. ?>
							<?php wp_reset_postdata(); // Redonne la page comme élément « courant » après la boucle des comités. ?>
						</ul><?php // Fin des cartes. ?>

						<?php
						$liens_pages = paginate_links( [                // Liens vers les autres pages de comités ; rien s'il n'y a qu'une page.
							'total'     => $comites->max_num_pages,     // Nombre de pages de comités.
							'current'   => $page_comites,               // Page affichée.
							'prev_text' => 'Précédent',                 // Texte du lien vers la page précédente, comme dans la maquette.
							'next_text' => 'Prochain',                  // Texte du lien vers la page suivante, comme dans la maquette.
							'type'      => 'list',                      // Les liens dans une liste <ul>.
						] );
						?>
						<?php if ( $liens_pages ) : // Vérifie qu'il y a plus d'une page de comités. ?>
							<nav class="pagination" aria-label="Pages des comités"><?php echo $liens_pages; // Liens déjà sécurisés par WordPress. ?></nav>
						<?php endif; // Fin de la pagination. ?>
					<?php else : // Aucun comité dans l'admin. ?>
						<p class="vie-syndicale__vide">Aucun comité pour le moment.</p><?php // Message à la place d'une section vide. ?>
					<?php endif; // Fin des comités. ?>
				</section><?php // Fin de la section des comités. ?>

				<?php foreach ( array_merge( $documents['vedettes'] ? [ 'Documents' => $documents['vedettes'] ] : [], $documents['sections'] ) as $titre_section => $liste_documents ) : // Une fois par section de documents (ex. : Archives). ?>
					<section class="vie-syndicale__documents"><?php // Une section de documents, sous les comités. ?>
						<h2 class="panneau__titre"><?php echo esc_html( $titre_section ); ?></h2><?php // Titre de la section. ?>
						<ul class="documents__liste"><?php // Les documents, un par ligne, comme dans le gabarit Documents. ?>
							<?php foreach ( $liste_documents as $document ) : // Une fois par document. ?>
								<?php get_template_part( 'template-parts/page/document-ligne', null, [ 'document' => $document ] ); // Ligne du document. ?>
							<?php endforeach; // Fin des documents de la section. ?>
						</ul><?php // Fin de la liste. ?>
					</section><?php // Fin de la section. ?>
				<?php endforeach; // Fin des sections de documents. ?>

			</div><?php // Fin du contenu du gabarit. ?>
		</div><?php // Fin du panneau. ?>

	<?php endwhile; // Fin de la boucle. ?>
</main><?php // Fin du contenu principal. ?>

<?php
get_footer(); // Affiche le pied de page (footer.php).
