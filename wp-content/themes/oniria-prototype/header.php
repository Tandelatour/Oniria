<?php
/** En-tête commun : logo, navigation principale et bouton Donar. */
$actual = is_front_page() ? 'inicio' : (is_home() ? 'blog' : (is_page() ? get_post_field('post_name', get_queried_object_id()) : ''));
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenido">Ir al contenido principal</a>
<header class="site-header">
    <nav class="nav" aria-label="Navegación principal">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
            <img src="<?php echo esc_url(oniria_img('logo.png')); ?>" alt="" width="74" height="74">
            <span>Oniria</span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-principal">Menú</button>
        <ul class="menu" id="menu-principal">
            <?php foreach (oniria_pages() as $slug => $title) : ?>
                <li class="<?php echo 'donar' === $slug ? 'menu-donar' : ''; ?>">
                    <a href="<?php echo esc_url(oniria_url($slug)); ?>"<?php echo $actual === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html($title); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
