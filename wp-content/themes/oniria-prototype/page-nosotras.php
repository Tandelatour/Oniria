<?php
/**
 * Page Nosotras : historia, misión, visión, valores y equipo.
 * La section « Únete al equipo » (Colaboración, Servicio social) reviendra quand son contenu sera prêt.
 */
get_header();
$equipo  = oniria_datos('equipo');
$valores = [oniria_t('Diversidad'), oniria_t('Equidad'), oniria_t('Solidaridad'), oniria_t('Tolerancia'), oniria_t('Compromiso'), oniria_t('Comunidad'), oniria_t('Libertad'), oniria_t('Inclusión social'), oniria_t('Justicia'), oniria_t('Dignidad'), oniria_t('Integridad'), oniria_t('Transparencia'), oniria_t('Creatividad'), oniria_t('Respeto'), oniria_t('Memoria'), oniria_t('Cooperación')];

/*
 * Présentation de l'équipe : une proposition de style par personne, pour choisir.
 * Une fois le style choisi, mettre ce seul style dans $estilos (ex. ['arco'])
 * et passer $mostrar_propuestas à false pour retirer les étiquettes.
 */
$estilos = ['arco', 'acuarela', 'cuaderno', 'papel', 'medalla'];
$mostrar_propuestas = count($estilos) > 1;
$nombres_estilos = [
    'arco'     => oniria_t('Arco malva'),
    'acuarela' => oniria_t('Acuarela libre'),
    'cuaderno' => oniria_t('Cuaderno salvia'),
    'papel'    => oniria_t('Papel y cinta'),
    'medalla'  => oniria_t('Medalla dorada'),
];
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
            <?php foreach ($equipo as $i => $persona) :
                $estilo = $estilos[$i % count($estilos)]; ?>
                <article class="persona persona--<?php echo esc_attr($estilo); ?>">
                    <?php if ($mostrar_propuestas) : ?>
                        <p class="persona-propuesta"><?php echo esc_html(sprintf(oniria_t('Propuesta %d'), $i % count($estilos) + 1) . ' · ' . $nombres_estilos[$estilo]); ?></p>
                    <?php endif; ?>
                    <div class="persona-retrato">
                        <?php if ($persona['foto']) : ?>
                            <img src="<?php echo esc_url(oniria_img('equipo/' . $persona['foto'])); ?>" alt="<?php echo esc_attr(sprintf(oniria_t('Retrato en acuarela de %s'), $persona['nombre'])); ?>" loading="lazy">
                        <?php else : ?>
                            <span class="persona-inicial" aria-hidden="true"><?php echo esc_html(mb_substr($persona['nombre'], 0, 1)); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="persona-texto">
                        <h3><?php echo esc_html($persona['nombre']); ?></h3>
                        <p><?php echo esc_html($persona['bio'][0]); ?></p>
                        <details>
                            <summary><?php echo esc_html(oniria_t('Leer más')); ?></summary>
                            <?php foreach (array_slice($persona['bio'], 1) as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?>
                        </details>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>


    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
