<?php
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('oniria-fonts', 'https://fonts.googleapis.com/css2?family=Italianno&family=Jost:wght@300;400;500&display=swap', [], null);
    wp_enqueue_style('oniria-style', get_stylesheet_uri(), ['oniria-fonts'], '0.2.0');
});

add_theme_support('title-tag');
add_theme_support('post-thumbnails');
