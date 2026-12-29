<?php
/**
 * Page de choix TEMPORAIRE : l'accueil affiche d'abord une page blanche avec « Sitio 1 » et « Sitio 2 »,
 * deux versions du même site (même contenu) dans deux univers graphiques, pour comparer et choisir.
 * Le choix est gardé dans un cookie (oniria-sitio) et une petite pastille en bas à gauche permet de passer
 * de l'un à l'autre ou de revenir au choix.
 *
 * Retirer : mettre ONIRIA_ELECCION à false (le site reprend alors l'axe de oniria_axe(), sans page de choix).
 */
const ONIRIA_ELECCION = true;

/** Numéro de version => axe esthétique (voir oniria_axe()). */
function oniria_sitios(): array
{
    return [
        '1' => 'calido',    // le site actuel (entre-deux chaleureux)
        '2' => 'nocturno',  // univers à part : nuit, noir et blanc, grande typographie (Tan, 16/12)
        '3' => 'vivo',      // très coloré et joyeux, couleurs de la charte saturées (Tan, 16/12)
        '4' => 'materia',   // « L'art est une matière vivante » : revue d'art, toile de pigments (brief de Tan, 16/12)
        '5' => 'museo',     // élégance de musée, onirique, avec l'atelier « Crea tu propia obra » (image de référence, 29/12)
    ];
}

/** Version choisie ('1', '2'…) ou '' si la personne n'a pas encore choisi. */
function oniria_sitio(): string
{
    static $sitio = null;
    if (null === $sitio) {
        $pedido = isset($_GET['sitio']) ? (string) $_GET['sitio'] : (string) ($_COOKIE['oniria-sitio'] ?? '');
        $sitio  = isset(oniria_sitios()[$pedido]) ? $pedido : '';
    }
    return ONIRIA_ELECCION ? $sitio : '';
}

if (ONIRIA_ELECCION) {
    // ?sitio=1|2 retient le choix ; ?sitio=elegir l'oublie (retour à la page de choix).
    add_action('init', function () {
        if (!isset($_GET['sitio']) || headers_sent()) {
            return;
        }
        $sitio = (string) $_GET['sitio'];
        if (isset(oniria_sitios()[$sitio])) {
            setcookie('oniria-sitio', $sitio, ['expires' => time() + 30 * 86400, 'path' => '/', 'samesite' => 'Lax']);
        } else {
            setcookie('oniria-sitio', '', ['expires' => time() - 3600, 'path' => '/', 'samesite' => 'Lax']);
            unset($_COOKIE['oniria-sitio']);
        }
    });

    // Chaque page dépend du cookie : pas de cache serveur (LiteSpeed) ni navigateur pendant l'essai.
    add_action('template_redirect', function () {
        if (!headers_sent()) {
            header('Cache-Control: no-store, max-age=0');
            header('X-LiteSpeed-Cache-Control: no-cache');
        }
    }, 1);

    add_filter('oniria_axe', function ($axe) {
        $sitio = oniria_sitio();
        return '' !== $sitio ? oniria_sitios()[$sitio] : $axe;
    }, 5);

    // Accueil sans choix : la page blanche aux deux boutons.
    add_action('template_redirect', function () {
        if (is_front_page() && '' === oniria_sitio()) {
            require dirname(__DIR__) . '/eleccion.php';
            exit;
        }
    }, 20);

    add_filter('body_class', function (array $classes) {
        if ('' !== oniria_sitio()) {
            $classes[] = 'sitio-' . oniria_sitio();
        }
        return $classes;
    });
}

/** Adresse de l'accueil avec un choix de version ('elegir' = revenir à la page de choix). */
function oniria_sitio_url(string $sitio): string
{
    return oniria_con_sitio(oniria_url(''), $sitio);
}

/** Ajoute ?sitio=… à une adresse. */
function oniria_con_sitio(string $url, string $sitio): string
{
    return $url . (str_contains($url, '?') ? '&' : '?') . 'sitio=' . rawurlencode($sitio);
}

/** Pastille flottante : version affichée, lien vers l'autre, retour au choix. */
function oniria_sitio_insignia(): void
{
    $sitio = oniria_sitio();
    if ('' === $sitio) {
        return;
    }
    ?>
    <nav class="sitio-insignia" aria-label="<?php echo esc_attr(oniria_t('Versión del sitio')); ?>">
        <span><?php echo esc_html(sprintf(oniria_t('Sitio %s'), $sitio)); ?></span>
        <?php foreach (array_keys(oniria_sitios()) as $otro) : if ((string) $otro === $sitio) { continue; } ?>
            <a class="sitio-num" href="<?php echo esc_url(oniria_con_sitio(oniria_url_actual(oniria_lang()) ?? oniria_url(''), (string) $otro)); ?>" aria-label="<?php echo esc_attr(sprintf(oniria_t('Ver sitio %s'), $otro)); ?>"><?php echo esc_html((string) $otro); ?></a>
        <?php endforeach; ?>
        <a href="<?php echo esc_url(oniria_sitio_url('elegir')); ?>"><?php echo esc_html(oniria_t('Volver a elegir')); ?></a>
    </nav>
    <?php
}

/** Sitio 4 : script de la toile de pigments (assets/js/materia.js), avec ses deux textes traduits. */
function oniria_materia_script(): void
{
    if ('materia' !== oniria_axe()) {
        return;
    }
    printf(
        '<script>window.oniriaMateria=%s;</script><script defer src="%s"></script>' . "\n",
        wp_json_encode(['mueve' => oniria_t('Mueve el cursor o el dedo para pintar'), 'nueva' => oniria_t('Nueva tela')]),
        esc_url(get_theme_file_uri('assets/js/materia.js') . '?v=' . ONIRIA_VERSION)
    );
}
