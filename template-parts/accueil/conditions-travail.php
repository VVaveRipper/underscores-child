<?php
/**
 * Accueil · Conditions de travail
 *
 * Maquette mobile (Figma, page Design 2) : titre, texte, image, bouton « Voir la page »,
 * décor en polygones.
 *
 * Styles : sass/accueil/_conditions-travail.scss
 */
?>
<section class="accueil-conditions-travail" aria-labelledby="accueil-conditions-travail-titre">
    <h2 id="accueil-conditions-travail-titre" class="accueil-conditions-travail__titre">Conditions de travail</h2>
    <div class="accueil-conditions-travail-contenu">
        <div class="accueil-conditions-travail-textes">
            <p>La convention collective protège vos droits, sur le plan 
                collectif comme individuel : attribution de la charge 
                d'enseignement, accès à la permanence, priorité d'emploi, 
                droits des enseignantes et enseignants non permanents.
            </p>
            <p>Le SPPCM vous accompagne pour les faire respecter.</p>
            <button>Voir page -></button>
        </div>

        <!-- <img class="accueil-conditions-travail-sideImage" src="<?php 
            echo esc_url( get_stylesheet_directory_uri() . 
            '/images/images-SPPCM/greve-5.jpg' ); 
        ?>" alt=""> -->
        <div class="accueil-conditions-travail-sideImage"></div>
        <?php // Photo de la section ; get_stylesheet_directory_uri() donne l'adresse du dossier du thème enfant. alt vide : image décorative. ?>
    </div>
</section>