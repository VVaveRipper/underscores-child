<?php
/**
 * Template Name: Documents
 *
 * Gabarit réutilisable des pages qui donnent surtout des documents à télécharger
 * (ex. : Convention collective, Relations de travail, Régie interne).
 * L'administrateur le choisit dans le panneau « Modèle » de l'éditeur de la page.
 *
 * - En haut : l'en-tête de page commun, avec les onglets de la rubrique.
 * - À gauche en desktop : les documents mis en avant, en grande carte (ex. : la convention en vigueur).
 * - À droite : les autres documents, en lignes, regroupés par section (ex. : Finances, Documents antérieurs).
 *
 * Les documents se gèrent dans l'admin, menu « Documents » : un document de la rubrique
 * qui porte le même nom que la page s'y affiche, sans toucher à la page.
 *
 * Maquettes : Figma, « Desktop - À propos — Régie interne » et « Desktop - Conditions de travail ».
 * Fonctions : inc/gabarits-documents.php
 * Styles : sass/pages/_documents.scss
 */

get_header(); // Affiche l'en-tête du site (header.php).
?>
<main id="primary" class="site-main page-interieure"><?php // Contenu principal ; id="primary" garde le lien « Aller au contenu » du thème parent. ?>
	<?php while ( have_posts() ) : // La boucle WordPress, qui ne tourne qu'une fois sur une page. ?>
		<?php the_post(); // Rend la page « courante » : the_title() parle maintenant d'elle. ?>
		<?php $documents = sppcm_documents_de_la_page( get_the_ID() ); // Documents de la page, rangés : mis en avant d'un côté, les autres par section. ?>

		<?php get_template_part( 'template-parts/page/entete' ); // En-tête de page : photo, formes, titre et onglets. ?>

		<div class="panneau fond-dominant"><?php // Panneau rouge sous l'en-tête. ?>
			<div class="panneau__contenu documents<?php echo $documents['vedettes'] ? '' : ' documents--sans-vedette'; ?>"><?php // Les documents ; la variante --sans-vedette met la liste en deux colonnes en desktop. ?>

				<?php if ( $documents['vedettes'] ) : // Vérifie qu'au moins un document est mis en avant. ?>
					<section class="documents__vedettes" aria-labelledby="documents-titre-vedettes"><?php // Colonne des documents mis en avant. ?>
						<h2 class="panneau__titre" id="documents-titre-vedettes"><?php the_title(); ?></h2><?php // Titre de la colonne : le nom de la page (ex. : Régie interne). ?>
						<?php foreach ( $documents['vedettes'] as $document ) : // Une fois par document mis en avant. ?>
							<?php get_template_part( 'template-parts/page/document-vedette', null, [ 'document' => $document ] ); // Grande carte du document. ?>
						<?php endforeach; // Fin des documents mis en avant. ?>
					</section><?php // Fin de la colonne. ?>
				<?php endif; // Fin des documents mis en avant. ?>

				<?php if ( $documents['sections'] ) : // Vérifie qu'il reste des documents à lister. ?>
					<div class="documents__sections"><?php // Colonne des sections. ?>
						<?php foreach ( $documents['sections'] as $titre_section => $liste_documents ) : // Une fois par section (ex. : Autres documents, Finances). ?>
							<section class="documents__section"><?php // Une section. ?>
								<h2 class="panneau__titre"><?php echo esc_html( $titre_section ); ?></h2><?php // Titre de la section. ?>
								<ul class="documents__liste"><?php // Les documents de la section, un par ligne. ?>
									<?php foreach ( $liste_documents as $document ) : // Une fois par document. ?>
										<?php get_template_part( 'template-parts/page/document-ligne', null, [ 'document' => $document ] ); // Ligne du document. ?>
									<?php endforeach; // Fin des documents de la section. ?>
								</ul><?php // Fin de la liste. ?>
							</section><?php // Fin de la section. ?>
						<?php endforeach; // Fin des sections. ?>
					</div><?php // Fin de la colonne des sections. ?>
				<?php endif; // Fin des sections. ?>

				<?php if ( ! $documents['vedettes'] && ! $documents['sections'] ) : // Aucun document dans la rubrique de la page. ?>
					<p class="documents__vide">Aucun document pour le moment.</p><?php // Message à la place d'une page vide. ?>
				<?php endif; // Fin du message. ?>

			</div><?php // Fin des documents. ?>
		</div><?php // Fin du panneau. ?>

	<?php endwhile; // Fin de la boucle. ?>
</main><?php // Fin du contenu principal. ?>

<?php
get_footer(); // Affiche le pied de page (footer.php).
