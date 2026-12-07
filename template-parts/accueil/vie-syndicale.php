<?php
/**
 * Accueil · Vie syndicale
 *
 * Maquette mobile (Figma, page Design 2) : titre, texte, image, bouton « Voir page »,
 * décor en polygones.
 *
 * Contenu : champs ACF de la page d'accueil, groupe « Accueil · Vie syndicale »
 * (conditions_texte, conditions_image, conditions_page).
 * Sans photo choisie dans l'admin, la photo du thème s'affiche à la place.
 * Sans texte ou sans page choisie, le texte ou le bouton ne s'affiche pas.
 *
 * Styles : sass/accueil/_vie-syndicale.scss
 */

?>

<section class="accueil-vie-syndicale" aria-labelledby="accueil-vie-syndicale-titre">
    <h2 id="accueil-vie-syndicale-titre" class="accueil-vie-syndicale__titre">Vie syndicale</h2>
    <p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien </p>
    <div class="accueil-vie-syndicale-contenu">
        <section class="accueil-vie-syndicale-comite-un section-comite">
            <div class="section-comite-entete">
                <h3>Comité de mobilisation</h3>
                <p>Présenté par Julie Beauchamp</p>
            </div>
            <div class="section-comite-body">
                <p>
                    Mobilisation des enseignant/es dans le but de mettre à 
                    exécution les plans d’actions du SPPCM et des organismes 
                    auxquels il est affilié...
                </p>
                <div>
                    <button type="button">Afficher plus</button>
                </div>
            </div>
        </section>
        <section class="accueil-vie-syndicale-comite-deux section-comite">
            <div class="section-comite-entete">
                <h3>Comité sur la diversité et inclusion</h3>
                <p>Présenté par Patrick Lafontaine</p>
            </div>
            <div class="section-comite-body">
                <p>
                    Participez à des activités liées à la reconnaissance des 
                    diversités, ainsi que pour mieux comprendre la réalité des 
                    minorités...
                </p>
                <div>
                    <button type="button">Afficher plus</button>
                </div>
            </div>
        </section>
        <section class="accueil-vie-syndicale-comite-trois section-comite">
            <div class="section-comite-entete">
                <h3>Comité vert</h3>
                <p>Présenté par Julie Beauchamp</p>
            </div>
            <div class="section-comite-body">
                <p>
                    Participez à des campagnes d’appui, et soyez à l’affut de 
                    toute information pertinente quant aux enjeux 
                    environnementaux...
                </p>
                <div>
                    <button type="button">Afficher plus</button>
                </div>
            </div>
        </section>
        <section class="accueil-vie-syndicale-comite-quatre section-comite">
            <div class="section-comite-entete">
                <h3>Comité social</h3>
                <p>Présenté par Julie Beauchamp</p>
            </div>
            <div class="section-comite-body">
                <p>
                    Organisation d’activités et évènements variés du  SPPCM, tel
                     que le party de fin d’année, les activités sociales, les
                     organisations, ...
                </p>
                <div>
                    <button type="button">Afficher plus</button>
                </div>
            </div>
        </section>
    </div>
</section>
