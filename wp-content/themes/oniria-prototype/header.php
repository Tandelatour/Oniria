<?php
/** En-tête commun : barre de contact, logo avec signature et navigation (avec sous-menus). */
$actual = oniria_actual();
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
<a class="skip-link" href="#contenido"><?php echo esc_html(oniria_t('Ir al contenido principal')); ?></a>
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
    <nav class="nav" aria-label="<?php echo esc_attr(oniria_t('Navegación principal')); ?>">
        <a class="brand" href="<?php echo esc_url(oniria_url('')); ?>">
            <img class="brand-logo" src="<?php echo esc_url(oniria_img('logo-trazo.png')); ?>" alt="" width="360" height="338">
            <span class="brand-texto">
                <span class="brand-nombre">Oniria</span>
                <span class="brand-firma">Consciencia Creativa</span>
            </span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-principal"><span class="menu-toggle-barras" aria-hidden="true"></span><?php echo esc_html(oniria_t('Menú')); ?></button>
        <ul class="menu" id="menu-principal">
            <?php foreach (oniria_menu() as $slug => [$title, $hijos]) :
                $slugs_hijos = array_column($hijos, 1);
                $en_rama     = $actual === $slug || in_array($actual, $slugs_hijos, true);
                ?>
                <li class="<?php echo $hijos ? 'menu-con-sub' : ''; ?>">
                    <a href="<?php echo esc_url(oniria_url($slug)); ?>"<?php echo $en_rama ? ' aria-current="page"' : ''; ?>><?php echo esc_html($title); ?></a>
                    <?php if ($hijos) : ?>
                        <ul class="submenu">
                            <?php foreach ($hijos as [$t, $s, $ancla]) : ?>
                                <li><a href="<?php echo esc_url(oniria_url($s) . ($ancla ? '#' . $ancla : '')); ?>"><?php echo esc_html($t); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
