<?php
/** Page Servicios : arteterapia, arte comunitario, capacitaciones et diplomados. */
get_header();
$diplomados = require __DIR__ . '/inc/diplomados.php';
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'teal',
        'frase'  => 'Acompañar a través de las artes',
        'titulo' => 'Servicios',
        'intro'  => 'Acompañamos a personas, comunidades y organizaciones a través de las artes, en espacios presenciales y en línea.',
        'imagen' => 'galeria/pexels-anete-lusina-31280577.webp',
        'estilo' => 'arco',
    ]); ?>

    <nav class="subnav" aria-label="Servicios">
        <a href="#arteterapia-individual">Arteterapia individual</a>
        <a href="#arte-comunitario">Arte Comunitario y Mediación Artística</a>
        <a href="#capacitaciones">Capacitaciones</a>
        <a href="#diplomados">Diplomados</a>
    </nav>

    <section class="section split" id="arteterapia-individual">
        <img class="split-img" src="<?php echo esc_url(oniria_img('galeria/pexels-rahulp9800-3893650.webp')); ?>" alt="" loading="lazy">
        <div class="prose">
            <h2>Arteterapia individual presencial y online</h2>
            <blockquote class="cita">«La arteterapia es un acompañamiento terapéutico de personas puestas en situación de creación, de tal manera que su recorrido de obra en obra haga proceso de transformación de sí mismas.»<cite>— Jean-Pierre Klein</cite></blockquote>
            <a class="button" href="<?php echo esc_url(oniria_url('contacto')); ?>">Agendar una sesión</a>
        </div>
    </section>

    <section class="section split split-reverse split-largo" id="arte-comunitario">
        <img class="split-img" src="<?php echo esc_url(oniria_img('galeria/pexels-hannah-barata-776560167-27865633.webp')); ?>" alt="" loading="lazy">
        <div class="prose">
            <h2>Desarrollo de proyectos sociales de Arte Comunitario y Mediación Artística</h2>
            <p>Con Arte Comunitario nos referimos a aquellas prácticas artísticas que buscan promover la cultura, reforzar la identidad y fortalecer el tejido social a partir del abordaje de las problemáticas sociales y la atención a las necesidades de una comunidad.</p>
            <p>Se caracteriza por la colaboración de los miembros de la comunidad en todas las fases del proyecto, desde la planificación hasta la ejecución. Aunque en ocasiones se puede contar con el apoyo de artistas y organizaciones locales.</p>
            <p>Las creaciones artísticas no se conciben como un producto acabado, ya que con ellas se pretende promover la reflexión, el diálogo y el encuentro con el otro. Así cada obra se mantiene viva.</p>
            <p>No se busca la participación exclusiva de personas con formación estricta en arte. De hecho, uno de los objetivos del arte comunitario es descentralizar la escuela como el único espacio de formación y reconocer el componente pedagógico de los procesos comunitarios.</p>
            <p>El trabajo comunitario se caracteriza por la horizontalidad. Entonces el gestor cultural propone crear con la comunidad y no sobre la comunidad. Su objetivo es promover la cooperación y la evaluación constante, no sólo movilizar productos culturales.</p>
            <h3>Algunos de los beneficios del arte comunitario son:</h3>
            <ul>
                <li>La transformación de los espacios públicos en lugares seguros y de convivencia.</li>
                <li>La celebración de la identidad comunitaria.</li>
                <li>La promoción de la inclusión.</li>
                <li>El fortalecimiento del tejido social.</li>
                <li>La exposición y tratamiento de problemas sociales.</li>
            </ul>
            <p>En conclusión, el arte comunitario reconoce la expresión artística como un motor de cambio, colocando la participación, la reflexión y el diálogo en el centro del proceso creativo. Su impacto radica en la atención a las necesidades comunitarias y la transformación social que resulta de ello.</p>
        </div>
    </section>

    <section class="section" id="capacitaciones">
        <div class="tarjeta-media">
            <img src="<?php echo esc_url(oniria_img('galeria/pexels-shvetsa-5642025.webp')); ?>" alt="" loading="lazy">
            <div class="tarjeta-media-body">
                <p class="frase">Para equipos</p>
                <h2>Capacitaciones a organizaciones</h2>
                <ul class="etiquetas">
                    <li>Escuelas</li><li>Empresas</li><li>Asociaciones</li><li>Colectivos</li>
                </ul>
                <a class="button" href="<?php echo esc_url(oniria_url('contacto')); ?>">Solicitar información</a>
            </div>
        </div>
    </section>

    <section class="section diplomados" id="diplomados">
        <div class="section-heading"><h2>Diplomados</h2></div>
        <div class="diplomado-list">
            <?php foreach ($diplomados as $d) : ?>
                <details class="diplomado" id="<?php echo esc_attr($d['id']); ?>">
                    <summary>
                        <span class="diplomado-titulo"><?php echo esc_html($d['titulo']); ?></span>
                        <?php if (!empty($d['duracion'])) : ?><span class="diplomado-duracion"><?php echo esc_html($d['duracion']); ?></span><?php endif; ?>
                    </summary>
                    <div class="diplomado-body prose">
                        <?php if (empty($d['descripcion'])) : ?>
                            <p>Información próximamente.</p>
                        <?php endif; ?>
                        <?php foreach ($d['descripcion'] as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?>
                        <?php if (!empty($d['objetivo'])) : ?>
                            <h3>Objetivo general</h3>
                            <p><?php echo esc_html($d['objetivo']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($d['especificos'])) : ?>
                            <h3>Objetivos específicos</h3>
                            <ul><?php foreach ($d['especificos'] as $o) : ?><li><?php echo esc_html($o); ?></li><?php endforeach; ?></ul>
                        <?php endif; ?>
                        <?php if (!empty($d['poblacion'])) : ?>
                            <h3>Población objetivo</h3>
                            <p><?php echo esc_html($d['poblacion']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($d['modulos'])) : ?>
                            <h3>Programa</h3>
                            <ol class="modulos">
                                <?php foreach ($d['modulos'] as $modulo => $temas) : ?>
                                    <li>
                                        <strong><?php echo esc_html($modulo); ?></strong>
                                        <?php if (isset($temas['texto'])) : ?>
                                            <p><?php echo esc_html($temas['texto']); ?></p>
                                        <?php elseif ($temas) : ?>
                                            <ul><?php foreach ($temas as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?></ul>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        <?php endif; ?>
                        <a class="button" href="<?php echo esc_url(oniria_url('contacto')); ?>">Quiero inscribirme</a>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
