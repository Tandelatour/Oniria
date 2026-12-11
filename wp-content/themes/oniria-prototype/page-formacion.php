<?php
/** Page Formación, pour les organisations et les professionnels : capacitaciones a organizaciones et diplomados. */
get_header();
$cap        = oniria_datos('capacitaciones');
$diplomados = oniria_datos('diplomados');
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'teal',
        'frase'  => oniria_t('Para organizaciones y profesionales'),
        'titulo' => oniria_t('Formación'),
        'intro'  => oniria_t('Capacitaciones a la medida para equipos y organizaciones, y diplomados para profesionales que desean integrar las artes en su práctica.'),
        'imagen' => 'galeria/pexels-jadson-thomas-164235-542556.webp',
        'estilo' => 'arco',
    ]); ?>

    <nav class="subnav" aria-label="<?php echo esc_attr(oniria_t('Formación')); ?>">
        <a href="#capacitaciones"><?php echo esc_html(oniria_t('Capacitaciones a organizaciones')); ?></a>
        <a href="#diplomados"><?php echo esc_html(oniria_t('Diplomados')); ?></a>
    </nav>

    <section class="section servicio tono-teal" id="capacitaciones" aria-labelledby="capacitaciones-titulo">
        <figure class="servicio-foto">
            <?php echo oniria_foto('pexels-shvetsa-5642025.webp'); ?>
        </figure>
        <div class="servicio-texto prose">
            <p class="servicio-num"><?php echo esc_html(oniria_t('Para equipos')); ?></p>
            <h2 id="capacitaciones-titulo"><?php echo esc_html(oniria_t('Capacitaciones a organizaciones')); ?></h2>
            <?php foreach ($cap['intro'] as $i => $p) : ?>
                <p class="<?php echo 0 === $i ? 'lead' : ''; ?>"><?php echo esc_html($p); ?></p>
            <?php endforeach; ?>
            <ul class="etiquetas">
                <li><?php echo esc_html(oniria_t('Escuelas')); ?></li><li><?php echo esc_html(oniria_t('Empresas')); ?></li><li><?php echo esc_html(oniria_t('Asociaciones')); ?></li><li><?php echo esc_html(oniria_t('Colectivos')); ?></li>
            </ul>
        </div>
    </section>

    <section class="section areas" aria-labelledby="areas-titulo">
        <div class="section-heading">
            <h2 id="areas-titulo"><?php echo esc_html(oniria_t('Áreas temáticas')); ?></h2>
        </div>
        <ol class="areas-grid">
            <?php foreach ($cap['areas'] as $area => $temas) : ?>
                <li>
                    <h3><?php echo esc_html($area); ?></h3>
                    <ul><?php foreach ($temas as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?></ul>
                </li>
            <?php endforeach; ?>
        </ol>
        <div class="como">
            <h3><?php echo esc_html(oniria_t('¿Cómo trabajamos?')); ?></h3>
            <p><?php echo esc_html($cap['como']); ?></p>
            <a class="button button-teal" href="<?php echo esc_url(oniria_url('contacto')); ?>"><?php echo esc_html(oniria_t('Solicita una capacitación')); ?></a>
        </div>
    </section>

    <section class="section diplomados" id="diplomados">
        <div class="section-heading">
            <p class="frase"><?php echo esc_html(oniria_t('Para profesionales')); ?></p>
            <h2><?php echo esc_html(oniria_t('Diplomados')); ?></h2>
        </div>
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
