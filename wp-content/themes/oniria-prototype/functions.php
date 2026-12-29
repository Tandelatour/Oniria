<?php
/**
 * Oniria Prototype — réglages du thème, navigation et pages du site.
 */

const ONIRIA_VERSION = '0.20.0';

require_once __DIR__ . '/inc/idiomas.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/eleccion.php';
require_once __DIR__ . '/inc/museo.php';
require_once __DIR__ . '/inc/componer.php';

add_action('wp_enqueue_scripts', function () {
    // Polices hébergées sur le site (assets/fonts) : aucune requête vers Google, donc aucune donnée de visite transmise.
    wp_enqueue_style('oniria-fonts', get_theme_file_uri('assets/fonts.css'), [], ONIRIA_VERSION);
    wp_enqueue_style('oniria-style', get_stylesheet_uri(), ['oniria-fonts'], ONIRIA_VERSION);
    wp_enqueue_script('oniria-nav', get_theme_file_uri('assets/js/nav.js'), [], ONIRIA_VERSION, ['strategy' => 'defer', 'in_footer' => true]);
    wp_enqueue_script('oniria-anima', get_theme_file_uri('assets/js/anima.js'), [], ONIRIA_VERSION, ['strategy' => 'defer', 'in_footer' => true]);
});

/**
 * Animations douces : décide AVANT l'affichage si la page s'anime (classe html.anim),
 * pour qu'aucun bloc n'apparaisse puis disparaisse. Pas d'animation si le système demande
 * de réduire les mouvements, ou si la personne l'a demandé avec le bouton du pied de page (html.calma).
 * Si anima.js ne se charge pas, tout redevient visible au bout de 3 s.
 */
add_action('wp_head', function () {
    echo "<script>(function(d){try{if(localStorage.getItem('oniria-calma')){d.classList.add('calma');return}}catch(e){}"
        . "if(!window.matchMedia||matchMedia('(prefers-reduced-motion: reduce)').matches)return;"
        . "d.classList.add('anim');setTimeout(function(){if(!window.oniriaAnima)d.classList.remove('anim')},3000)})(document.documentElement);</script>\n";
}, 1);

add_theme_support('title-tag');
add_theme_support('post-thumbnails');

/**
 * Pages du site (slug => titre). Le thème fournit un modèle page-{slug}.php pour chacune.
 */
function oniria_pages(): array
{
    return [
        'servicios' => oniria_t('Servicios'),
        'formacion' => oniria_t('Diplomados'),
        'nosotras'  => oniria_t('Quiénes somos'),
        'equipo'    => oniria_t('Equipo'),
        'sumate'    => oniria_t('Súmate'),
        'blog'      => oniria_t('Blog'),
        'contacto'  => oniria_t('Contacto'),
        'aviso-de-privacidad' => oniria_t('Aviso de privacidad'),
        'aviso-legal'         => oniria_t('Aviso legal'),
    ];
}

/** Pages légales, liées depuis le pied de page (hors menu). */
function oniria_paginas_legales(): array
{
    return ['aviso-de-privacidad', 'aviso-legal'];
}

/**
 * Données des pages légales. Les champs vides s'affichent surlignés « por completar » :
 * à remplir avec les informations de l'acte constitutif de l'A.C. avant la mise en ligne.
 */
function oniria_legal(): array
{
    return [
        'razon'         => 'Oniria Consciencia Creativa, A.C.',
        'rfc'           => '',
        'domicilio'     => '',
        'representante' => '',
        'hosting'       => 'Hostinger International Ltd., 61 Lordou Vironos Street, 6023 Larnaca, ' . oniria_t('Chipre') . ' (hostinger.com)',
    ];
}

/** Paragraphe légal échappé, avec les jetons {…} remplacés par les données (ou un repère surligné). */
function oniria_legal_texto(string $texto): string
{
    $c     = oniria_contacto();
    $datos = oniria_legal() + [
        'correo'   => $c['correo'],
        'telefono' => $c['telefono'],
        'sitio'    => preg_replace('#^https?://|/$#', '', home_url('/')),
    ];
    $html = esc_html($texto);
    return preg_replace_callback('/\{(\w+)\}/', function ($m) use ($datos) {
        if ('privacidad' === $m[1]) {
            return sprintf('<a href="%s">%s</a>', esc_url(oniria_url('aviso-de-privacidad')), esc_html(mb_strtolower(oniria_t('Aviso de privacidad'))));
        }
        if ('correo' === $m[1]) {
            return sprintf('<a href="mailto:%1$s">%1$s</a>', esc_html($datos['correo']));
        }
        $valor = $datos[$m[1]] ?? '';
        return '' !== $valor ? esc_html($valor) : '<mark class="por-completar">[' . esc_html($m[1]) . ' — ' . esc_html(oniria_t('por completar')) . ']</mark>';
    }, $html);
}

/**
 * Menu principal, à plat : slug => [titre, pages qui allument l'entrée].
 * L'équipe est rattachée à Quiénes somos ; le blog reste hors du menu tant qu'il n'a pas d'articles.
 */
function oniria_menu(): array
{
    return [
        'servicios' => [oniria_t('Servicios'), ['servicios']],
        'formacion' => [oniria_t('Diplomados'), ['formacion']],
        'nosotras'  => [oniria_t('Quiénes somos'), ['nosotras', 'equipo']],
        'sumate'    => [oniria_t('Súmate'), ['sumate']],
        'contacto'  => [oniria_t('Contacto'), ['contacto']],
    ];
}

/**
 * Axe esthétique à l'essai : '' (actuel), 'herbier' (papier déchiré, pastilles, fleurs au trait)

 * 'editorial' (clair, typographique, filets), 'calido' (entre-deux chaleureux, sur la base Herbier)
 * 'nocturno' (Sitio 2 : fond nuit, photos noir et blanc, grande typographie) 'vivo' (Sitio 3 : couleurs saturées, joyeux) ou 'materia' (Sitio 4 : revue d'art, toile de pigments), ces trois-là sur la base Herbier, ou 'museo' (Sitio 5 : voir inc/museo.php). Ajouté en classe du <body>.
 */
function oniria_axe(): string
{
    return (string) apply_filters('oniria_axe', 'calido');
}
add_filter('body_class', function (array $classes) {
    if (oniria_axe()) {
        // 'calido' = entre-deux : la base Herbier, réchauffée (aplats de couleur, aquarelle, écriture manuscrite, visages).
        if (in_array(oniria_axe(), ['calido', 'nocturno', 'vivo', 'materia'], true)) {
            $classes[] = 'axe-herbier';
        }
        $classes[] = 'axe-' . oniria_axe();
    }
    return $classes;
});

/** Titre dont le dernier mot passe en italique (« Arte para transformar <em>realidades</em> »). */
function oniria_titulo_em(string $titulo): string
{
    $partes = preg_split('/\s+(?=\S+$)/u', trim($titulo));
    return 2 === count($partes) ? esc_html($partes[0]) . ' <em>' . esc_html($partes[1]) . '</em>' : esc_html($titulo);
}

/**
 * Photos : un léger traitement harmonise toutes les photos avec la charte (tons chauds, saturation adoucie).
 * Les photos qui détonnent reçoivent une correction plus marquée :
 * 'vivo' = couleurs trop vives, 'frio' = dominante bleue ou verte, 'oscuro' = trop sombre et contrasté.
 */
function oniria_foto_tono(string $file): string
{
    $tonos = [
        'pexels-cottonbro-7117276.webp'                   => 'vivo',
        'pexels-emeverydayliving-9743882.webp'            => 'vivo',
        'pexels-jadson-thomas-164235-542556.webp'         => 'vivo',
        'pexels-jhovani-morales-242490132-13401924.webp'  => 'vivo',
        'pexels-hannah-barata-776560167-27865630.webp'    => 'vivo',
        'pexels-hannah-barata-776560167-27865631.webp'    => 'vivo',
        'pexels-hannah-barata-776560167-27865633.webp'    => 'vivo',
        'pexels-kolkatarchobiwala-30575027.webp'          => 'frio',
        'pexels-emma-mayo-147013879-34432480.webp'        => 'frio',
        'pexels-bobotaks-4583874.webp'                    => 'frio',
        'pexels-nadin-nandin-134952564-39790962.webp'     => 'frio',
        'pexels-rahulp9800-3893650.webp'                  => 'oscuro',
        'pexels-vladimirsrajber-13755604.webp'            => 'oscuro',
    ];
    return $tonos[basename($file)] ?? '';
}

/** Balise <img> d'une photo de la galerie, avec son traitement colorimétrique. */
function oniria_foto(string $file, string $class = '', string $alt = '', bool $lazy = true): string
{
    $tono    = oniria_foto_tono($file);
    $classes = trim('foto-oniria ' . ($tono ? 'foto-' . $tono . ' ' : '') . $class);
    return sprintf(
        '<img class="%s" src="%s" alt="%s"%s>',
        esc_attr($classes),
        esc_url(oniria_img(str_contains($file, '/') ? $file : 'galeria/' . $file)),
        esc_attr($alt),
        $lazy ? ' loading="lazy"' : ''
    );
}

/** Équipe : slug de la page dédiée d'une personne (prénom-nom, sans accents). */
function oniria_persona_slug(array $persona): string
{
    return sanitize_title(remove_accents($persona['nombre']));
}

/** Personne affichée sur sa page dédiée (/equipo/<slug>/), ou null. */
function oniria_persona_actual(): ?array
{
    $slug = (string) get_query_var('oniria_persona');
    if ('' === $slug || 'equipo' !== oniria_actual()) {
        return null;
    }
    foreach (oniria_datos('equipo') as $persona) {
        if (oniria_persona_slug($persona) === $slug) {
            return $persona;
        }
    }
    return null;
}

/** Portrait aquarelle, ou monogramme (prénom + premier nom de famille) s'il n'y a pas encore de photo. */
function oniria_retrato(array $persona): void
{
    if ($persona['foto']) {
        printf('<img src="%s" alt="%s" loading="lazy">', esc_url(oniria_img('equipo/' . $persona['foto'])), esc_attr(sprintf(oniria_t('Retrato en acuarela de %s'), $persona['nombre'])));
        return;
    }
    $partes   = preg_split('/\s+/', trim($persona['nombre']));
    $apellido = $partes[max(1, count($partes) - 2)] ?? '';
    printf('<span class="persona-monograma" aria-hidden="true"><span>%s</span><span>%s</span></span>', esc_html(mb_substr($partes[0], 0, 1)), esc_html(mb_substr($apellido, 0, 1)));
}

/** URL de la page dédiée d'une personne. */
function oniria_persona_url(array $persona, ?string $lang = null): string
{
    return oniria_url('equipo', $lang) . oniria_persona_slug($persona) . '/';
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
add_action('init', function () {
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
