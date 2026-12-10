<?php
/** Page d'accueil : résumé du site (qué, dónde, para quién, cómo) et accès aux pages. */
get_header();

$resumen = [
    ['Qué hacemos', 'Promovemos la salud mental, la educación y la transformación social a través de las artes.', 'watercolor-1.webp'],
    ['Dónde', 'Desde Xalapa, Veracruz, México, en espacios presenciales y en línea.', 'watercolor-3.webp'],
    ['Para quién', 'Personas, grupos y comunidades, así como organizaciones: escuelas, empresas, asociaciones y colectivos.', 'watercolor-2.webp'],
    ['Cómo', 'Con arteterapia, arte comunitario, mediación artística y formación, desde la perspectiva de género y los derechos humanos.', 'watercolor-4.webp'],
];

$pilares = [
    ['Salud mental', 'Acompañamos procesos orientados a la promoción y preservación de la salud mental, atendiendo las experiencias individuales y colectivas mediante la Arteterapia y la Psicoeducación a través de las Artes.', 'pexels-rahulp9800-3893650.webp', 'primary'],
    ['Transformación social', 'Facilitamos espacios de transformación en distintos contextos, favoreciendo la participación, la construcción de vínculos, la reflexión sobre las realidades sociales y el fortalecimiento de las comunidades mediante procesos de Arte Comunitario y Mediación Artística.', 'pexels-hannah-barata-776560167-27865630.webp', 'teal'],
    ['Educación', 'Desarrollamos propuestas de Educación Artística y Educación a través de las Artes que reconocen estos procesos como espacios humanos de intercambio y creación conjunta, que contribuyen al desarrollo integral de las personas.', 'pexels-anastasia-shuraeva-6966321.webp', 'terracotta'],
];

$paginas = [
    ['servicios', 'Servicios', 'Arteterapia individual, proyectos de arte comunitario y mediación artística, capacitaciones y diplomados.', 'pexels-anete-lusina-31280577.webp'],
    ['nosotras', 'Nosotras', 'Nuestra historia, misión, visión y valores, y el equipo que hace posible Oniria.', 'pexels-roberto-hund-5318960.webp'],
    ['proyectos', 'Proyectos', 'Los procesos que hemos acompañado y las voces de quienes participaron.', 'pexels-cottonbro-7117276.webp'],
    ['contacto', 'Contacto', '¿Tienes una pregunta o quieres colaborar? Escríbenos.', 'pexels-bobotaks-4583874.webp'],
];
?>
<main id="contenido">
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero-inner">
            <div class="hero-copy">
                <p class="frase">Consciencia creativa</p>
                <h1 id="hero-title">Arte para transformar realidades</h1>
                <p>Somos una organización mexicana que explora el encuentro entre las artes, la salud mental, la educación y los procesos comunitarios, desarrollando propuestas que responden a las particularidades de cada contexto desde una perspectiva transdisciplinaria.</p>
                <p>A través de nuestro trabajo buscamos abrir posibilidades para la expresión, la reflexión, el diálogo y la acción, reconociendo las artes como espacios desde los que podemos elaborar nuestras experiencias, construir sentidos y relacionarnos de manera compleja con el mundo que habitamos.</p>
                <div class="hero-actions">
                    <a class="button button-light" href="<?php echo esc_url(oniria_url('servicios')); ?>">Nuestros servicios</a>
                    <a class="link-light" href="#resumen">Descubre Oniria</a>
                </div>
            </div>
            <div class="hero-collage" aria-hidden="true">
                <img class="mancha mancha-1" src="<?php echo esc_url(oniria_img('watercolor-1.webp')); ?>" alt="">
                <img class="mancha mancha-2" src="<?php echo esc_url(oniria_img('watercolor-4.webp')); ?>" alt="">
                <img class="mancha mancha-3" src="<?php echo esc_url(oniria_img('watercolor-3.webp')); ?>" alt="">
                <img class="foto foto-1" src="<?php echo esc_url(oniria_img('galeria/pexels-cottonbro-7669343.webp')); ?>" alt="">
                <img class="foto foto-2" src="<?php echo esc_url(oniria_img('galeria/pexels-emeverydayliving-9743882.webp')); ?>" alt="">
                <img class="foto foto-3" src="<?php echo esc_url(oniria_img('galeria/pexels-oz-art-266259698-14724356.webp')); ?>" alt="">
            </div>
        </div>
        <?php get_template_part('parts/onda'); ?>
    </section>

    <section class="section resumen" id="resumen" aria-label="Oniria en resumen">
        <dl class="resumen-grid">
            <?php foreach ($resumen as [$titulo, $texto, $mancha]) : ?>
                <div style="--mancha:url('<?php echo esc_url(oniria_img($mancha)); ?>')">
                    <dt><?php echo esc_html($titulo); ?></dt>
                    <dd><?php echo esc_html($texto); ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
        <p class="deslizar" aria-hidden="true">Desliza →</p>
    </section>

    <section class="section pilares" id="pilares" aria-labelledby="pilares-title">
        <div class="section-heading">
            <p class="frase">Lo que nos mueve</p>
            <h2 id="pilares-title">Nuestros pilares</h2>
        </div>
        <div class="pilar-grid">
            <?php foreach ($pilares as [$titulo, $texto, $foto, $tono]) : ?>
                <article class="pilar tono-<?php echo esc_attr($tono); ?>">
                    <img src="<?php echo esc_url(oniria_img('galeria/' . $foto)); ?>" alt="" loading="lazy">
                    <div class="pilar-body">
                        <h3><?php echo esc_html($titulo); ?></h3>
                        <p><?php echo esc_html($texto); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="deslizar" aria-hidden="true">Desliza →</p>
    </section>

    <section class="cita-banda" aria-label="Cita">
        <img src="<?php echo esc_url(oniria_img('galeria/pexels-nur-demirbas-627769864-35151397.webp')); ?>" alt="" loading="lazy">
        <figure>
            <blockquote>“El arte no debería aumentar ni reforzar la desgracia humana, sino aliviarla. El deber del arte es concebir nuevos ideales y modos de percepción y experiencia y, por tanto, ensanchar y abrir los límites del mundo.”</blockquote>
            <figcaption>Juhani Pallasmaa</figcaption>
        </figure>
    </section>

    <section class="section paginas" aria-labelledby="paginas-title">
        <div class="section-heading">
            <p class="frase">Conoce Oniria</p>
            <h2 id="paginas-title">Un espacio para crear, sentir y transformar</h2>
        </div>
        <div class="mosaico">
            <?php foreach ($paginas as [$slug, $titulo, $texto, $foto]) : ?>
                <a class="tesela" href="<?php echo esc_url(oniria_url($slug)); ?>">
                    <img src="<?php echo esc_url(oniria_img('galeria/' . $foto)); ?>" alt="" loading="lazy">
                    <span class="tesela-body">
                        <span class="tesela-titulo"><?php echo esc_html($titulo); ?></span>
                        <span class="tesela-texto"><?php echo esc_html($texto); ?></span>
                        <span class="tesela-link">Ver más →</span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section citas" aria-label="Citas">
        <figure>
            <blockquote>“Mi arte es una manera de restablecer los vínculos que me unen al universo.”</blockquote>
            <figcaption>Ana Mendieta</figcaption>
        </figure>
        <figure>
            <blockquote>“El arte es la expresión suprema del ser humano.”</blockquote>
            <figcaption>Isadora Duncan</figcaption>
        </figure>
    </section>

    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
