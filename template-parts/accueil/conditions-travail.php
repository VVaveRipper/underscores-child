<?php
/**
 * Accueil · Conditions de travail
 *
 * Maquette mobile (Figma, page Design 2) : titre, texte, image, bouton « Voir page »,
 * décor en polygones.
 *
 * Contenu : champs ACF de la page d'accueil, groupe « Accueil · Conditions de travail »
 * (conditions_texte, conditions_image, conditions_page).
 * Sans photo choisie dans l'admin, la photo du thème s'affiche à la place.
 * Sans texte ou sans page choisie, le texte ou le bouton ne s'affiche pas.
 *
 * Styles : sass/accueil/_conditions-travai.scss
 */

$champs = sppcm_champs_accueil();               // Champs ACF de la page d'accueil (fonction dans functions.php).
$texte  = $champs['conditions_texte'] ?? '';    // Texte de la section ; vide s'il n'a pas été rempli.
$image  = $champs['conditions_image'] ?? null;  // Photo choisie dans la médiathèque, sous forme de tableau ACF ; null s'il n'y en a pas.
$lien   = $champs['conditions_page'] ?? '';     // Adresse de la page vers laquelle mène le bouton ; vide si aucune page n'est choisie.
?>
<section class="accueil-conditions-travail" aria-labelledby="accueil-conditions-travail-titre">
    <div class="vec-CondTrav-1"></div>
    <h2 id="accueil-conditions-travail-titre" class="accueil-conditions-travail__titre">Conditions de travail</h2>
    <div class="accueil-conditions-travail-contenu">
        <div class="accueil-conditions-travail-textes">
            <?php if ( $texte ) : // Vérifie que le texte a été rempli dans l'admin. ?>
                <?php echo wpautop( esc_html( $texte ) ); // esc_html() neutralise le HTML tapé ; wpautop() transforme chaque paragraphe du champ en balise <p>. ?>
            <?php endif; // Fin du « si le texte est rempli ». ?>

            <?php if ( $lien ) : // Vérifie qu'une page a été choisie pour le bouton. ?>
                <a class="bouton carte__bouton accueil-conditions-travail__bouton" href="<?php echo esc_url( $lien ); ?>">Voir page<span class="screen-reader-text"> : Conditions de travail</span></a><?php // Lien vers la page choisie ; même style que les boutons « Voir page » des cartes ; le texte caché précise la destination au lecteur d'écran. ?>
            <?php endif; // Fin du « si une page est choisie ». ?>
        </div>

        <?php if ( $image ) : // Vérifie qu'une photo a été choisie dans l'admin. ?>
            <?php
            echo wp_get_attachment_image(                                   // Écrit la balise <img> complète, avec src, srcset, width, height et le texte alternatif de la médiathèque.
                $image['ID'],                                                // Numéro de la photo dans la médiathèque.
                'large',                                                     // Taille de départ : « large » (1024 px) ; srcset propose aussi les autres tailles.
                false,                                                       // Indique que ce n'est pas une icône.
                [                                                            // Début des attributs ajoutés à la balise <img>.
                    'class'   => 'accueil-conditions-travail-sideImage',     // Classe utilisée par le Sass pour la forme en polygone.
                    'sizes'   => '(min-width: 1200px) 50vw, 45vw',           // Largeur affichée : la moitié de l'écran en desktop, 45 % en dessous ; le navigateur choisit le bon fichier.
                    'loading' => 'lazy',                                     // La photo se charge seulement quand on approche de la section.
                ]                                                            // Fin des attributs.
            );                                                               // Fin de wp_get_attachment_image().
            ?>
        <?php else : // Aucune photo choisie : on affiche la photo fournie avec le thème. ?>
            <img class="accueil-conditions-travail-sideImage" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/images-SPPCM/greve-5.jpg' ); ?>" alt="" loading="lazy"><?php // Photo de remplacement du dossier du thème ; alt vide : elle est décorative. ?>
        <?php endif; // Fin du choix de la photo. ?>
    </div>
</section>
