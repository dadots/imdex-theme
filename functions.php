<?php
function imdex_enqueue_assets() {

    $theme_version = wp_get_theme()->get('Version');

    /* ---------- STYLES ---------- */

    wp_enqueue_style(
        'imdex-style',
        get_stylesheet_uri(),
        [],
        $theme_version
    );

    // Slick CSS
    wp_enqueue_style(
        'slick-css',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
        [],
        '1.8.1'
    );

    wp_enqueue_style(
        'slick-theme-css',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css',
        ['slick-css'],
        '1.8.1'
    );

    /* ---------- MAIN CSS FILES (with cache busting) ---------- */

    $css_files = [
        'scrollProgress' => '/assets/css/sections/scrollProgress.css',
        // 'base' => '/assets/css/base/reset.css',
        // 'typography' => '/assets/css/base/typography.css',
        'header' => '/assets/css/layout/header.css',
        'animations' => '/assets/css/components/animations.css',
        'hero' => '/assets/css/sections/hero.css',
        'features' => '/assets/css/sections/features.css',
        'products' => '/assets/css/sections/products.css',
        'values' => '/assets/css/sections/values.css',
        'clients' => '/assets/css/sections/clients.css',
        'news' => '/assets/css/sections/news.css',
        'footer' => '/assets/css/sections/footer.css',
        'scrollToTop' => '/assets/css/sections/scrollToTop.css',
    ];

    foreach ($css_files as $handle => $path) {
        wp_enqueue_style(
            $handle,
            get_template_directory_uri() . $path,
            [],
            filemtime(get_template_directory() . $path)
        );
    }

    /* ---------- SCRIPTS ---------- */

    wp_enqueue_script('jquery');

    wp_enqueue_script(
        'slick-js',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
        ['jquery'],
        '1.8.1',
        true
    );

    wp_enqueue_script(
        'imdex-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        ['jquery', 'slick-js'],
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );

    /* ---------- CUSTOM JS FILES ---------- */
    wp_enqueue_script(
        'nav-js',
        get_template_directory_uri() . '/assets/js/nav.js',
        ['imdex-main-js'],
        filemtime(get_template_directory() . '/assets/js/nav.js'),
        true
    );

    wp_enqueue_script(
        'animations-js',
        get_template_directory_uri() . '/assets/js/animations.js',
        ['imdex-main-js'],
        filemtime(get_template_directory() . '/assets/js/animations.js'),
        true
    );

    wp_enqueue_script(
        'hero-js',
        get_template_directory_uri() . '/assets/js/hero.js',
        ['imdex-main-js'],
        filemtime(get_template_directory() . '/assets/js/hero.js'),
        true
    );
}
add_action('wp_enqueue_scripts', 'imdex_enqueue_assets');


/* ================= DEFER JS ================= */

function imdex_add_defer($tag, $handle) {

    $scripts_to_defer = [
        'imdex-main-js',
        'slick-js',
        'nav-js',
        'animations-js',
        'hero-js'
    ];

    if (in_array($handle, $scripts_to_defer)) {
        if (false === strpos($tag, 'defer')) {
            $tag = str_replace('<script ', '<script defer ', $tag);
        }
    }

    return $tag;
}
add_filter('script_loader_tag', 'imdex_add_defer', 10, 2);


/* ================= THEME SETUP ================= */

function imdex_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'imdex_theme_setup');


/* ================= CUSTOM POST TYPE ================= */

function imdex_register_news_cpt() {

    $args = array(
        'label' => 'News',
        'public' => true,
        'menu_icon' => 'dashicons-megaphone',
        'supports' => array('title', 'editor', 'thumbnail'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'news'),
        'show_in_rest' => true
    );

    register_post_type('news', $args);
}
add_action('init', 'imdex_register_news_cpt');


/* ================= SHORTCODE ================= */

function imdex_recent_news_shortcode() {

    $query = new WP_Query(array(
        'post_type' => 'news',
        'posts_per_page' => 3,
        'orderby' => 'date',
        'order' => 'DESC'
    ));

    ob_start();

    if ($query->have_posts()) {

        while ($query->have_posts()) {
            $query->the_post();
            ?>

            <div class="news-card">

                <div class="news-image">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium'); ?>
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/news/news1.webp" alt="<?php the_title(); ?>">
                    <?php endif; ?>
                </div>

                <div class="news-content">
                    <h3><?php the_title(); ?></h3>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                </div>

            </div>

            <?php
        }

        wp_reset_postdata();

    } else {
        ?>

        <div class="news-empty">
            <p>No news available at the moment.</p>
        </div>

        <?php
    }

    return ob_get_clean();
}
add_shortcode('recent_news', 'imdex_recent_news_shortcode');


/* ================= MENUS ================= */

function imdex_register_menus() {
    register_nav_menus(array(
        'primary' => 'Primary Menu',
    ));
}
add_action('after_setup_theme', 'imdex_register_menus');