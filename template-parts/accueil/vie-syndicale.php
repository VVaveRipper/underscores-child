<?php
/**
 * Accueil · Vie syndicale
 *
 * Les 4 premiers comités de l'admin (menu « Comités »), dans le même ordre que la page Vie syndicale.
 * Le bouton « Afficher plus » déplie le mandat sur place : js/AfficherPlus.js, comme sur la page.
 * Sans comité, la section ne s'affiche pas.
 *
 * Styles : sass/accueil/_vie-syndicale.scss
 */

$comites = new WP_Query( array(
    'post_type'      => 'comite',
    'posts_per_page' => 4,
    'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
) );

if ( ! $comites->have_posts() ) {
    return;
}

// Garde les classes de couleur de chaque carte (un, deux, trois, quatre).
$numeros = array( 'un', 'deux', 'trois', 'quatre' );
?>

<section class="accueil-vie-syndicale" aria-labelledby="accueil-vie-syndicale-titre">
    <h2 id="accueil-vie-syndicale-titre" class="accueil-vie-syndicale__titre">Vie syndicale</h2>
    <p>Les comités syndicaux du SPPCM et leur mandat.</p>
    <div class="accueil-vie-syndicale-contenu">
        <?php while ( $comites->have_posts() ) : $comites->the_post(); ?>
            <?php
            $responsable = get_field( 'comite_responsable' );
            $id_mandat   = 'accueil-mandat-comite-' . get_the_ID();

            // Un point du mandat par ligne non vide, comme sur la page Vie syndicale.
            $points = array();
            foreach ( explode( "\n", (string) get_field( 'comite_description' ) ) as $ligne ) {
                if ( trim( $ligne ) != '' ) {
                    $points[] = trim( $ligne );
                }
            }
            ?>
            <section class="accueil-vie-syndicale-comite-<?php echo $numeros[ $comites->current_post ]; ?> section-comite" data-js-component="AfficherPlus">
                <div class="section-comite-entete">
                    <h3><?php the_title(); ?></h3>
                    <?php if ( $responsable ) : ?>
                        <p>Responsable : <?php echo esc_html( $responsable ); ?></p>
                    <?php endif; ?>
                </div>
                <div class="section-comite-body">
                    <div class="carte-comite__mandat" id="<?php echo $id_mandat; ?>">
                        <ul class="carte-comite__points">
                            <?php foreach ( $points as $point ) : ?>
                                <li><?php echo esc_html( $point ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <!-- Caché tant que le script n'a pas vérifié que le mandat dépasse 3 lignes. -->
                    <button class="carte-comite__bouton" type="button" aria-expanded="true" aria-controls="<?php echo $id_mandat; ?>" hidden>
                        <span class="carte-comite__libelle">Afficher plus</span>
                    </button>
                </div>
            </section>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</section>
