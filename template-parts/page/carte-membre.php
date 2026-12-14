<?php 
/** 
 * Carte d'un membre du comité exécutif (gabarit Comité exécutif), dans la boucle des membres. 
 * Sans photo, la carte montre l'image de remplacement, au même format. 
 */ 
 
$prenom   = get_field( 'membre_prenom' ); 
$nom      = get_field( 'membre_nom' ); 
$role     = get_field( 'membre_role' ); 
$photo    = get_field( 'membre_photo' ); 
$local    = get_field( 'membre_local' ); 
$courriel = get_field( 'membre_courriel' ); 
$lien     = get_field( 'membre_lien' ); 
$description = get_field( 'membre_description' );
?> 
<article class="carte-membre"> 
	<?php if ( $photo ) : ?> 
		<?php echo wp_get_attachment_image( $photo['ID'], 'photo-membre', false, array( 'class' => 'carte-membre__photo', 'alt' => '' ) ); ?> 
	<?php else : ?> 
		<img class="carte-membre__photo" src="<?php echo get_stylesheet_directory_uri(); ?>/images/comite-executif/photo-remplacement.svg" alt=""> 
	<?php endif; ?> 
 
	<div class="carte-membre__texte"> 
		<h3 class="carte-membre__nom"><?php echo esc_html( $prenom . ' ' . $nom ); ?></h3> 
		<p class="carte-membre__role"><?php echo esc_html( $role ); ?></p> 
		<p class="carte-membre__role"><?php echo esc_html( $description ); ?></p> 
 
		<ul class="carte-membre__coordonnees"> 
			<?php if ( $local ) : ?> 
				<li>Local <?php echo esc_html( $local ); ?></li> 
			<?php endif; ?> 
			<?php if ( $courriel ) : ?> 
				<li><a href="mailto:<?php echo antispambot( $courriel ); ?>"><?php echo antispambot( $courriel ); ?></a></li> 
			<?php endif; ?> 
		</ul> 
 
		<?php if ( $lien ) : ?> 
			<a class="carte-membre__lien" href="<?php echo esc_url( $lien ); ?>">En savoir plus<span class="screen-reader-text"> sur <?php echo esc_html( $prenom . ' ' . $nom ); ?></span></a> 
		<?php endif; ?> 
	</div> 
</article> 