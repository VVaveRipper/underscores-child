<li class="carte">
    <a class="carte__lien" href="<?php the_permalink(); ?>">
    <?php if ( has_post_thumbnail() ) : ?>
        <?php the_post_thumbnail( 'medium', [ 'class' => 'carte__image' ] ); ?>
    <?php else : ?>
        <img class="carte__image" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/cropped-sppcm_logo_rgb.png' ); ?>" alt="">
    <?php endif; ?>
    </a>
</li>




