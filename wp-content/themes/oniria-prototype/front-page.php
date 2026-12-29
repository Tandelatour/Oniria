<?php
/** Page d'accueil : résumé du site (qué, dónde, para quién, cómo) et accès aux pages. */
get_header();

// Sitio 5 « Museo » : accueil à part.
if (oniria_es_museo()) {
    get_template_part('parts/museo-inicio');
    get_footer();
    return;
}

$resumen = [
    [oniria_t('Qué hacemos'), oniria_t('Promovemos la salud mental, la educación y la transformación social a través de las artes.'), 'watercolor-1.webp'],
    [oniria_t('Dónde'), oniria_t('Desde Xalapa, Veracruz, México, en espacios presenciales y en línea.'), 'watercolor-3.webp'],
    [oniria_t('Para quién'), oniria_t('Personas, grupos y comunidades, así como organizaciones: escuelas, empresas, asociaciones y colectivos.'), 'watercolor-2.webp'],
    [oniria_t('Cómo'), oniria_t('Con arteterapia, arte comunitario, mediación artística y formación, desde la perspectiva de género y los derechos humanos.'), 'watercolor-4.webp'],
];

$pilares = [
    [oniria_t('Salud mental'), oniria_t('Acompañamos procesos orientados a la promoción y preservación de la salud mental, atendiendo las experiencias individuales y colectivas mediante la Arteterapia y la Psicoeducación a través de las Artes.'), 'pexels-pavel-danilyuk-8422171.webp', 'primary'],
    [oniria_t('Transformación social'), oniria_t('Facilitamos espacios de transformación en distintos contextos, favoreciendo la participación, la construcción de vínculos, la reflexión sobre las realidades sociales y el fortalecimiento de las comunidades mediante procesos de Arte Comunitario y Mediación Artística.'), 'pexels-hannah-barata-776560167-27865631.webp', 'teal'],
    [oniria_t('Educación'), oniria_t('Desarrollamos propuestas de Educación Artística y Educación a través de las Artes que reconocen estos procesos como espacios humanos de intercambio y creación conjunta, que contribuyen al desarrollo integral de las personas.'), 'pexels-anastasia-shuraeva-6966321.webp', 'terracotta'],
];

$paginas = [
    ['servicios', oniria_t('Servicios'), oniria_t('Arteterapia individual, proyectos de arte comunitario y de mediación artística.'), 'pexels-anete-lusina-31280577.webp'],
    ['formacion', oniria_t('Diplomados'), oniria_t('Diplomados para profesionales que desean integrar las artes en su práctica.'), 'pexels-shvetsa-5642025.webp'],
    ['nosotras', oniria_t('Quiénes somos'), oniria_t('Nuestra historia, misión, visión y valores, y el equipo que hace posible Oniria.'), 'pexels-roberto-hund-5318960.webp'],
];
?>
<main id="contenido">
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero-inner">
            <div class="hero-copy">
                <p class="frase"><?php echo esc_html(oniria_t('Consciencia creativa')); ?></p>
                <h1 id="hero-title"><?php echo oniria_axe() ? oniria_titulo_em(oniria_t('Arte para transformar realidades')) : esc_html(oniria_t('Arte para transformar realidades')); ?></h1>
                <p><?php echo esc_html(oniria_t('Somos una organización mexicana que explora el encuentro entre las artes, la salud mental, la educación y los procesos comunitarios, desarrollando propuestas que responden a las particularidades de cada contexto desde una perspectiva transdisciplinaria.')); ?></p>
                <p><?php echo esc_html(oniria_t('A través de nuestro trabajo buscamos abrir posibilidades para la expresión, la reflexión, el diálogo y la acción, reconociendo las artes como espacios desde los que podemos elaborar nuestras experiencias, construir sentidos y relacionarnos de manera compleja con el mundo que habitamos.')); ?></p>
                <div class="hero-actions">
                    <a class="button button-light" href="<?php echo esc_url(oniria_url('servicios')); ?>"><?php echo esc_html(oniria_t('Nuestros servicios')); ?></a>
                    <a class="link-light" href="#resumen"><?php echo esc_html(oniria_t('Descubre Oniria')); ?></a>
                </div>
                <?php if (oniria_axe()) : ?>
                    <ul class="hero-etiquetas">
                        <li><?php echo esc_html(oniria_t('Arte')); ?></li><li><?php echo esc_html(oniria_t('Salud mental')); ?></li><li><?php echo esc_html(oniria_t('Educación')); ?></li><li><?php echo esc_html(oniria_t('Comunidad')); ?></li>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="hero-collage" aria-hidden="true">
                <img class="mancha mancha-1" src="<?php echo esc_url(oniria_img('watercolor-2.webp')); ?>" alt="">
                <img class="mancha mancha-2" src="<?php echo esc_url(oniria_img('watercolor-4.webp')); ?>" alt="">
                <img class="mancha mancha-3" src="<?php echo esc_url(oniria_img('watercolor-3.webp')); ?>" alt="">
                <?php echo oniria_foto(apply_filters('oniria_hero_foto', in_array(oniria_axe(), ['herbier', 'calido', 'nocturno', 'vivo', 'materia'], true) ? 'pexels-gulsahaydgn-17639518-oniria.webp' : 'pexels-cottonbro-7669343.webp'), 'foto foto-1', '', false); ?>
                <?php echo oniria_foto('pexels-emeverydayliving-9743882.webp', 'foto foto-2', '', false); ?>
                <?php echo oniria_foto('pexels-jonathanborba-4309869.webp', 'foto foto-3', '', false); ?>
                <?php if (oniria_axe()) : ?>
                    <span class="pastilla pastilla-1"></span><span class="pastilla pastilla-2"></span>
                    <img class="rama" src="<?php echo esc_url(oniria_img('trazos/rama.svg')); ?>" alt="">
                    <img class="linea" src="<?php echo esc_url(oniria_img('trazos/linea.svg')); ?>" alt="">
                <?php endif; ?>
            </div>
        </div>
        <?php get_template_part('parts/onda'); ?>
    </section>

    <section class="section resumen" id="resumen" aria-label="<?php echo esc_attr(oniria_t('Oniria en resumen')); ?>">
        <dl class="resumen-grid" tabindex="0">
            <?php foreach ($resumen as [$titulo, $texto, $mancha]) : ?>
                <div style="--mancha:url('<?php echo esc_url(oniria_img($mancha)); ?>')">
                    <dt><?php echo esc_html($titulo); ?></dt>
                    <dd><?php echo esc_html($texto); ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
        <p class="deslizar" aria-hidden="true"><?php echo esc_html(oniria_t('Desliza →')); ?></p>
    </section>

    <?php if (!oniria_axe()) : ?>
    <section class="section cita-sola" aria-label="<?php echo esc_attr(oniria_t('Cita')); ?>">
        <figure>
            <blockquote><?php echo esc_html(oniria_t('“El arte es la expresión suprema del ser humano.”')); ?></blockquote>
            <figcaption>Isadora Duncan</figcaption>
        </figure>
    </section>
    <?php endif; ?>

    <section class="section pilares" id="pilares" aria-labelledby="pilares-title">
        <div class="section-heading">
            <p class="frase"><?php echo esc_html(oniria_t('Lo que nos mueve')); ?></p>
            <h2 id="pilares-title"><?php echo esc_html(oniria_t('Nuestros pilares')); ?></h2>
        </div>
        <div class="pilar-grid">
            <?php foreach ($pilares as [$titulo, $texto, $foto, $tono]) : ?>
                <article class="pilar tono-<?php echo esc_attr($tono); ?>">
                    <?php echo oniria_foto($foto); ?>
                    <?php if (oniria_axe()) : ?><span class="pilar-icono" aria-hidden="true"><img src="<?php echo esc_url(oniria_img('trazos/icono-' . ['primary' => 'salud', 'teal' => 'comunidad', 'terracotta' => 'educacion'][$tono] . '.svg')); ?>" alt=""></span><?php endif; ?>
                    <div class="pilar-body">
                        <h3><?php echo esc_html($titulo); ?></h3>
                        <p><?php echo esc_html($texto); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="deslizar" aria-hidden="true"><?php echo esc_html(oniria_t('Desliza →')); ?></p>
    </section>

    <?php if (!oniria_axe()) : ?>
    <section class="cita-banda" aria-label="<?php echo esc_attr(oniria_t('Cita')); ?>">
        <?php echo oniria_foto('pexels-nuta-sorokina-11018834.webp'); ?>
        <figure>
            <blockquote><?php echo esc_html(oniria_t('“El arte no debería aumentar ni reforzar la desgracia humana, sino aliviarla. El deber del arte es concebir nuevos ideales y modos de percepción y experiencia y, por tanto, ensanchar y abrir los límites del mundo.”')); ?></blockquote>
            <figcaption>Juhani Pallasmaa</figcaption>
        </figure>
    </section>
    <?php else : ?>
    <section class="section voces" aria-labelledby="voces-title">
        <h2 class="rotulo" id="voces-title"><span><?php echo esc_html(oniria_t('Voces que inspiran')); ?></span></h2>
        <div class="voces-grid">
            <?php foreach ([
                [oniria_t('“Mi arte es una manera de restablecer los vínculos que me unen al universo.”'), 'Ana Mendieta'],
                [oniria_t('“El arte es la expresión suprema del ser humano.”'), 'Isadora Duncan'],
                [oniria_t('“El arte no debería aumentar ni reforzar la desgracia humana, sino aliviarla. El deber del arte es concebir nuevos ideales y modos de percepción y experiencia y, por tanto, ensanchar y abrir los límites del mundo.”'), 'Juhani Pallasmaa'],
            ] as [$cita, $autor]) : ?>
                <figure class="voz">
                    <blockquote><?php echo esc_html($cita); ?></blockquote>
                    <figcaption><?php echo esc_html($autor); ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="franja" aria-hidden="true">
        <?php echo oniria_foto('pexels-pavel-danilyuk-8381882.webp'); ?>
        <?php echo oniria_foto('pexels-jonathanborba-35842243.webp'); ?>
        <p class="franja-palabras"><?php echo esc_html(oniria_t('Arte.')); ?><br><?php echo esc_html(oniria_t('Encuentro.')); ?><br><?php echo esc_html(oniria_t('Cuidado.')); ?><br><?php echo esc_html(oniria_t('Transformación.')); ?></p>
        <?php echo oniria_foto('pexels-steve-933967.webp'); ?>
        <?php echo oniria_foto('pexels-nuta-sorokina-11018834.webp'); ?>
    </section>
    <?php endif; ?>

    <?php
    // Textes ajoutés le 11/12/2026 pour étoffer l'accueil (référencement), à partir du document de contenu.
    // À FAIRE VALIDER PAR ALEIDA : historia (reprise du Doc), preguntas frecuentes (en partie rédigées).
    ?>
    <section class="section historia" aria-labelledby="historia-title">
        <div class="historia-inner">
            <div class="historia-texto">
                <p class="frase"><?php echo esc_html(oniria_t('Desde 2020')); ?></p>
                <h2 id="historia-title"><?php echo esc_html(oniria_t('Arte para cuidar la salud mental y el tejido social')); ?></h2>
                <p><?php echo esc_html(oniria_t('Oniria Consciencia Creativa A.C. nace en Xalapa en 2020, en plena pandemia de COVID-19. En medio del confinamiento, identificamos la necesidad de generar alternativas para la preservación de la salud mental, de sostener los vínculos y de fortalecer el tejido social como parte fundamental del bienestar.')); ?></p>
                <p><?php echo esc_html(oniria_t('Desde entonces, las artes ocupan un lugar central en nuestro trabajo por sus posibilidades simbólicas, afectivas, relacionales y pedagógicas. Acompañamos a personas, grupos, escuelas, empresas y comunidades con propuestas que se mantienen en continua escucha y movimiento.')); ?></p>
                <a class="link-mas" href="<?php echo esc_url(oniria_url('nosotras')); ?>"><?php echo esc_html(oniria_t('Conoce nuestra historia')); ?> <span aria-hidden="true">→</span></a>
            </div>
            <figure class="historia-mision">
                <figcaption><?php echo esc_html(oniria_t('Nuestra misión')); ?></figcaption>
                <p><?php echo esc_html(oniria_t('Promover la salud mental, la educación y la transformación social a través de las artes, desde la perspectiva de género y con base en la defensa de los derechos humanos.')); ?></p>
            </figure>
        </div>
    </section>

    <section class="section preguntas" aria-labelledby="preguntas-title">
        <div class="section-heading">
            <p class="frase"><?php echo esc_html(oniria_t('Para empezar')); ?></p>
            <h2 id="preguntas-title"><?php echo esc_html(oniria_t('Preguntas frecuentes')); ?></h2>
        </div>
        <div class="preguntas-lista">
            <?php foreach ([
                [oniria_t('¿Qué es la arteterapia?'), oniria_t('La arteterapia es una disciplina de acompañamiento terapéutico que encuentra en el hacer creador una vía para favorecer procesos de transformación personal. A través de sus producciones, las personas exploran su experiencia y su mundo interior, y pueden surgir nuevos significados y perspectivas.')],
                [oniria_t('¿Necesito saber dibujar o tener experiencia artística?'), oniria_t('No. No se requieren conocimientos ni formación artística previa: lo importante es el proceso de creación y lo que se descubre en él, no el resultado estético.')],
                [oniria_t('¿Las sesiones son presenciales o en línea?'), oniria_t('Ambas. Ofrecemos sesiones presenciales en Xalapa, Veracruz, y sesiones virtuales para personas de cualquier lugar de México y del mundo.')],
                [oniria_t('¿Trabajan con escuelas, empresas y organizaciones?'), oniria_t('Sí. Diseñamos talleres, capacitaciones y proyectos de arte comunitario y mediación artística a la medida de cada institución, y ofrecemos diplomados para profesionales que desean integrar las artes en su práctica.')],
            ] as $i => [$pregunta, $respuesta]) : ?>
                <details class="desplegable"<?php echo 0 === $i ? ' open' : ''; ?>>
                    <summary><?php echo esc_html($pregunta); ?></summary>
                    <p><?php echo esc_html($respuesta); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section paginas" aria-labelledby="paginas-title">
        <div class="section-heading">
            <p class="frase"><?php echo esc_html(oniria_t('Conoce Oniria')); ?></p>
            <h2 id="paginas-title"><?php echo esc_html(oniria_t('Un espacio para crear, sentir y transformar')); ?></h2>
        </div>
        <div class="mosaico">
            <?php foreach ($paginas as [$slug, $titulo, $texto, $foto]) : ?>
                <a class="tesela" href="<?php echo esc_url(oniria_url($slug)); ?>">
                    <?php echo oniria_foto($foto); ?>
                    <span class="tesela-body">
                        <span class="tesela-titulo"><?php echo esc_html($titulo); ?></span>
                        <span class="tesela-texto"><?php echo esc_html($texto); ?></span>
                        <span class="tesela-link"><?php echo esc_html(oniria_t('Ver más →')); ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>


    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
