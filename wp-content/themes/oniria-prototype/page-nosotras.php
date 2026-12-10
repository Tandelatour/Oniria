<?php
/**
 * Page Nosotras : historia, misión, visión, valores y equipo.
 * La section « Únete al equipo » (Colaboración, Servicio social) reviendra quand son contenu sera prêt.
 */
get_header();
$equipo  = oniria_datos('equipo');
$valores = [oniria_t('Diversidad'), oniria_t('Equidad'), oniria_t('Solidaridad'), oniria_t('Tolerancia'), oniria_t('Compromiso'), oniria_t('Comunidad'), oniria_t('Libertad'), oniria_t('Inclusión social'), oniria_t('Justicia'), oniria_t('Dignidad'), oniria_t('Integridad'), oniria_t('Transparencia'), oniria_t('Creatividad'), oniria_t('Respeto'), oniria_t('Memoria'), oniria_t('Cooperación')];

/*
 * Fiches de l'équipe en petit carnet (assets/js/equipo.js) :
 * couverture percée d'un grand trou rond (médaille dorée) qui laisse voir le portrait ;
 * page 1 : portrait aquarelle en entier et début de la bio ; pages suivantes : texte seul,
 * avec le nom en petit en haut. Chaque page tourne comme une feuille de papier.
 */

/** Retrato aquarelle, ou monogramme (prénom + premier nom de famille) s'il n'y a pas encore de photo. */
function oniria_retrato(array $persona): void
{
    if ($persona['foto']) {
        printf('<img src="%s" alt="%s" loading="lazy">', esc_url(oniria_img('equipo/' . $persona['foto'])), esc_attr(sprintf(oniria_t('Retrato en acuarela de %s'), $persona['nombre'])));
        return;
    }
    $partes = preg_split('/\s+/', trim($persona['nombre']));
    $apellido = $partes[max(1, count($partes) - 2)] ?? '';
    printf('<span class="persona-monograma" aria-hidden="true"><span>%s</span><span>%s</span></span>', esc_html(mb_substr($partes[0], 0, 1)), esc_html(mb_substr($apellido, 0, 1)));
}
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'primary',
        'frase'  => oniria_t('Desde 2020'),
        'titulo' => oniria_t('Nosotras'),
        'intro'  => oniria_t('ONIRIA. Consciencia Creativa A.C. nace en 2020 en Xalapa, Veracruz.'),
        'imagen' => 'galeria/pexels-hannah-barata-776560167-27865633.webp',
        'estilo' => 'banda',
    ]); ?>

    <section class="section split" id="historia">
        <img class="split-img" src="<?php echo esc_url(oniria_img('galeria/pexels-shvetsa-5642025.webp')); ?>" alt="" loading="lazy">
        <div class="prose">
            <h2><?php echo esc_html(oniria_t('Historia')); ?></h2>
            <p><?php echo esc_html(oniria_t('ONIRIA. Consciencia Creativa A.C. nace en 2020, en un contexto marcado por la pandemia de COVID-19 y por los cambios que esta produjo en la vida social. En medio del confinamiento, identificamos la necesidad de generar alternativas para la preservación de la salud mental, reconociendo la importancia de sostener los vínculos y fortalecer el tejido social como parte fundamental del bienestar.')); ?></p>
            <p><?php echo esc_html(oniria_t('Aunado a ello, la suspensión de los espacios educativos y las nuevas condiciones para acceder al saber hicieron evidente la necesidad de explorar otras maneras de compartir y construir conocimiento de forma colectiva. Frente a este escenario, cobró importancia abrir espacios de encuentro y desarrollar propuestas creativas que permitieran dar continuidad a estos procesos aún en la virtualidad.')); ?></p>
            <p><?php echo esc_html(oniria_t('En este contexto, las artes ocuparon un lugar central por sus posibilidades simbólicas, afectivas, relacionales y pedagógicas. Es a partir de estas cualidades que articulamos nuestras primeras acciones para responder a dichas exigencias, trazando un camino que se mantiene en continua escucha y movimiento.')); ?></p>
        </div>
    </section>

    <section class="section cita-sola" aria-label="<?php echo esc_attr(oniria_t('Cita')); ?>">
        <figure>
            <blockquote><?php echo esc_html(oniria_t('“Mi arte es una manera de restablecer los vínculos que me unen al universo.”')); ?></blockquote>
            <figcaption>Ana Mendieta</figcaption>
        </figure>
    </section>

    <section class="section mision-vision">
        <article>
            <h2><?php echo esc_html(oniria_t('Misión')); ?></h2>
            <p><?php echo esc_html(oniria_t('Promover la salud mental, la educación y la transformación social a través de las artes, desde la perspectiva de género y con base en la defensa de los derechos humanos.')); ?></p>
        </article>
        <article>
            <h2><?php echo esc_html(oniria_t('Visión')); ?></h2>
            <p><?php echo esc_html(oniria_t('Ser una organización reconocida por generar propuestas transdisciplinarias que contribuyan a una sociedad más equitativa, inclusiva y respetuosa de los derechos humanos, donde las artes tengan un papel significativo en la vida de las personas y las comunidades.')); ?></p>
        </article>
    </section>

    <section class="section valores" id="valores">
        <div class="section-heading"><h2><?php echo esc_html(oniria_t('Valores')); ?></h2></div>
        <ul class="valores-list">
            <?php foreach ($valores as $v) : ?><li><?php echo esc_html($v); ?></li><?php endforeach; ?>
        </ul>
    </section>

    <section class="section equipo" id="equipo">
        <div class="section-heading"><h2><?php echo esc_html(oniria_t('Equipo')); ?></h2></div>
        <div class="equipo-grid">
            <?php foreach ($equipo as $i => $persona) : $id = 'persona-' . $i; ?>
                <article class="persona" aria-labelledby="<?php echo esc_attr($id); ?>">
                    <div class="persona-hojas" tabindex="0" role="region" aria-label="<?php echo esc_attr(sprintf(oniria_t('Biografía de %s'), $persona['nombre'])); ?>" data-anterior="<?php echo esc_attr(oniria_t('Página anterior')); ?>" data-siguiente="<?php echo esc_attr(oniria_t('Página siguiente')); ?>">
                        <h3 class="persona-titulillo" id="<?php echo esc_attr($id); ?>"><?php echo esc_html($persona['nombre']); ?></h3>
                        <div class="persona-bio">
                            <div class="persona-bio-texto">
                                <div class="persona-interior">
                                    <div class="persona-retrato"><?php oniria_retrato($persona); ?></div>
                                    <p class="persona-nombre" aria-hidden="true"><?php echo esc_html($persona['nombre']); ?></p>
                                </div>
                                <?php foreach ($persona['bio'] as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?>
                            </div>
                        </div>
                        <div class="persona-portada" aria-hidden="true">
                            <span class="persona-anillo"></span>
                            <p class="persona-portada-nombre"><?php echo esc_html($persona['nombre']); ?></p>
                            <p class="persona-portada-abrir"><?php echo esc_html(oniria_t('Abrir el cuaderno')); ?></p>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>


    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
