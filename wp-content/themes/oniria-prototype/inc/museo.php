<?php
/**
 * Sitio 5 « Museo » (29/12) : élégance de musée, fonds unis, découpes nettes, couleurs exactes de la charte,
 * images abstraites et surréalistes, et l'atelier « Crea tu propia obra » (assets/js/taller.js).
 * L'accueil a son propre modèle (parts/museo-inicio.php) ; les pages intérieures gardent leur modèle,
 * avec un bandeau (parts/museo-hero.php) et une feuille de style (assets/css/museo.css) à elles.
 */
function oniria_es_museo(): bool
{
    return 'museo' === oniria_axe();
}

add_action('wp_enqueue_scripts', function () {
    if (!oniria_es_museo()) {
        return;
    }
    wp_enqueue_style('oniria-museo', get_theme_file_uri('assets/css/museo.css'), ['oniria-style'], ONIRIA_VERSION);
    if (is_front_page()) {
        wp_enqueue_script('oniria-taller', get_theme_file_uri('assets/js/taller.js'), [], ONIRIA_VERSION, ['strategy' => 'defer', 'in_footer' => true]);
    }
}, 20);

/** Image du bandeau de chaque page intérieure : [fichier, découpe, couleur de l'aplat posé derrière]. */
function oniria_museo_portada(string $slug): array
{
    return [
        'servicios' => ['equilibrio.webp', 'arco', 'terracotta'],
        'formacion' => ['arcadas.webp', 'arco', 'gold'],
        'nosotras'  => ['escalera.webp', 'arco', 'teal'],
        'equipo'    => ['manos.webp', 'recorte', ''],
        'sumate'    => ['formas.webp', 'arco', 'primary'],
        'contacto'  => ['avion.webp', 'recorte', ''],
        'blog'      => ['nube.webp', 'recorte', ''],
    ][$slug] ?? ['escultura.webp', 'arco', 'sage'];
}

/** Aplat organique (SVG décoratif) : trois contours au choix. */
function oniria_museo_mancha(int $n, string $clase = ''): string
{
    $d = [
        'M41 96C18 63 34 22 78 9c48-14 101 4 113 49 11 42-19 58-24 95-5 34-41 50-78 39C52 181 62 126 41 96Z',
        'M12 118C-2 72 38 61 66 34 97 4 150-6 178 33c26 36 11 73-3 104-16 36-50 62-92 53-38-8-59-34-71-72Z',
        'M22 58C48 12 99 24 137 14c39-10 62 25 53 66-8 34-39 41-46 73-8 37-50 53-86 32C18 161-2 101 22 58Z',
    ][$n % 3];
    return '<svg class="m-mancha ' . esc_attr($clase) . '" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><path fill="currentColor" d="' . $d . '"/></svg>';
}
