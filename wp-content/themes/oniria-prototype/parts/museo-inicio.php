<?php
/** Sitio 5 « Museo » : accueil. L'atelier d'abord, puis une exposition en quelques salles. */
$salas = [
    ['servicios', oniria_t('Servicios'), 'rostro.svg', 'rostro'],
    ['formacion', oniria_t('Diplomados'), 'arcadas.webp', ''],
    ['nosotras', oniria_t('Quiénes somos'), 'escalera.webp', ''],
];
$utiles = [
    ['pincel', oniria_t('Pincel'), '<path d="M4 20c3 .4 5.5-.4 6-3.2.2-1.4-.9-2.6-2.3-2.600C5 14.2 6 18 4 20Zm6.2-5.800L19 4.600c.8-.8 2 .3 1.3 1.200l-8.3 10"/>'],
    ['goma', oniria_t('Goma'), '<path d="m13.5 5.5 5 5-8.2 8.200H7l-2.6-2.600a1.2 1.2 0 0 1 0-1.700Zm-4.3 4.3 5 5M12 18.700h8"/>'],
    ['forma', oniria_t('Formas: añade, mueve y transforma'), '<circle cx="12" cy="12" r="7.5"/>'],
];
$colores = [
    ['malva', '#9a7183', oniria_t('Malva')], ['salvia', '#a8b594', oniria_t('Salvia')], ['agua', '#72a09e', oniria_t('Agua')], ['pizarra', '#6a7584', oniria_t('Pizarra')],
    ['oro', '#c5a36a', oniria_t('Oro')], ['terracota', '#c77f6b', oniria_t('Terracota')], ['tinta', '#232326', oniria_t('Tinta')], ['papel', '#fbf8f3', oniria_t('Papel')],
];
$estilos = [
    ['linea', oniria_t('Línea'), '<path d="M3 14c3-6 6-6 9-2s6 3 9-2"/>'],
    ['carbon', oniria_t('Carboncillo'), '<path d="M3 15 9 7l-1 8 6-8-1 8 6-7-1 6 3-3"/>'],
    ['papel', oniria_t('Papel recortado'), '<path fill="currentColor" fill-opacity=".28" d="M5 9c2-5 8-6 12-4s4 8 1 11-9 4-12 1-2-5-1-8Z"/>'],
    ['puntos', oniria_t('Puntos'), '<path stroke-width="2" d="M6 8h.01M11 5h.01M16 7h.01M8 12h.01M13 10h.01M18 12h.01M6 16h.01M11 15h.01M15 16h.01M12 19h.01M18 18h.01"/>'],
];
$icono = fn(string $d) => '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
$pilares = [
    [oniria_t('Salud mental'), oniria_t('Acompañamos procesos orientados a la promoción y preservación de la salud mental, atendiendo las experiencias individuales y colectivas mediante la Arteterapia y la Psicoeducación a través de las Artes.'), 'nube.webp'],
    [oniria_t('Transformación social'), oniria_t('Facilitamos espacios de transformación en distintos contextos, favoreciendo la participación, la construcción de vínculos, la reflexión sobre las realidades sociales y el fortalecimiento de las comunidades mediante procesos de Arte Comunitario y Mediación Artística.'), 'manos.webp'],
    [oniria_t('Educación'), oniria_t('Desarrollamos propuestas de Educación Artística y Educación a través de las Artes que reconocen estos procesos como espacios humanos de intercambio y creación conjunta, que contribuyen al desarrollo integral de las personas.'), 'avion.webp'],
];
?>
<main id="contenido">
    <section class="m-taller" aria-labelledby="hero-title">
        <div class="m-escena"><canvas class="m-lienzo" tabindex="0" role="img" aria-label="<?php echo esc_attr(oniria_t('Lienzo interactivo con formas de colores y el rostro de Oniria. Con el teclado: Intro elige una forma, las flechas la mueven, + y − cambian su tamaño.')); ?>"></canvas></div>
        <div class="m-taller-texto">
            <h1 id="hero-title"><?php echo esc_html(oniria_t('Arte para transformar realidades')); ?></h1>
            <p><?php echo esc_html(oniria_t('Explora, mezcla y da forma a tu propia obra.')); ?></p>
            <button type="button" class="m-boton m-crear"><?php echo esc_html(oniria_t('Crea tu propia obra')); ?> <span aria-hidden="true">→</span></button>
            <a class="m-enlace" href="<?php echo esc_url(oniria_url('servicios')); ?>"><?php echo esc_html(oniria_t('Nuestros servicios')); ?></a>
        </div>
        <div class="m-panel" role="group" aria-label="<?php echo esc_attr(oniria_t('Taller')); ?>">
            <fieldset>
                <legend><?php echo esc_html(oniria_t('Herramientas')); ?></legend>
                <div class="m-fila m-utiles">
                    <?php foreach ($utiles as [$id, $nombre, $d]) : ?>
                        <button type="button" class="m-util" data-util="<?php echo esc_attr($id); ?>" aria-pressed="false" aria-label="<?php echo esc_attr($nombre); ?>" title="<?php echo esc_attr($nombre); ?>"><?php echo $icono($d); // SVG fixe. ?></button>
                    <?php endforeach; ?>
                    <button type="button" class="m-util" data-accion="sorpresa" aria-label="<?php echo esc_attr(oniria_t('Sorpréndeme: otra composición')); ?>" title="<?php echo esc_attr(oniria_t('Sorpréndeme: otra composición')); ?>"><?php echo $icono('<path d="M12 3c.6 5.5 3.5 8.4 9 9-5.5.6-8.4 3.5-9 9-.6-5.5-3.5-8.4-9-9 5.5-.6 8.4-3.5 9-9Z"/>'); ?></button>
                    <button type="button" class="m-ver" data-accion="rostro" aria-pressed="true" aria-label="<?php echo esc_attr(oniria_t('Mostrar el rostro')); ?>" title="<?php echo esc_attr(oniria_t('Mostrar u ocultar el rostro')); ?>"><?php echo $icono('<path d="M2.500 12C5 7.600 8.200 5.500 12 5.500s7 2.100 9.500 6.500c-2.500 4.400-5.700 6.500-9.500 6.500S5 16.400 2.500 12Z"/><circle cx="12" cy="12" r="2.800"/><path class="m-tacha" d="M4.500 19.500l15-15"/>'); ?></button>
                </div>
            </fieldset>
            <fieldset>
                <legend><?php echo esc_html(oniria_t('Colores')); ?></legend>
                <div class="m-fila m-colores">
                    <?php foreach ($colores as [$id, $hex, $nombre]) : ?>
                        <button type="button" class="m-color" data-color="<?php echo esc_attr($id); ?>" style="--c:<?php echo esc_attr($hex); ?>" aria-pressed="false" aria-label="<?php echo esc_attr($nombre); ?>" title="<?php echo esc_attr($nombre); ?>"></button>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <fieldset>
                <legend><?php echo esc_html(oniria_t('Estilo')); ?></legend>
                <div class="m-fila">
                    <?php foreach ($estilos as [$id, $nombre, $d]) : ?>
                        <button type="button" class="m-estilo" data-estilo="<?php echo esc_attr($id); ?>" aria-pressed="false" aria-label="<?php echo esc_attr($nombre); ?>" title="<?php echo esc_attr($nombre); ?>"><?php echo $icono($d); // SVG fixe. ?></button>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <div class="m-acciones">
                <button type="button" class="m-guardar" data-accion="guardar"><?php echo esc_html(oniria_t('Guardar mi obra')); ?> <?php echo $icono('<path d="M12 5v10m-4-4 4 4 4-4M6 19h12"/>'); ?></button>
                <button type="button" data-accion="deshacer"><?php echo $icono('<path d="M9 6 5 10l4 4M5 10h9a5 5 0 0 1 0 10h-3"/>'); ?><span><?php echo esc_html(oniria_t('Deshacer')); ?></span></button>
                <button type="button" data-accion="vaciar"><?php echo $icono('<path d="M5 7h14M10 7V4h4v3M7 7l1 13h8l1-13"/>'); ?><span><?php echo esc_html(oniria_t('Vaciar')); ?></span></button>
            </div>
        </div>
        <button type="button" class="m-salir"><b><?php echo esc_html(oniria_t('Salir del taller')); ?></b> <span aria-hidden="true">×</span></button>
        <p class="m-aviso" role="status" data-guardada="<?php echo esc_attr(oniria_t('Tu obra se guardó en tu dispositivo.')); ?>"></p>
    </section>

    <section class="m-universo" aria-labelledby="universo-title">
        <div class="m-universo-foto"><img src="<?php echo esc_url(oniria_img('museo/escultura.webp')); ?>" alt="" width="900" height="1125"></div>
        <div class="m-universo-texto m-bloque">
            <h2 id="universo-title"><?php echo esc_html(oniria_t('Un espacio para crear, sentir y transformar')); ?></h2>
            <p><?php echo esc_html(oniria_t('Somos una organización mexicana que explora el encuentro entre las artes, la salud mental, la educación y los procesos comunitarios, desarrollando propuestas que responden a las particularidades de cada contexto desde una perspectiva transdisciplinaria.')); ?></p>
            <a class="m-enlace" href="<?php echo esc_url(oniria_url('nosotras')); ?>"><?php echo esc_html(oniria_t('Descubre Oniria')); ?> <span aria-hidden="true">→</span></a>
        </div>
        <ul class="m-salas m-grid">
            <?php foreach ($salas as [$slug, $titulo, $foto, $clase]) : ?>
                <li><a href="<?php echo esc_url(oniria_url($slug)); ?>">
                    <span class="m-sala-arco <?php echo $clase ? 'es-' . esc_attr($clase) : ''; ?>"><?php if ($clase) { echo oniria_museo_mancha(0); } ?><img src="<?php echo esc_url(oniria_img('museo/' . $foto)); ?>" alt="" loading="lazy" width="900" height="1125"></span>
                    <span class="m-sala-nombre"><?php echo esc_html($titulo); ?></span>
                </a></li>
            <?php endforeach; ?>
        </ul>
        <svg class="m-hilo" viewBox="0 0 1440 520" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.4" vector-effect="non-scaling-stroke" d="M760 540c60-110 170-120 300-92s240 40 420-60"/></svg>
    </section>

    <section class="m-cartela" aria-label="<?php echo esc_attr(oniria_t('Oniria en resumen')); ?>">
        <dl class="m-grid">
            <?php foreach ([
                [oniria_t('Qué hacemos'), oniria_t('Promovemos la salud mental, la educación y la transformación social a través de las artes.')],
                [oniria_t('Dónde'), oniria_t('Desde Xalapa, Veracruz, México, en espacios presenciales y en línea.')],
                [oniria_t('Para quién'), oniria_t('Personas, grupos y comunidades, así como organizaciones: escuelas, empresas, asociaciones y colectivos.')],
                [oniria_t('Cómo'), oniria_t('Con arteterapia, arte comunitario, mediación artística y formación, desde la perspectiva de género y los derechos humanos.')],
            ] as [$k, $v]) : ?>
                <div><dt><?php echo esc_html($k); ?></dt><dd><?php echo esc_html($v); ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </section>

    <section class="m-pilares" aria-labelledby="pilares-title">
        <h2 id="pilares-title" class="m-bloque"><?php echo esc_html(oniria_t('Nuestros pilares')); ?></h2>
        <div class="m-pilares-grid m-grid">
            <?php foreach ($pilares as [$titulo, $texto, $foto]) : ?>
                <article>
                    <img src="<?php echo esc_url(oniria_img('museo/' . $foto)); ?>" alt="" loading="lazy" width="900" height="1050">
                    <h3><?php echo esc_html($titulo); ?></h3>
                    <p><?php echo esc_html($texto); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="m-voces" aria-label="<?php echo esc_attr(oniria_t('Voces que inspiran')); ?>">
        <?php echo oniria_museo_mancha(1, 'm-voces-1'), oniria_museo_mancha(2, 'm-voces-2'); ?>
        <div class="m-voces-grid m-grid">
            <?php foreach ([
                [oniria_t('“Mi arte es una manera de restablecer los vínculos que me unen al universo.”'), 'Ana Mendieta'],
                [oniria_t('“El arte es la expresión suprema del ser humano.”'), 'Isadora Duncan'],
                [oniria_t('“El arte no debería aumentar ni reforzar la desgracia humana, sino aliviarla. El deber del arte es concebir nuevos ideales y modos de percepción y experiencia y, por tanto, ensanchar y abrir los límites del mundo.”'), 'Juhani Pallasmaa'],
            ] as [$cita, $autor]) : ?>
                <figure><blockquote><?php echo esc_html($cita); ?></blockquote><figcaption><?php echo esc_html($autor); ?></figcaption></figure>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="m-historia" aria-labelledby="historia-title">
        <div class="m-historia-foto"><?php echo oniria_museo_mancha(2, 'c-sage'); ?><img src="<?php echo esc_url(oniria_img('museo/formas.webp')); ?>" alt="" loading="lazy" width="900" height="1125"></div>
        <div class="m-historia-texto m-bloque">
            <h2 id="historia-title"><?php echo esc_html(oniria_t('Arte para cuidar la salud mental y el tejido social')); ?></h2>
            <p><?php echo esc_html(oniria_t('Oniria Consciencia Creativa A.C. nace en Xalapa en 2020, en plena pandemia de COVID-19. En medio del confinamiento, identificamos la necesidad de generar alternativas para la preservación de la salud mental, de sostener los vínculos y de fortalecer el tejido social como parte fundamental del bienestar.')); ?></p>
            <p><?php echo esc_html(oniria_t('Desde entonces, las artes ocupan un lugar central en nuestro trabajo por sus posibilidades simbólicas, afectivas, relacionales y pedagógicas. Acompañamos a personas, grupos, escuelas, empresas y comunidades con propuestas que se mantienen en continua escucha y movimiento.')); ?></p>
            <a class="m-enlace" href="<?php echo esc_url(oniria_url('nosotras')); ?>"><?php echo esc_html(oniria_t('Conoce nuestra historia')); ?> <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <section class="m-mision">
        <figure class="m-bloque">
            <figcaption class="m-rotulo"><?php echo esc_html(oniria_t('Nuestra misión')); ?></figcaption>
            <p><?php echo esc_html(oniria_t('Promover la salud mental, la educación y la transformación social a través de las artes, desde la perspectiva de género y con base en la defensa de los derechos humanos.')); ?></p>
        </figure>
    </section>

    <section class="m-preguntas" aria-labelledby="preguntas-title">
        <h2 id="preguntas-title"><?php echo esc_html(oniria_t('Preguntas frecuentes')); ?></h2>
        <div>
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

    <?php get_template_part('parts/cta'); ?>
</main>
