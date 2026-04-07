<?php get_header(); ?>

<h1>Hello IMDEX 🚀</h1>

<?php
if (have_posts()) :
    while (have_posts()) : the_post();

        the_content(); // shows [recent_news]

        ?>
        <div class="client-slider">
<?php
$page_id = 13;

$logos = [
    get_field('client_logo_1', $page_id),
    get_field('client_logo_2', $page_id),
    get_field('client_logo_3', $page_id),
    get_field('client_logo_4', $page_id),
    get_field('client_logo_5', $page_id),
    get_field('client_logo_6', $page_id)
];

foreach($logos as $logo) {
    if($logo) {
        echo '<div><img src="'.$logo['url'].'" style="max-width:150px;"></div>';
    }
}
?>
</div>
        <?php

    endwhile;
endif;
?>

<?php get_footer(); ?>