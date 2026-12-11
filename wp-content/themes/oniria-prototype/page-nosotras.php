<?php
/**
 * Page Nosotras : historia, misión, visión, valores y equipo.
 * La section « Únete al equipo » (Colaboración, Servicio social) reviendra quand son contenu sera prêt.
 */
get_header();
$equipo  = require __DIR__ . '/inc/equipo.php';
$valores = ['Diversidad', 'Equidad', 'Solidaridad', 'Tolerancia', 'Compromiso', 'Comunidad', 'Libertad', 'Inclusión social', 'Justicia', 'Dignidad', 'Integridad', 'Transparencia', 'Creatividad', 'Respeto', 'Memoria', 'Cooperación'];
$acuarelas = ['watercolor-1.webp', 'watercolor-2.webp', 'watercolor-3.webp', 'watercolor-4.webp'];
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'primary',
        'frase'  => 'Desde 2020',
        'titulo' => 'Nosotras',
        'intro'  => 'ONIRIA. Consciencia Creativa A.C. nace en 2020 en Xalapa, Veracruz.',
        'imagen' => 'galeria/pexels-hannah-barata-776560167-27865633.webp',
        'estilo' => 'banda',
    ]); ?>

    <section class="section split" id="historia">
        <img class="split-img" src="<?php echo esc_url(oniria_img('galeria/pexels-shvetsa-5642025.webp')); ?>" alt="" loading="lazy">
        <div class="prose">
            <h2>Historia</h2>
            <p>ONIRIA. Consciencia Creativa A.C. nace en 2020, en un contexto marcado por la pandemia de COVID-19 y por los cambios que esta produjo en la vida social. En medio del confinamiento, identificamos la necesidad de generar alternativas para la preservación de la salud mental, reconociendo la importancia de sostener los vínculos y fortalecer el tejido social como parte fundamental del bienestar.</p>
            <p>Aunado a ello, la suspensión de los espacios educativos y las nuevas condiciones para acceder al saber hicieron evidente la necesidad de explorar otras maneras de compartir y construir conocimiento de forma colectiva. Frente a este escenario, cobró importancia abrir espacios de encuentro y desarrollar propuestas creativas que permitieran dar continuidad a estos procesos aún en la virtualidad.</p>
            <p>En este contexto, las artes ocuparon un lugar central por sus posibilidades simbólicas, afectivas, relacionales y pedagógicas. Es a partir de estas cualidades que articulamos nuestras primeras acciones para responder a dichas exigencias, trazando un camino que se mantiene en continua escucha y movimiento.</p>
        </div>
    </section>

    <section class="section cita-sola" aria-label="Cita">
        <figure>
            <blockquote>“Mi arte es una manera de restablecer los vínculos que me unen al universo.”</blockquote>
            <figcaption>Ana Mendieta</figcaption>
        </figure>
    </section>

    <section class="section mision-vision">
        <article>
            <h2>Misión</h2>
            <p>Promover la salud mental, la educación y la transformación social a través de las artes, desde la perspectiva de género y con base en la defensa de los derechos humanos.</p>
        </article>
        <article>
            <h2>Visión</h2>
            <p>Ser una organización reconocida por generar propuestas transdisciplinarias que contribuyan a una sociedad más equitativa, inclusiva y respetuosa de los derechos humanos, donde las artes tengan un papel significativo en la vida de las personas y las comunidades.</p>
        </article>
    </section>

    <section class="section valores" id="valores">
        <div class="section-heading"><h2>Valores</h2></div>
        <ul class="valores-list">
            <?php foreach ($valores as $v) : ?><li><?php echo esc_html($v); ?></li><?php endforeach; ?>
        </ul>
    </section>

    <section class="section equipo" id="equipo">
        <div class="section-heading"><h2>Equipo</h2></div>
        <div class="equipo-grid">
            <?php foreach ($equipo as $i => $persona) : ?>
                <article class="persona">
                    <?php if ($persona['foto']) : ?>
                        <img class="persona-foto" src="<?php echo esc_url(oniria_img('equipo/' . $persona['foto'])); ?>" alt="" loading="lazy">
                    <?php else : ?>
                        <div class="persona-foto persona-inicial" style="background-image:url('<?php echo esc_url(oniria_img($acuarelas[$i % 4])); ?>')" aria-hidden="true"><?php echo esc_html(mb_substr($persona['nombre'], 0, 1)); ?></div>
                    <?php endif; ?>
                    <h3><?php echo esc_html($persona['nombre']); ?></h3>
                    <p><?php echo esc_html($persona['bio'][0]); ?></p>
                    <details>
                        <summary>Leer más</summary>
                        <?php foreach (array_slice($persona['bio'], 1) as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?>
                    </details>
                </article>
            <?php endforeach; ?>
        </div>
    </section>


    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
