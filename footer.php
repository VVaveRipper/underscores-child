<?php
/**
 * Pied de page du thème enfant.
 *
 * Remplace footer.php du thème parent (même nom, même niveau de dossier).
 * Ferme la div#page ouverte dans header.php, affiche le pied de page,
 * puis appelle wp_footer() : WordPress y ajoute ses scripts. Ne jamais l'enlever.
 *
 * @package underscores-child
 */

// Coordonnées du SPPCM (source : page Contact du site). Un seul endroit à modifier si elles changent.
$pied_de_page_coordonnees = array(
	'telephone_affiche' => '(514) 254-7131, poste 4555',
	'telephone_lien'    => 'tel:+15142547131,4555', // La virgule fait une pause, puis compose le poste.
	'courriel'          => 'sppcm@cmaisonneuve.qc.ca',
	'adresse_affichee'  => '3800, rue Sherbrooke Est, Montréal', // Le local A-4452 est indiqué sur la page Contact.
	'adresse_carte'     => '3800 rue Sherbrooke Est, Montréal, QC H1X 2A2', // Sans le local : Google Maps ne le connaît pas.
);

// Logos en liens. Le texte « nom » devient l'alt de l'image : c'est ce que le lecteur d'écran
// annonce, donc il décrit la destination du lien. « classe » est facultative.
$pied_de_page_filiales = array(
	array(
		'url'     => 'https://fneeq.qc.ca/fr/',
		'image'   => 'logo-fneeq.png',
		'nom'     => 'FNEEQ, Fédération nationale des enseignantes et des enseignants du Québec',
		'largeur' => 75,
	),
	array(
		'url'     => 'https://www.csn.qc.ca/',
		'image'   => 'logo-csn.png',
		'nom'     => 'CSN, Confédération des syndicats nationaux',
		'largeur' => 30,
		'classe'  => 'pied-de-page__lien-logo--rond', // Le logo est carré sur fond blanc : on le découpe en cercle.
	),
);

$pied_de_page_reseaux = array(
	array(
		'url'     => 'https://www.facebook.com/SPPCM-Syndicat-des-profs-du-Coll%C3%A8ge-de-Maisonneuve-269189569775065/',
		'image'   => 'icone-facebook.png',
		'nom'     => 'Page Facebook du SPPCM',
		'largeur' => 30,
		'classe'  => 'pied-de-page__lien-logo--agrandir', // Le logo grossit un peu au survol.
	),
);

$pied_de_page_college = array(
	'url'   => 'https://www.cmaisonneuve.qc.ca/', // Adresse du site du Collège.
	'image' => 'logo-college-maisonneuve.png', // Logo carré, 180 px de côté.
	'nom'   => 'Collège de Maisonneuve', // Texte visible à côté du logo : c'est le nom du lien.
	'titre' => 'Aller au site du Collège de Maisonneuve', // Infobulle au survol (attribut title).
);

// Crédits : l'équipe qui a conçu et programmé le site, dans l'ordre alphabétique des prénoms.
// Chaque nom mène au profil LinkedIn de la personne ; sans adresse (''), le nom s'affiche sans lien.
$pied_de_page_equipe = array(
	array( 'nom' => 'Batoul', 'linkedin' => 'https://www.linkedin.com/in/batoul-fakih-369452438/' ), // Nom affiché et adresse LinkedIn de Batoul.
	array( 'nom' => 'Joshua Ouellette', 'linkedin' => 'https://www.linkedin.com/in/joshua-ouellette-6406341a3/' ), // Nom affiché et adresse LinkedIn de Joshua.
	array( 'nom' => 'Olivier Paulin', 'linkedin' => 'https://www.linkedin.com/in/olivier-paulin-16b753350/' ), // Nom affiché et adresse LinkedIn d'Olivier Paulin.
	array( 'nom' => 'Olivier Vernet', 'linkedin' => 'https://www.linkedin.com/in/oliviervernet/' ), // Nom affiché et adresse LinkedIn d'Olivier Vernet.
);

// Adresse web du dossier d'images du pied de page, dans le thème enfant.
$pied_de_page_images = get_stylesheet_directory_uri() . '/images/pied-de-page/';

/**
 * Affiche un logo cliquable du pied de page.
 * Une fonction évite de répéter le même balisage pour les affiliations syndicales et les réseaux.
 *
 * @param array  $lien    Un élément des tableaux ci-dessus (url, image, nom, largeur, classe).
 * @param string $dossier Adresse web du dossier d'images.
 */
if ( ! function_exists( 'pied_de_page_afficher_logo' ) ) : // Évite une erreur si footer.php est chargé deux fois.
function pied_de_page_afficher_logo( $lien, $dossier ) {
	?>
	<a class="pied-de-page__lien-logo <?php echo esc_attr( $lien['classe'] ?? '' ); ?>" href="<?php echo esc_url( $lien['url'] ); ?>" target="_blank" rel="noopener">
		<img src="<?php echo esc_url( $dossier . $lien['image'] ); ?>" alt="<?php echo esc_attr( $lien['nom'] ); ?>" width="<?php echo esc_attr( $lien['largeur'] ); ?>" height="30" loading="lazy" decoding="async">
		<span class="screen-reader-text">(nouvel onglet)</span>
	</a>
	<?php
}
endif;
?>

	<!-- .fond-fonce : préréglage de couleurs (fond bordeaux, texte blanc) défini dans _colors.scss -->
	<footer id="colophon" class="site-footer pied-de-page fond-fonce">
		<div class="pied-de-page__contenu">

			<div class="pied-de-page__identite">
				<a class="pied-de-page__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img src="<?php echo esc_url( $pied_de_page_images . 'logo-sppcm.png' ); ?>" alt="SPPCM, retour à l'accueil" width="114" height="30" loading="lazy" decoding="async">
				</a>
				<p class="pied-de-page__nom">Syndicat des professeures et professeurs du Collège de Maisonneuve</p>
			</div>

			<section class="pied-de-page__contact" aria-labelledby="pied-de-page-titre-contact">
				<h2 id="pied-de-page-titre-contact" class="pied-de-page__titre">Contact</h2>
				<!-- <address> : coordonnées du propriétaire du site. Chaque ligne est un lien. -->
				<address class="pied-de-page__coordonnees">
					<a href="<?php echo esc_url( $pied_de_page_coordonnees['telephone_lien'], array( 'tel' ) ); ?>"><?php echo esc_html( $pied_de_page_coordonnees['telephone_affiche'] ); ?></a>
					<a href="<?php echo esc_url( 'mailto:' . $pied_de_page_coordonnees['courriel'] ); ?>"><?php echo esc_html( $pied_de_page_coordonnees['courriel'] ); ?></a>
					<a href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $pied_de_page_coordonnees['adresse_carte'] ) ); ?>"><?php echo esc_html( $pied_de_page_coordonnees['adresse_affichee'] ); ?></a>
				</address>
			</section>

			<section class="pied-de-page__filiales" aria-labelledby="pied-de-page-titre-affiliations"><?php // Logos de la FNEEQ et de la CSN. ?>
				<h2 id="pied-de-page-titre-affiliations" class="pied-de-page__titre">Affiliations syndicales</h2><?php // Titre demandé par la cliente. ?>
				<ul class="pied-de-page__liste-logos">
					<?php foreach ( $pied_de_page_filiales as $pied_de_page_lien ) : ?>
						<li><?php pied_de_page_afficher_logo( $pied_de_page_lien, $pied_de_page_images ); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>

			<section class="pied-de-page__reseaux" aria-labelledby="pied-de-page-titre-reseaux">
				<h2 id="pied-de-page-titre-reseaux" class="pied-de-page__titre">Réseaux sociaux</h2>
				<?php if ( is_active_sidebar( 'pied-de-page-reseaux' ) ) : // Les réseaux choisis dans Apparence > Widgets. ?>
					<?php dynamic_sidebar( 'pied-de-page-reseaux' ); ?>
				<?php else : // Zone vide : on garde le lien Facebook du thème. ?>
					<ul class="pied-de-page__liste-logos">
						<?php foreach ( $pied_de_page_reseaux as $pied_de_page_lien ) : ?>
							<li><?php pied_de_page_afficher_logo( $pied_de_page_lien, $pied_de_page_images ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</section>

			<div class="pied-de-page__bas">
				<a class="pied-de-page__college" href="<?php echo esc_url( $pied_de_page_college['url'] ); ?>" title="<?php echo esc_attr( $pied_de_page_college['titre'] ); ?>" target="_blank" rel="noopener"><?php // Lien vers le site du Collège, dans un nouvel onglet, avec une infobulle. ?>
					<img src="<?php echo esc_url( $pied_de_page_images . $pied_de_page_college['image'] ); ?>" alt="" width="44" height="44" loading="lazy" decoding="async"><?php // alt vide : le nom écrit à côté suffit au lecteur d'écran. ?>
					<span class="pied-de-page__college-nom"><?php echo esc_html( $pied_de_page_college['nom'] ); ?></span><?php // Nom du Collège affiché à côté du logo. ?>
					<span class="screen-reader-text">(nouvel onglet)</span>
				</a>
				<div class="pied-de-page__mentions"><?php // Droits d'auteur, puis crédits de l'équipe dessous. ?>
					<p class="pied-de-page__droits">
						<?php
						// wp_date( 'Y' ) : l'année courante, selon le fuseau horaire réglé dans WordPress.
						echo esc_html( '© ' . wp_date( 'Y' ) . ' SPPCM, le Syndicat des professeures et professeurs du Collège de Maisonneuve. Tous droits réservés.' );
						?>
					</p>
					<p class="pied-de-page__credits"><?php // Crédits : une phrase avec les noms de l'équipe, chacun cliquable vers son LinkedIn. ?>
						<?php
						$pied_de_page_nombre_membres = count( $pied_de_page_equipe ); // Nombre de noms à afficher.
						echo esc_html( 'Site conçu et programmé par ' ); // Début de la phrase.
						foreach ( $pied_de_page_equipe as $position => $membre ) : // Passe chaque membre de l'équipe, dans l'ordre du tableau.
							if ( $position > 0 ) : // À partir du deuxième nom, il faut un séparateur avant le nom.
								echo esc_html( $pied_de_page_nombre_membres - 1 === $position ? ' et ' : ', ' ); // « et » avant le dernier nom, une virgule avant les autres.
							endif; // Fin du séparateur.
							if ( $membre['linkedin'] ) : // La personne a une adresse LinkedIn : son nom devient un lien.
								printf(
									'<a href="%1$s" target="_blank" rel="noopener">%2$s<span class="screen-reader-text"> (profil LinkedIn, nouvel onglet)</span></a>', // Lien : le nom visible, plus une précision lue seulement par les lecteurs d'écran.
									esc_url( $membre['linkedin'] ), // Adresse du profil LinkedIn, nettoyée.
									esc_html( $membre['nom'] ) // Nom de la personne, nettoyé.
								); // Fin du lien.
							else : // Pas encore d'adresse LinkedIn pour cette personne.
								echo esc_html( $membre['nom'] ); // Le nom s'affiche en texte simple.
							endif; // Fin du choix entre lien et texte.
						endforeach; // Fin de la liste des membres.
						echo esc_html( '.' ); // Point final de la phrase.
						?>
					</p>
				</div>
			</div>

		</div><!-- .pied-de-page__contenu -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
