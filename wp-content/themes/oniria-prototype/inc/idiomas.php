<?php
/**
 * Langues du site : espagnol (par défaut, à la racine), français (/fr/) et anglais (/en/).
 *
 * Le thème gère lui-même les langues, sans extension : les pages restent les pages
 * WordPress en espagnol, et les adresses /fr/… et /en/… les affichent dans l'autre langue.
 * - Textes courts des modèles : oniria_t('texte espagnol'), traduits dans inc/{fr,en}/textos.php.
 * - Contenus longs (équipe, diplomados) : une copie traduite dans inc/{fr,en}/, chargée par oniria_datos().
 * Un texte sans traduction s'affiche en espagnol.
 */

/** Langues proposées (code => nom dans la langue). La première est celle par défaut. */
function oniria_idiomas(): array
{
    return ['es' => 'Español', 'fr' => 'Français', 'en' => 'English'];
}

/** Slugs traduits des pages (slug espagnol => slug dans la langue). */
function oniria_slugs(string $lang): array
{
    $slugs = [
        'fr' => ['servicios' => 'services', 'formacion' => 'formations', 'nosotras' => 'qui-sommes-nous', 'equipo' => 'equipe', 'sumate' => 's-engager', 'proyectos' => 'projets', 'blog' => 'blog', 'contacto' => 'contact', 'donar' => 'faire-un-don', 'aviso-de-privacidad' => 'confidentialite', 'aviso-legal' => 'mentions-legales'],
        'en' => ['servicios' => 'services', 'formacion' => 'training', 'nosotras' => 'about-us', 'equipo' => 'team', 'sumate' => 'get-involved', 'proyectos' => 'projects', 'blog' => 'blog', 'contacto' => 'contact', 'donar' => 'donate', 'aviso-de-privacidad' => 'privacy-notice', 'aviso-legal' => 'legal-notice'],
    ];
    return $slugs[$lang] ?? [];
}

/** Langue affichée, lue dans l'adresse (/fr/…, /en/…) ; espagnol sinon. */
function oniria_lang(): string
{
    static $lang = null;
    if (null === $lang) {
        $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
        $base = trim((string) parse_url(home_url(), PHP_URL_PATH), '/');
        if ('' !== $base && str_starts_with($path . '/', $base . '/')) {
            $path = trim(substr($path, strlen($base)), '/');
        }
        $premier = explode('/', $path)[0];
        $lang = ('es' !== $premier && isset(oniria_idiomas()[$premier])) ? $premier : 'es';
    }
    return $lang;
}

/** Traduit un texte court écrit en espagnol dans la langue affichée. */
function oniria_t(string $es): string
{
    static $textos = [];
    $lang = oniria_lang();
    if ('es' === $lang) {
        return $es;
    }
    $textos[$lang] ??= require __DIR__ . '/' . $lang . '/textos.php';
    return $textos[$lang][$es] ?? $es;
}

/** Charge un fichier de données (inc/{nombre}.php) dans la langue affichée. */
function oniria_datos(string $nombre): array
{
    $traduit = __DIR__ . '/' . oniria_lang() . '/' . $nombre . '.php';
    return require is_file($traduit) ? $traduit : __DIR__ . '/' . $nombre . '.php';
}

/** Slug espagnol de la page affichée ('inicio' pour l'accueil), ou '' pour un autre contenu. */
function oniria_actual(): string
{
    if (is_front_page()) {
        return 'inicio';
    }
    if (is_home()) {
        return 'blog';
    }
    return is_page() ? (string) get_post_field('post_name', get_queried_object_id()) : '';
}

/** Adresses /fr/… et /en/… vers les pages espagnoles, et pages dédiées de l'équipe (/equipo/<persona>/). */
add_action('init', function () {
    add_rewrite_tag('%oniria_lang%', '([a-z]{2})');
    add_rewrite_tag('%oniria_persona%', '([a-z0-9-]+)');
    add_rewrite_rule('^equipo/([a-z0-9-]+)/?$', 'index.php?pagename=equipo&oniria_persona=$matches[1]', 'top');
    foreach (array_slice(array_keys(oniria_idiomas()), 1) as $lang) {
        add_rewrite_rule('^' . $lang . '/?$', 'index.php?oniria_lang=' . $lang, 'top');
        $equipo = oniria_slugs($lang)['equipo'];
        add_rewrite_rule('^' . $lang . '/' . $equipo . '/([a-z0-9-]+)/?$', 'index.php?oniria_lang=' . $lang . '&pagename=equipo&oniria_persona=$matches[1]', 'top');
        foreach (oniria_slugs($lang) as $es => $slug) {
            add_rewrite_rule('^' . $lang . '/' . $slug . '/page/([0-9]+)/?$', 'index.php?oniria_lang=' . $lang . '&pagename=' . $es . '&paged=$matches[1]', 'top');
            add_rewrite_rule('^' . $lang . '/' . $slug . '/?$', 'index.php?oniria_lang=' . $lang . '&pagename=' . $es, 'top');
        }
    }
    if (get_option('oniria_rutas_version') !== ONIRIA_VERSION) {
        flush_rewrite_rules(false);
        update_option('oniria_rutas_version', ONIRIA_VERSION);
    }
});

/** /fr/ et /en/ seuls : la page d'accueil (ou les articles si l'accueil n'est pas une page). */
add_filter('request', function (array $vars) {
    if (isset($vars['oniria_lang']) && count($vars) === 1 && 'page' === get_option('show_on_front') && get_option('page_on_front')) {
        $vars['page_id'] = (int) get_option('page_on_front');
    }
    return $vars;
});

/** WordPress ne doit pas rediriger /fr/… vers l'adresse espagnole de la page. */
add_filter('redirect_canonical', fn($url) => 'es' === oniria_lang() ? $url : false);

/** Code de langue complet (l'espagnol du site est celui du Mexique). */
function oniria_codigo(string $lang): string
{
    return ['es' => 'es-MX', 'fr' => 'fr', 'en' => 'en'][$lang] ?? $lang;
}

/** Langue du document. */
add_filter('language_attributes', fn(string $attrs) => preg_replace('/lang="[^"]*"/', 'lang="' . oniria_codigo(oniria_lang()) . '"', $attrs));

/** Titre de l'onglet traduit. */
add_filter('document_title_parts', function (array $parts) {
    if (isset($parts['title'])) {
        $parts['title'] = oniria_t($parts['title']);
    }
    if (isset($parts['tagline'])) {
        $parts['tagline'] = oniria_t($parts['tagline']);
    }
    return $parts;
});

/**
 * Adresse de la page affichée dans une langue (page du thème, ou page dédiée d'une personne de l'équipe),
 * ou null pour un autre contenu.
 */
function oniria_url_actual(string $lang): ?string
{
    $actual = oniria_actual();
    if ('' === $actual || ('inicio' !== $actual && !array_key_exists($actual, oniria_pages()))) {
        return null;
    }
    $persona = oniria_persona_actual();
    if ($persona) {
        return oniria_persona_url($persona, $lang);
    }
    return oniria_url('inicio' === $actual ? '' : $actual, $lang);
}

/** Liens hreflang vers les autres langues, pour les moteurs de recherche. */
add_action('wp_head', function () {
    if (null === oniria_url_actual('es')) {
        return;
    }
    foreach (array_keys(oniria_idiomas()) as $lang) {
        printf('<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr(oniria_codigo($lang)), esc_url(oniria_url_actual($lang)));
    }
    printf('<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url(oniria_url_actual('es')));
}, 2);

/** Adresse canonique dans la langue affichée (sinon WordPress indique l'adresse de la page espagnole). */
add_filter('get_canonical_url', function (string $url) {
    return oniria_url_actual(oniria_lang()) ?? $url;
});

/** Page dédiée d'une personne : son nom en titre d'onglet ; adresse inconnue : page introuvable. */
add_filter('document_title_parts', function (array $parts) {
    $persona = oniria_persona_actual();
    if ($persona) {
        $parts['title'] = $persona['nombre'];
    }
    return $parts;
}, 20);
add_action('template_redirect', function () {
    if ('' !== (string) get_query_var('oniria_persona') && !oniria_persona_actual()) {
        global $wp_query;
        if ($wp_query) {
            $wp_query->set_404();
        }
        status_header(404);
    }
});
