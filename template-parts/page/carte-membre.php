<?php 
$membres = new WP_Query( array(
    'post_type'      => 'membre',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
) );
?>

<div>
    <h2>ici</h2>
</div>