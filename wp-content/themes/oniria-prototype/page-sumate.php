<?php
/**
 * Page Súmate (« S'engager avec nous ») : voluntariado, servicio social y alianzas.
 * Textes provisoires, à valider par Oniria ; chaque invitation ouvre un courriel avec le bon objet.
 */
get_header();
$correo = oniria_contacto()['correo'];
$formas = [
    ['voluntariado', 'primary', oniria_t('Voluntariado'), oniria_t('¿Te gustaría aportar tu tiempo, tus saberes o tu creatividad? Buscamos personas voluntarias que quieran acompañar talleres, apoyar proyectos comunitarios o colaborar en la organización y difusión de nuestras actividades.'), 'pexels-hannah-barata-776560167-27865630.webp'],
    ['servicio-social', 'sage', oniria_t('Servicio social'), oniria_t('Recibimos estudiantes que deseen realizar su servicio social o sus prácticas profesionales en psicología, artes, educación, trabajo social o gestión cultural, participando en proyectos de arte y transformación social.'), 'pexels-fotios-photos-30064943.webp'],
    ['alianzas', 'terracotta', oniria_t('Alianzas'), oniria_t('Colaboramos con escuelas, instituciones, colectivos, empresas y otras organizaciones que comparten nuestro interés por las artes, la salud mental, la educación y la transformación social. Construyamos juntas proyectos con sentido.'), 'pexels-cottonbro-7669343.webp'],
];
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'terracotta',
        'frase'  => oniria_t('Construyamos juntas'),
        'titulo' => oniria_t('Súmate'),
        'intro'  => oniria_t('Hay muchas maneras de formar parte de Oniria y de acompañar su trabajo.'),
        'imagen' => 'galeria/pexels-diva-plavalaguna-6146693.webp',
        'estilo' => 'arco',
    ]); ?>

    <nav class="subnav" aria-label="<?php echo esc_attr(oniria_t('Súmate')); ?>">
        <?php foreach ($formas as [$id, $tono, $titulo]) : ?><a href="#<?php echo esc_attr($id); ?>"><?php echo esc_html($titulo); ?></a><?php endforeach; ?>
    </nav>

    <section class="section formas" aria-label="<?php echo esc_attr(oniria_t('Formas de sumarse')); ?>">
        <div class="formas-grid">
            <?php foreach ($formas as [$id, $tono, $titulo, $texto, $foto]) : ?>
                <article class="forma tono-<?php echo esc_attr($tono); ?>" id="<?php echo esc_attr($id); ?>">
                    <?php echo oniria_foto($foto, 'forma-foto'); ?>
                    <h2><?php echo esc_html($titulo); ?></h2>
                    <p><?php echo esc_html($texto); ?></p>
                    <a class="button button-tono" href="mailto:<?php echo esc_attr($correo); ?>?subject=<?php echo rawurlencode($titulo . ' – Oniria'); ?>"><?php echo esc_html(oniria_t('Escríbenos')); ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
