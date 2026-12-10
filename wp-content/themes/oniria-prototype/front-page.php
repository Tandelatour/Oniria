<?php
/** Page d'accueil : résumé du site (qué, dónde, para quién, cómo) et accès aux pages. */
get_header();

$resumen = [
    ['Qué hacemos', 'Promovemos la salud mental, la educación y la transformación social a través de las artes.'],
    ['Dónde', 'Desde Xalapa, Veracruz, México, en espacios presenciales y en línea.'],
    ['Para quién', 'Personas, grupos y comunidades, así como organizaciones: escuelas, empresas, asociaciones y colectivos.'],
    ['Cómo', 'Con arteterapia, arte comunitario, mediación artística y formación, desde la perspectiva de género y con base en la defensa de los derechos humanos.'],
];

$paginas = [
    ['servicios', 'Servicios', 'Arteterapia individual, proyectos de arte comunitario y mediación artística, capacitaciones y diplomados.', 'galeria/pexels-anete-lusina-31280577.webp'],
    ['nosotras', 'Nosotras', 'Nuestra historia, misión, visión y valores, y el equipo que hace posible Oniria.', 'galeria/pexels-roberto-hund-5318960.webp'],
    ['proyectos', 'Proyectos', 'Los procesos que hemos acompañado y las voces de quienes participaron en ellos.', 'galeria/pexels-cottonbro-7117276.webp'],
    ['contacto', 'Contacto', '¿Tienes una pregunta o quieres colaborar? Escríbenos o síguenos en redes.', 'galeria/pexels-bobotaks-4583874.webp'],
];

$citas = [
    ['Mi arte es una manera de restablecer los vínculos que me unen al universo.', 'Ana Mendieta'],
    ['El arte es la expresión suprema del ser humano.', 'Isadora Duncan'],
    ['El arte no debería aumentar ni reforzar la desgracia humana, sino aliviarla. El deber del arte es concebir nuevos ideales y modos de percepción y experiencia y, por tanto, ensanchar y abrir los límites del mundo.', 'Juhani Pallasmaa'],
];
?>
<main id="contenido">
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero-content">
            <div class="hero-copy">
                <h1 id="hero-title">Arte para transformar realidades</h1>
                <p>Somos una organización mexicana que explora el encuentro entre las artes, la salud mental, la educación y los procesos comunitarios, desarrollando propuestas que responden a las particularidades de cada contexto desde una perspectiva transdisciplinaria.</p>
                <p>A través de nuestro trabajo buscamos abrir posibilidades para la expresión, la reflexión, el diálogo y la acción, reconociendo las artes como espacios desde los que podemos elaborar nuestras experiencias, construir sentidos y relacionarnos de manera compleja con el mundo que habitamos.</p>
                <a class="hero-arrow" href="#resumen">Descubre Oniria</a>
            </div>
            <div class="hero-art" role="img" aria-label="Taller de creación artística"></div>
        </div>
    </section>

    <section class="section resumen" id="resumen" aria-label="Oniria en resumen">
        <dl class="resumen-grid">
            <?php foreach ($resumen as [$titulo, $texto]) : ?>
                <div><dt><?php echo esc_html($titulo); ?></dt><dd><?php echo esc_html($texto); ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </section>

    <section class="section pillars" id="pilares">
        <div class="section-heading"><h2>Nuestros pilares</h2></div>
        <div class="pillar-grid">
            <article class="pillar"><h3>Salud mental</h3><p>Acompañamos procesos orientados a la promoción y preservación de la salud mental, atendiendo las experiencias individuales y colectivas mediante la Arteterapia y la Psicoeducación a través de las Artes.</p></article>
            <article class="pillar"><h3>Transformación<br>social</h3><p>Facilitamos espacios de transformación en distintos contextos, favoreciendo la participación, la construcción de vínculos, la reflexión sobre las realidades sociales y el fortalecimiento de las comunidades mediante procesos de Arte Comunitario y Mediación Artística.</p></article>
            <article class="pillar"><h3>Educación</h3><p>Desarrollamos propuestas de Educación Artística y Educación a través de las Artes que reconocen estos procesos como espacios humanos de intercambio y creación conjunta, que contribuyen al desarrollo integral de las personas.</p></article>
        </div>
    </section>

    <section class="section paginas" aria-labelledby="paginas-title">
        <div class="section-heading"><h2 id="paginas-title">Conoce Oniria</h2></div>
        <div class="card-grid">
            <?php foreach ($paginas as [$slug, $titulo, $texto, $imagen]) : ?>
                <article class="card">
                    <img src="<?php echo esc_url(oniria_img($imagen)); ?>" alt="" loading="lazy">
                    <div class="card-body">
                        <h3><?php echo esc_html($titulo); ?></h3>
                        <p><?php echo esc_html($texto); ?></p>
                        <a class="button" href="<?php echo esc_url(oniria_url($slug)); ?>">Ver <?php echo esc_html(mb_strtolower($titulo)); ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section statement" aria-label="Citas">
        <div class="statement-inner">
            <?php foreach ($citas as [$cita, $autora]) : ?>
                <figure>
                    <blockquote>“<?php echo esc_html($cita); ?>”</blockquote>
                    <figcaption>— <?php echo esc_html($autora); ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </section>

    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
