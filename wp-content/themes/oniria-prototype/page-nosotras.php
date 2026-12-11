<?php
/**
 * Page Quiénes somos (slug nosotras) : l'association (historia, misión, visión, valores),
 * puis un aperçu de l'équipe qui mène à la page Equipo, et l'invitation à s'engager (page Súmate).
 */
get_header();
$equipo  = oniria_datos('equipo');
$valores = [oniria_t('Diversidad'), oniria_t('Equidad'), oniria_t('Solidaridad'), oniria_t('Tolerancia'), oniria_t('Compromiso'), oniria_t('Comunidad'), oniria_t('Libertad'), oniria_t('Inclusión social'), oniria_t('Justicia'), oniria_t('Dignidad'), oniria_t('Integridad'), oniria_t('Transparencia'), oniria_t('Creatividad'), oniria_t('Respeto'), oniria_t('Memoria'), oniria_t('Cooperación')];

?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'primary',
        'frase'  => oniria_t('Desde 2020'),
        'titulo' => oniria_t('Quiénes somos'),
        'intro'  => oniria_t('ONIRIA. Consciencia Creativa A.C. nace en 2020 en Xalapa, Veracruz.'),
        'imagen' => 'galeria/pexels-hannah-barata-776560167-27865633.webp',
        'estilo' => 'banda',
    ]); ?>

    <nav class="subnav" aria-label="<?php echo esc_attr(oniria_t('Quiénes somos')); ?>">
        <a href="#historia"><?php echo esc_html(oniria_t('Historia')); ?></a>
        <a href="#mision"><?php echo esc_html(oniria_t('Misión')); ?> &amp; <?php echo esc_html(oniria_t('Visión')); ?></a>
        <a href="#valores"><?php echo esc_html(oniria_t('Valores')); ?></a>
        <a href="#equipo"><?php echo esc_html(oniria_t('El equipo')); ?></a>
        <a href="#sumate"><?php echo esc_html(oniria_t('Súmate')); ?></a>
    </nav>

    <section class="section split" id="historia">
        <?php echo oniria_foto('pexels-jhovani-morales-242490132-13401924.webp', 'split-img'); ?>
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

    <section class="section mision-vision" id="mision">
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

    <section class="section equipo-avance" id="equipo" aria-labelledby="equipo-titulo">
        <div class="section-heading">
            <p class="frase"><?php echo esc_html(oniria_t('Quienes hacen Oniria')); ?></p>
            <h2 id="equipo-titulo"><?php echo esc_html(oniria_t('El equipo')); ?></h2>
            <p><?php echo esc_html(oniria_t('Psicólogas, arteterapeutas, educadoras y artistas que acompañan cada proceso desde la escucha y la creación.')); ?></p>
        </div>
        <ul class="equipo-retratos">
            <?php foreach ($equipo as $persona) : ?>
                <li>
                    <a href="<?php echo esc_url(oniria_persona_url($persona)); ?>">
                        <span class="retrato-arco"><?php oniria_retrato($persona); ?></span>
                        <span class="equipo-retratos-nombre"><?php echo esc_html($persona['nombre']); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="centrado"><a class="button" href="<?php echo esc_url(oniria_url('equipo')); ?>"><?php echo esc_html(oniria_t('Conoce al equipo')); ?></a></p>
    </section>

    <section class="section puente" id="sumate">
        <div class="puente-inner">
            <p class="frase"><?php echo esc_html(oniria_t('Súmate')); ?></p>
            <h2><?php echo esc_html(oniria_t('Construyamos juntas')); ?></h2>
            <p><?php echo esc_html(oniria_t('Voluntariado, servicio social o alianzas: hay muchas maneras de formar parte de Oniria.')); ?></p>
            <a class="button button-terracotta" href="<?php echo esc_url(oniria_url('sumate')); ?>"><?php echo esc_html(oniria_t('Súmate a Oniria')); ?></a>
        </div>
    </section>

    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
