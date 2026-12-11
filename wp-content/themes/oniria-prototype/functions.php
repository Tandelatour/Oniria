<?php
/**
 * Oniria Prototype — réglages du thème, navigation et pages du site.
 */

const ONIRIA_VERSION = '0.9.3';

require_once __DIR__ . '/inc/idiomas.php';

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('oniria-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Homemade+Apple&family=Italianno&family=Jost:wght@300;400;500&display=swap', [], null);
    wp_enqueue_style('oniria-style', get_stylesheet_uri(), ['oniria-fonts'], ONIRIA_VERSION);
    wp_enqueue_script('oniria-nav', get_theme_file_uri('assets/js/nav.js'), [], ONIRIA_VERSION, ['strategy' => 'defer', 'in_footer' => true]);
    if ('nosotras' === oniria_actual()) {
        wp_enqueue_script('oniria-equipo', get_theme_file_uri('assets/js/equipo.js'), [], ONIRIA_VERSION, ['strategy' => 'defer', 'in_footer' => true]);
    }
});

add_theme_support('title-tag');
add_theme_support('post-thumbnails');

/**
 * Pages du site (slug => titre). Le thème fournit un modèle page-{slug}.php pour chacune.
 */
function oniria_pages(): array
{
    return [
        'servicios' => oniria_t('Servicios'),
        'nosotras'  => oniria_t('Nosotras'),
        'blog'      => oniria_t('Blog'),
        'contacto'  => oniria_t('Contacto'),
    ];
}

/**
 * Pages mises de côté : Proyectos (en attendant des projets à montrer) et Donar
 * (en attendant le statut qui autorise les dons). Leur modèle reste dans le thème ;
 * pour les rétablir, les remettre dans oniria_pages() et les retirer d'ici.
 */
function oniria_paginas_retiradas(): array
{
    return ['proyectos', 'donar'];
}

add_action('template_redirect', function () {
    if (is_page(oniria_paginas_retiradas())) {
        wp_safe_redirect(home_url('/'), 302);
        exit;
    }
});

/** Coordonnées et réseaux. Remplir les URL des réseaux pour les afficher en lien. */
function oniria_contacto(): array
{
    return [
        'lugar'    => oniria_t('Xalapa, Veracruz, México'),
        'telefono' => '+52 221 955 3557',
        'correo'   => 'oniriacc@gmail.com',
        'redes'    => [
            'Instagram' => '',
            'Facebook'  => '',
            'LinkedIn'  => '',
        ],
    ];
}

/**
 * URL d'une page du site dans la langue voulue (par défaut la langue affichée),
 * même si la page n'a pas encore été créée dans WordPress. Slug vide : accueil.
 */
function oniria_url(string $slug, ?string $lang = null): string
{
    $lang ??= oniria_lang();
    if ('es' !== $lang) {
        return home_url('/' . $lang . '/' . ('' === $slug ? '' : (oniria_slugs($lang)[$slug] ?? $slug) . '/'));
    }
    if ('' === $slug) {
        return home_url('/');
    }
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page) : home_url('/' . $slug . '/');
}

/** URL d'une image du thème. */
function oniria_img(string $file): string
{
    return get_theme_file_uri('assets/images/' . $file);
}

/**
 * Crée les pages manquantes, règle la page du blog et des permaliens lisibles.
 * S'exécute à l'activation du thème et une fois par version du thème.
 */
function oniria_crear_paginas(): void
{
    foreach (['inicio' => 'Inicio'] + oniria_pages() as $slug => $title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post([
                'post_type'   => 'page',
                'post_status' => 'publish',
                'post_name'   => $slug,
                'post_title'  => $title,
            ]);
        }
    }

    // Page d'accueil statique + page Blog pour les articles, sauf si un réglage existe déjà.
    if (get_option('show_on_front') !== 'page' && !get_option('page_on_front')) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', get_page_by_path('inicio')->ID);
        update_option('page_for_posts', get_page_by_path('blog')->ID);
    }

    if (!get_option('permalink_structure')) {
        update_option('permalink_structure', '/%postname%/');
        flush_rewrite_rules();
    }

    update_option('oniria_paginas_version', ONIRIA_VERSION);
}
add_action('after_switch_theme', 'oniria_crear_paginas');
add_action('admin_init', function () {
    if (get_option('oniria_paginas_version') !== ONIRIA_VERSION) {
        oniria_crear_paginas();
    }
});

/**
 * Le site en ligne a l'extension « Ultimate Addons for Elementor » (header-footer-elementor),
 * dont les modèles d'en-tête et de pied de page Elementor remplacent ceux du thème.
 * Le thème fournit les siens : on désactive ceux de l'extension.
 */
add_filter('hfe_header_enabled', '__return_false', 99);
add_filter('hfe_footer_enabled', '__return_false', 99);
add_filter('hfe_before_footer_enabled', '__return_false', 99);
