<?php
/** Page Proyectos : projets réalisés et retours des participantes (contenu à venir). */
get_header();
$galeria = [
    'pexels-cottonbro-7117276.webp',
    'pexels-hannah-barata-776560167-27865630.webp',
    'pexels-nadin-nandin-134952564-39790962.webp',
    'pexels-anastasia-shuraeva-6966321.webp',
    'pexels-kolkatarchobiwala-30575027.webp',
    'pexels-emma-mayo-147013879-34432480.webp',
    'pexels-hannah-barata-776560167-27865631.webp',
    'pexels-neeraj-anoop-1933246365-29773740.webp',
    'pexels-vladimirsrajber-13755604.webp',
];
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'terracotta',
        'frase'  => 'Lo que hemos creado',
        'titulo' => 'Proyectos',
        'intro'  => 'Los procesos que hemos acompañado y las voces de quienes participaron en ellos.',
        'imagen' => 'galeria/pexels-jhovani-morales-242490132-13401924.webp',
        'estilo' => 'banda',
    ]); ?>

    <section class="section">
        <div class="section-heading"><p class="frase">En imágenes</p><h2>Procesos que hemos acompañado</h2><p>Muy pronto compartiremos aquí el recorrido por cada proyecto y los testimonios de las personas participantes.</p></div>
        <div class="galeria">
            <?php foreach ($galeria as $img) : ?>
                <img src="<?php echo esc_url(oniria_img('galeria/' . $img)); ?>" alt="" loading="lazy">
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section cita-sola" aria-label="Cita">
        <figure>
            <blockquote>“El arte es la expresión suprema del ser humano.”</blockquote>
            <figcaption>Isadora Duncan</figcaption>
        </figure>
    </section>

    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
