<?php
/** Page Servicios : arteterapia, arte comunitario, capacitaciones et diplomados. */
get_header();
$diplomados = oniria_datos('diplomados');
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'teal',
        'frase'  => oniria_t('Acompañar a través de las artes'),
        'titulo' => oniria_t('Servicios'),
        'intro'  => oniria_t('Acompañamos a personas, comunidades y organizaciones a través de las artes, en espacios presenciales y en línea.'),
        'imagen' => 'galeria/pexels-anete-lusina-31280577.webp',
        'estilo' => 'arco',
    ]); ?>

    <nav class="subnav" aria-label="<?php echo esc_attr(oniria_t('Servicios')); ?>">
        <a href="#arteterapia-individual"><?php echo esc_html(oniria_t('Arteterapia individual')); ?></a>
        <a href="#arte-comunitario"><?php echo esc_html(oniria_t('Arte Comunitario y Mediación Artística')); ?></a>
        <a href="#capacitaciones"><?php echo esc_html(oniria_t('Capacitaciones')); ?></a>
        <a href="#diplomados"><?php echo esc_html(oniria_t('Diplomados')); ?></a>
    </nav>

    <section class="section split" id="arteterapia-individual">
        <img class="split-img" src="<?php echo esc_url(oniria_img('galeria/pexels-rahulp9800-3893650.webp')); ?>" alt="" loading="lazy">
        <div class="prose">
            <h2><?php echo esc_html(oniria_t('Arteterapia individual presencial y online')); ?></h2>
            <blockquote class="cita"><?php echo esc_html(oniria_t('«La arteterapia es un acompañamiento terapéutico de personas puestas en situación de creación, de tal manera que su recorrido de obra en obra haga proceso de transformación de sí mismas.»')); ?><cite>— Jean-Pierre Klein</cite></blockquote>
            <a class="button" href="<?php echo esc_url(oniria_url('contacto')); ?>"><?php echo esc_html(oniria_t('Agendar una sesión')); ?></a>
        </div>
    </section>

    <section class="section split split-reverse split-largo" id="arte-comunitario">
        <img class="split-img" src="<?php echo esc_url(oniria_img('galeria/pexels-hannah-barata-776560167-27865633.webp')); ?>" alt="" loading="lazy">
        <div class="prose">
            <h2><?php echo esc_html(oniria_t('Desarrollo de proyectos sociales de Arte Comunitario y Mediación Artística')); ?></h2>
            <p><?php echo esc_html(oniria_t('Con Arte Comunitario nos referimos a aquellas prácticas artísticas que buscan promover la cultura, reforzar la identidad y fortalecer el tejido social a partir del abordaje de las problemáticas sociales y la atención a las necesidades de una comunidad.')); ?></p>
            <p><?php echo esc_html(oniria_t('Se caracteriza por la colaboración de los miembros de la comunidad en todas las fases del proyecto, desde la planificación hasta la ejecución. Aunque en ocasiones se puede contar con el apoyo de artistas y organizaciones locales.')); ?></p>
            <p><?php echo esc_html(oniria_t('Las creaciones artísticas no se conciben como un producto acabado, ya que con ellas se pretende promover la reflexión, el diálogo y el encuentro con el otro. Así cada obra se mantiene viva.')); ?></p>
            <p><?php echo esc_html(oniria_t('No se busca la participación exclusiva de personas con formación estricta en arte. De hecho, uno de los objetivos del arte comunitario es descentralizar la escuela como el único espacio de formación y reconocer el componente pedagógico de los procesos comunitarios.')); ?></p>
            <p><?php echo esc_html(oniria_t('El trabajo comunitario se caracteriza por la horizontalidad. Entonces el gestor cultural propone crear con la comunidad y no sobre la comunidad. Su objetivo es promover la cooperación y la evaluación constante, no sólo movilizar productos culturales.')); ?></p>
            <h3><?php echo esc_html(oniria_t('Algunos de los beneficios del arte comunitario son:')); ?></h3>
            <ul>
                <li><?php echo esc_html(oniria_t('La transformación de los espacios públicos en lugares seguros y de convivencia.')); ?></li>
                <li><?php echo esc_html(oniria_t('La celebración de la identidad comunitaria.')); ?></li>
                <li><?php echo esc_html(oniria_t('La promoción de la inclusión.')); ?></li>
                <li><?php echo esc_html(oniria_t('El fortalecimiento del tejido social.')); ?></li>
                <li><?php echo esc_html(oniria_t('La exposición y tratamiento de problemas sociales.')); ?></li>
            </ul>
            <p><?php echo esc_html(oniria_t('En conclusión, el arte comunitario reconoce la expresión artística como un motor de cambio, colocando la participación, la reflexión y el diálogo en el centro del proceso creativo. Su impacto radica en la atención a las necesidades comunitarias y la transformación social que resulta de ello.')); ?></p>
        </div>
    </section>

    <section class="section" id="capacitaciones">
        <div class="tarjeta-media">
            <img src="<?php echo esc_url(oniria_img('galeria/pexels-shvetsa-5642025.webp')); ?>" alt="" loading="lazy">
            <div class="tarjeta-media-body">
                <p class="frase"><?php echo esc_html(oniria_t('Para equipos')); ?></p>
                <h2><?php echo esc_html(oniria_t('Capacitaciones a organizaciones')); ?></h2>
                <ul class="etiquetas">
                    <li><?php echo esc_html(oniria_t('Escuelas')); ?></li><li><?php echo esc_html(oniria_t('Empresas')); ?></li><li><?php echo esc_html(oniria_t('Asociaciones')); ?></li><li><?php echo esc_html(oniria_t('Colectivos')); ?></li>
                </ul>
                <a class="button" href="<?php echo esc_url(oniria_url('contacto')); ?>"><?php echo esc_html(oniria_t('Solicitar información')); ?></a>
            </div>
        </div>
    </section>

    <section class="section diplomados" id="diplomados">
        <div class="section-heading"><h2><?php echo esc_html(oniria_t('Diplomados')); ?></h2></div>
        <div class="diplomado-list">
            <?php foreach ($diplomados as $d) : ?>
                <details class="diplomado" id="<?php echo esc_attr($d['id']); ?>">
                    <summary>
                        <span class="diplomado-titulo"><?php echo esc_html($d['titulo']); ?></span>
                        <?php if (!empty($d['duracion'])) : ?><span class="diplomado-duracion"><?php echo esc_html($d['duracion']); ?></span><?php endif; ?>
                    </summary>
                    <div class="diplomado-body prose">
                        <?php if (empty($d['descripcion'])) : ?>
                            <p><?php echo esc_html(oniria_t('Información próximamente.')); ?></p>
                        <?php endif; ?>
                        <?php foreach ($d['descripcion'] as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?>
                        <?php if (!empty($d['objetivo'])) : ?>
                            <h3><?php echo esc_html(oniria_t('Objetivo general')); ?></h3>
                            <p><?php echo esc_html($d['objetivo']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($d['especificos'])) : ?>
                            <h3><?php echo esc_html(oniria_t('Objetivos específicos')); ?></h3>
                            <ul><?php foreach ($d['especificos'] as $o) : ?><li><?php echo esc_html($o); ?></li><?php endforeach; ?></ul>
                        <?php endif; ?>
                        <?php if (!empty($d['poblacion'])) : ?>
                            <h3><?php echo esc_html(oniria_t('Población objetivo')); ?></h3>
                            <p><?php echo esc_html($d['poblacion']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($d['modulos'])) : ?>
                            <h3><?php echo esc_html(oniria_t('Programa')); ?></h3>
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
                        <a class="button" href="<?php echo esc_url(oniria_url('contacto')); ?>"><?php echo esc_html(oniria_t('Quiero inscribirme')); ?></a>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
