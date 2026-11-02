php
<li class="carte">
<a class="carte__lien" href="<?php the_permalink(); ?>">
<?php if ( has_post_thumbnail() ) : ?>
<?php the_post_thumbnail( 'medium', [ 'class' => 'carte__image' ] ); ?>
<?php else : ?>
<img class="carte__image" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/cropped-sppcm_logo_rgb.png' ); ?>" alt="">
<?php endif; ?>
<h3 class="carte__titre"><?php the_title(); ?></h3>
<p class="carte__date"><?php echo esc_html( get_the_date() ); ?></p>
</a>
</li>