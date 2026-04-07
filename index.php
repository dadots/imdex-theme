<?php get_header(); ?>

<h1>Hello IMDEX 🚀</h1>

<?php
if (have_posts()) :
    while (have_posts()) : the_post();
        the_content(); // THIS DISPLAYS YOUR SHORTCODE
    endwhile;
endif;
?>

<?php get_footer(); ?>

<?php get_footer(); ?>