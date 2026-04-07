<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<div id="scrollProgress"></div>

<header class="site-header">
    <div class="container header-inner">

        <div class="logo">
            <img src="<?= get_template_directory_uri(); ?>/assets/images/Imdex.svg" alt="IMDEX">
        </div>

        <div class="nav-overlay"></div>
        <nav class="nav">
            <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'nav-menu'
                ));
            ?>
        </nav>

        <!-- Mobile toggle -->
        <div class="nav-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </div>
</header>