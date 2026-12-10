<?php
/** En-tête commun : barre de contact, logo avec signature, navigation et bouton Donar. */
$actual = is_front_page() ? 'inicio' : (is_home() ? 'blog' : (is_page() ? get_post_field('post_name', get_queried_object_id()) : ''));
// En-tête transparent sur les pages qui commencent par un bandeau coloré.
$sobre_banda = 'inicio' === $actual || array_key_exists($actual, oniria_pages());
$c = oniria_contacto();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class($sobre_banda ? 'header-sobre-banda' : 'header-solido'); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenido">Ir al contenido principal</a>
<header class="site-header" id="site-header">
    <div class="topbar">
        <div class="topbar-inner">
            <span><?php echo esc_html($c['lugar']); ?></span>
            <span class="topbar-datos">
                <a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $c['telefono'])); ?>"><?php echo esc_html($c['telefono']); ?></a>
                <a href="mailto:<?php echo esc_attr($c['correo']); ?>"><?php echo esc_html($c['correo']); ?></a>
            </span>
        </div>
    </div>
    <nav class="nav" aria-label="Navegación principal">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="brand-logo"><img src="<?php echo esc_url(oniria_img('logo.png')); ?>" alt="" width="56" height="56"></span>
            <span class="brand-texto">
                <span class="brand-nombre">Oniria</span>
                <span class="brand-firma">Consciencia Creativa</span>
            </span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-principal"><span class="menu-toggle-barras" aria-hidden="true"></span>Menú</button>
        <ul class="menu" id="menu-principal">
            <?php foreach (oniria_pages() as $slug => $title) : ?>
                <li class="<?php echo 'donar' === $slug ? 'menu-donar' : ''; ?>">
                    <a href="<?php echo esc_url(oniria_url($slug)); ?>"<?php echo $actual === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html($title); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
