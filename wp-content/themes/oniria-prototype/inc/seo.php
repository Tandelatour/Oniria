<?php
/**
 * Référencement et hygiène technique :
 * - une seule adresse publique (https, sans www) : redirection 301 de toute autre variante ;
 * - titre d'onglet et meta description propres à chaque page et à chaque langue ;
 * - balises Open Graph (partage sur les réseaux) et données structurées de l'association ;
 * - plan du site (wp-sitemap.xml) avec les pages dans les trois langues et les pages de l'équipe.
 * Les liens hreflang et l'adresse canonique sont dans inc/idiomas.php.
 */

/** Nom complet de l'association, pour les titres et les données structurées. */
const ONIRIA_NOMBRE = 'Oniria Consciencia Creativa';

/**
 * Titre d'onglet (sans le nom du site, ajouté ensuite) et meta description de chaque page, par langue.
 * Titre : moins de 60 signes avec le nom ; description : 120 à 160 signes.
 */
function oniria_seo(string $slug, ?string $lang = null): array
{
    $lang ??= oniria_lang();
    $seo = [
        'es' => [
            'inicio'              => ['Arteterapia, arte comunitario y educación en Xalapa', 'Asociación civil mexicana que promueve la salud mental, la educación y la transformación social a través de las artes. Arteterapia y formación en Xalapa y en línea.'],
            'servicios'           => ['Arteterapia y arte comunitario', 'Sesiones de arteterapia individual, proyectos de arte comunitario y mediación artística en Xalapa, Veracruz, y en línea. Sin experiencia artística previa.'],
            'formacion'           => ['Capacitaciones y diplomados', 'Capacitaciones para escuelas, empresas y asociaciones, y diplomados para profesionales: arteterapia, gestión emocional y educación a través de las artes.'],
            'nosotras'            => ['Quiénes somos', 'Nacimos en 2020 en Xalapa para cuidar la salud mental y el tejido social a través de las artes. Conoce nuestra historia, misión, visión y valores.'],
            'equipo'              => ['El equipo', 'Psicólogas, arteterapeutas, educadoras y artistas: conoce al equipo de Oniria Consciencia Creativa y su trayectoria en arte, salud y comunidad.'],
            'sumate'              => ['Súmate a Oniria', 'Alianzas con organizaciones, servicio social, prácticas y voluntariado: descubre cómo sumarte a los proyectos de arte y salud mental de Oniria.'],
            'contacto'            => ['Contacto', 'Escríbenos o llámanos para pedir información sobre arteterapia, talleres, capacitaciones o diplomados. Oniria, Xalapa, Veracruz, México.'],
            'blog'                => ['Blog', 'Reflexiones, experiencias y noticias de Oniria sobre arteterapia, arte comunitario, salud mental y educación a través de las artes.'],
            'aviso-de-privacidad' => ['Aviso de privacidad', 'Cómo Oniria Consciencia Creativa A.C. trata tus datos personales y cómo ejercer tus derechos de acceso, rectificación, cancelación y oposición.'],
            'aviso-legal'         => ['Aviso legal', 'Información legal del sitio de Oniria Consciencia Creativa A.C.: responsable, alojamiento, propiedad intelectual y condiciones de uso.'],
        ],
        'fr' => [
            'inicio'              => ['Art-thérapie et art communautaire au Mexique', 'Association mexicaine qui promeut la santé mentale, l’éducation et la transformation sociale par les arts. Art-thérapie et formations, à Xalapa et en ligne.'],
            'servicios'           => ['Art-thérapie et art communautaire', 'Séances d’art-thérapie individuelle, projets d’art communautaire et de médiation artistique, à Xalapa (Mexique) et en ligne. Aucune pratique artistique requise.'],
            'formacion'           => ['Formations et diplômes', 'Formations pour les écoles, entreprises et associations, et diplômes pour les professionnels : art-thérapie, gestion des émotions, éducation par les arts.'],
            'nosotras'            => ['Qui sommes-nous', 'Née en 2020 à Xalapa pour prendre soin de la santé mentale et du lien social par les arts : découvrez notre histoire, notre mission et nos valeurs.'],
            'equipo'              => ['L’équipe', 'Psychologues, art-thérapeutes, éducatrices et artistes : découvrez l’équipe d’Oniria Consciencia Creativa et son parcours en art, santé et communauté.'],
            'sumate'              => ['S’engager avec Oniria', 'Partenariats, service civique, stages et bénévolat : découvrez comment rejoindre les projets d’art et de santé mentale d’Oniria au Mexique.'],
            'contacto'            => ['Contact', 'Écrivez-nous ou appelez-nous pour en savoir plus sur l’art-thérapie, les ateliers, les formations ou les diplômes. Oniria, Xalapa, Mexique.'],
            'blog'                => ['Blog', 'Réflexions, expériences et nouvelles d’Oniria sur l’art-thérapie, l’art communautaire, la santé mentale et l’éducation par les arts.'],
            'aviso-de-privacidad' => ['Politique de confidentialité', 'Comment Oniria Consciencia Creativa A.C. traite vos données personnelles et comment exercer vos droits d’accès, de rectification, d’effacement et d’opposition.'],
            'aviso-legal'         => ['Mentions légales', 'Informations légales du site d’Oniria Consciencia Creativa A.C. : responsable, hébergeur, propriété intellectuelle et conditions d’utilisation.'],
        ],
        'en' => [
            'inicio'              => ['Art therapy and community art in Mexico', 'Mexican non-profit promoting mental health, education and social change through the arts. Art therapy and training in Xalapa, Veracruz, and online.'],
            'servicios'           => ['Art therapy and community art', 'Individual art therapy sessions, community art and art mediation projects in Xalapa, Veracruz, and online. No previous art experience needed.'],
            'formacion'           => ['Training and diploma courses', 'Training for schools, companies and non-profits, and diploma courses for professionals: art therapy, emotional regulation and education through the arts.'],
            'nosotras'            => ['About us', 'Founded in 2020 in Xalapa to care for mental health and community bonds through the arts. Discover our story, mission, vision and values.'],
            'equipo'              => ['Our team', 'Psychologists, art therapists, educators and artists: meet the Oniria Consciencia Creativa team and their work in art, health and community.'],
            'sumate'              => ['Get involved with Oniria', 'Partnerships, internships, social service and volunteering: find out how to join Oniria’s art and mental health projects in Mexico.'],
            'contacto'            => ['Contact', 'Write or call us for information about art therapy, workshops, training or diploma courses. Oniria, Xalapa, Veracruz, Mexico.'],
            'blog'                => ['Blog', 'Reflections, experiences and news from Oniria about art therapy, community art, mental health and education through the arts.'],
            'aviso-de-privacidad' => ['Privacy notice', 'How Oniria Consciencia Creativa A.C. handles your personal data and how to exercise your rights of access, rectification, erasure and objection.'],
            'aviso-legal'         => ['Legal notice', 'Legal information about the Oniria Consciencia Creativa A.C. website: publisher, hosting provider, intellectual property and terms of use.'],
        ],
    ];
    return $seo[$lang][$slug] ?? $seo['es'][$slug] ?? ['', ''];
}

/** Titre et description de la page affichée (page dédiée d'une personne comprise). */
function oniria_seo_actual(): array
{
    $persona = oniria_persona_actual();
    if ($persona) {
        $desc = $persona['titulos'] . '. ' . $persona['intro'];
        if (mb_strlen($desc) > 158) {
            $desc = rtrim(mb_substr($desc, 0, 155), " ,.;:") . '…';
        }
        return [$persona['nombre'] . ' · ' . oniria_t('Equipo'), $desc];
    }
    return oniria_seo(oniria_actual());
}

/** Titre d'onglet : « Page · Oniria Consciencia Creativa » ; accueil : « Oniria Consciencia Creativa · accroche ». */
add_filter('pre_get_document_title', function (string $title) {
    [$titulo] = oniria_seo_actual();
    if ('' === $titulo) {
        return $title;
    }
    return 'inicio' === oniria_actual() ? ONIRIA_NOMBRE . ' · ' . $titulo : $titulo . ' · ' . ONIRIA_NOMBRE;
}, 30);

/** Meta description, Open Graph et carte de partage. */
add_action('wp_head', function () {
    [$titulo, $desc] = oniria_seo_actual();
    $url = oniria_url_actual(oniria_lang());
    if ('' === $desc || null === $url) {
        return;
    }
    $locales = ['es' => 'es_MX', 'fr' => 'fr_FR', 'en' => 'en_US'];
    $persona = oniria_persona_actual();
    $imagen  = $persona && $persona['foto'] ? oniria_img('equipo/' . $persona['foto']) : oniria_img('galeria/pexels-hannah-barata-776560167-27865631.webp');
    printf('<meta name="description" content="%s">' . "\n", esc_attr($desc));
    printf('<meta property="og:site_name" content="%s">' . "\n", esc_attr(ONIRIA_NOMBRE));
    printf('<meta property="og:type" content="website">' . "\n");
    printf('<meta property="og:title" content="%s">' . "\n", esc_attr('inicio' === oniria_actual() ? ONIRIA_NOMBRE : $titulo));
    printf('<meta property="og:description" content="%s">' . "\n", esc_attr($desc));
    printf('<meta property="og:url" content="%s">' . "\n", esc_url($url));
    printf('<meta property="og:image" content="%s">' . "\n", esc_url($imagen));
    printf('<meta property="og:locale" content="%s">' . "\n", esc_attr($locales[oniria_lang()]));
    foreach (array_diff_key($locales, [oniria_lang() => 1]) as $otro) {
        printf('<meta property="og:locale:alternate" content="%s">' . "\n", esc_attr($otro));
    }
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}, 1);

/** Données structurées de l'association (accueil seulement). */
add_action('wp_head', function () {
    if ('inicio' !== oniria_actual()) {
        return;
    }
    $c     = oniria_contacto();
    $datos = [
        '@context'    => 'https://schema.org',
        '@type'       => 'NGO',
        'name'        => ONIRIA_NOMBRE . ' A.C.',
        'alternateName' => 'Oniria',
        'url'         => oniria_url('', 'es'),
        'logo'        => oniria_img('logo-trazo.png'),
        'description' => oniria_seo('inicio')[1],
        'foundingDate' => '2020',
        'email'       => $c['correo'],
        'telephone'   => preg_replace('/[^+0-9]/', '', $c['telefono']),
        'address'     => ['@type' => 'PostalAddress', 'addressLocality' => 'Xalapa', 'addressRegion' => 'Veracruz', 'addressCountry' => 'MX'],
        'areaServed'  => 'MX',
        'knowsLanguage' => ['es-MX', 'fr', 'en'],
    ];
    if (array_filter($c['redes'])) {
        $datos['sameAs'] = array_values(array_filter($c['redes']));
    }
    echo '<script type="application/ld+json">' . wp_json_encode($datos, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 3);

/**
 * Une seule version du site : https et l'hôte de l'adresse WordPress (sans www).
 * Toute autre variante (http://, www.) est redirigée en 301 vers la même page.
 * Hostinger redirige déjà http vers https ; ceci couvre aussi www et les cas où le réglage serait désactivé.
 */
add_action('template_redirect', function () {
    $home = wp_parse_url(home_url('/'));
    if (($home['scheme'] ?? '') !== 'https' || empty($home['host'])) {
        return;
    }
    $https = is_ssl() || 'https' === strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
    $host  = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    if (!$https || ('' !== $host && $host !== strtolower($home['host']))) {
        wp_redirect('https://' . $home['host'] . ($_SERVER['REQUEST_URI'] ?? '/'), 301);
        exit;
    }
}, 0);

/** Les navigateurs retiennent que le site ne s'ouvre qu'en https (un an, ce sous-domaine seulement). */
add_action('send_headers', function () {
    if (is_ssl()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
});

/**
 * Plan du site : WordPress fournit /wp-sitemap.xml. On remplace sa liste de pages (espagnol seul,
 * avec les pages mises de côté) par la liste complète du thème, dans les trois langues, et on retire
 * les pages d'auteurs, sans intérêt ici.
 */
add_filter('wp_sitemaps_add_provider', fn($provider, string $name) => 'users' === $name ? false : $provider, 10, 2);
add_filter('wp_sitemaps_post_types', function (array $types) {
    unset($types['page']);
    return $types;
});
add_action('init', function () {
    if (!class_exists('WP_Sitemaps_Provider') || !function_exists('wp_register_sitemap_provider')) {
        return;
    }
    wp_register_sitemap_provider('paginas', new class extends WP_Sitemaps_Provider {
        public function __construct()
        {
            $this->name        = 'paginas';
            $this->object_type = 'page';
        }

        public function get_url_list($page_num, $object_subtype = '')
        {
            return array_map(fn($url) => ['loc' => $url], oniria_sitemap_urls());
        }

        public function get_max_num_pages($object_subtype = '')
        {
            return 1;
        }
    });
});

/** Adresses publiques du site, dans toutes les langues (le blog n'y figure qu'une fois qu'il a des articles). */
function oniria_sitemap_urls(): array
{
    $slugs = array_keys(oniria_pages());
    if (!wp_count_posts()->publish) {
        $slugs = array_diff($slugs, ['blog']);
    }
    $urls = [];
    foreach (array_keys(oniria_idiomas()) as $lang) {
        $urls[] = oniria_url('', $lang);
        foreach ($slugs as $slug) {
            $urls[] = oniria_url($slug, $lang);
        }
        foreach (oniria_datos('equipo') as $persona) {
            $urls[] = oniria_persona_url($persona, $lang);
        }
    }
    return $urls;
}

/** Le blog sans article et les pages introuvables ne doivent pas être indexés. */
add_filter('wp_robots', function (array $robots) {
    if (is_404() || ('blog' === oniria_actual() && !have_posts())) {
        $robots['noindex'] = true;
        $robots['follow']  = true;
    }
    return $robots;
});

/** Elementor reste actif en production : il ne doit pas charger de polices depuis Google. */
add_filter('elementor/frontend/print_google_fonts', '__return_false');
