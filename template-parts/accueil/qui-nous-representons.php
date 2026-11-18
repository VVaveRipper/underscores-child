<?php
/**
 * Accueil · Qui nous représentons
 *
 * Maquette mobile (Figma, page Design 2) : titre, image, texte, bouton « Voir la page ».
 *
 * Styles : sass/accueil/_qui-nous-representons.scss
 */
?>
<section class="accueil-qui-nous-representons" aria-labelledby="accueil-qui-nous-representons-titre">
    <div class="vec-Apropos-1"></div>
    <div class="vec-Apropos-2"></div>
    <h2 id="accueil-qui-nous-representons-titre" class="accueil-qui-nous-representons__titre">Qui nous représentons</h2>
    <div class="accueil-qui-nous-representons-contenu">
        <!-- <img class="accueil-qui-nous-representons-sideImage" src="<?php 
            echo esc_url( get_stylesheet_directory_uri() . 
            '/images/images-SPPCM/greve-3.jpg' ); 
        ?>" alt=""> -->
        <div class="accueil-qui-nous-representons-sideImage"></div>
        <?php // Photo de la section ; get_stylesheet_directory_uri() donne l'adresse du dossier du thème enfant. alt vide : image décorative. ?>
    
        <div class="accueil-qui-nous-representons-textes">
            <p>Le SPPCM représente les professeures et professeurs du Collège de
                 Maisonneuve dans leurs relations de travail avec le Collège.
            </p>
            <p>Il est affilié à la Fédération nationale des enseignantes et 
                enseignants du Québec (FNEEQ-CSN).</p>
            <a class="accueil-aPropos-bouton" href="<?php echo esc_url( home_url( '/a-propos-du-sppcm/' ) ); ?>">Voir page -></a>
        </div>
    </div>
</section>