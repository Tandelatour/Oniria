<?php
/** Page Diplomados (adresse /formacion/), pour les professionnels. Les capacitaciones a organizaciones sont sur la page Servicios (retour d'Aleida, 16/12). */
get_header();
$diplomados = oniria_datos('diplomados');
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'teal',
        'frase'  => oniria_t('Para profesionales'),
        'titulo' => oniria_t('Diplomados'),
        'intro'  => oniria_t('Diplomados para profesionales que desean integrar las artes en su práctica.'),
        'imagen' => 'galeria/pexels-jadson-thomas-164235-542556.webp',
        'estilo' => 'arco',
    ]); ?>

    <section class="section diplomados" id="diplomados">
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
